<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CmsController extends Controller
{
    public function index()
    {
        $posts = Post::latest()->get();

        return view('admin.cms.index', compact('posts'));
    }

    public function storePost(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $data = [
            'title' => $validated['title'],
            'content' => $validated['content'],
        ];

        if (Schema::hasColumn('posts', 'slug')) {
            $baseSlug = Str::slug($validated['title']) ?: 'berita';
            $slug = $baseSlug;
            $counter = 1;
            while (Post::where('slug', $slug)->exists()) {
                $slug = "{$baseSlug}-{$counter}";
                $counter++;
            }
            $data['slug'] = $slug;
        }

        if (Schema::hasColumn('posts', 'excerpt')) {
            $data['excerpt'] = Str::limit(strip_tags($validated['content']), 140);
        }

        if ($request->hasFile('image')) {
            $storedPath = $request->file('image')->store('posts', 'public');
            if (Schema::hasColumn('posts', 'image_path')) {
                $data['image_path'] = $storedPath;
            } elseif (Schema::hasColumn('posts', 'image')) {
                $data['image'] = $storedPath;
            } elseif (Schema::hasColumn('posts', 'thumbnail')) {
                $data['thumbnail'] = $storedPath;
            }
        }

        $authorId = Auth::id() ?? User::value('id');

        if (Schema::hasColumn('posts', 'author_id')) {
            $data['author_id'] = $authorId;
        }

        if (Schema::hasColumn('posts', 'created_by')) {
            $data['created_by'] = $authorId;
        }

        $post = Post::create($data);

        ActivityLog::record(
            'CREATE',
            'CMS Berita',
            "Mempublikasikan berita/pengumuman '{$post->title}'."
        );

        return back()->with('success', 'Berita / pengumuman berhasil dipublikasikan.');
    }

    public function updatePost(Request $request, Post $post)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $data = [
            'title' => $validated['title'],
            'content' => $validated['content'],
        ];

        if (Schema::hasColumn('posts', 'excerpt')) {
            $data['excerpt'] = Str::limit(strip_tags($validated['content']), 140);
        }

        if ($request->hasFile('image')) {
            $storedPath = $request->file('image')->store('posts', 'public');

            foreach (['image_path', 'image', 'thumbnail'] as $col) {
                if (Schema::hasColumn('posts', $col)) {
                    $oldPhoto = $post->{$col};
                    if ($oldPhoto) {
                        Storage::disk('public')->delete(ltrim(str_replace('\\', '/', $oldPhoto), '/'));
                    }
                    $data[$col] = $storedPath;
                    break;
                }
            }
        }

        $post->update($data);

        ActivityLog::record(
            'UPDATE',
            'CMS Berita',
            "Memperbarui berita/pengumuman '{$post->title}'."
        );

        return back()->with('success', 'Berita / pengumuman berhasil diperbarui.');
    }

    public function destroyPost(Post $post)
    {
        $title = $post->title;

        foreach (['image_path', 'image', 'thumbnail'] as $col) {
            if (Schema::hasColumn('posts', $col) && !empty($post->{$col})) {
                Storage::disk('public')->delete(ltrim(str_replace('\\', '/', $post->{$col}), '/'));
            }
        }

        $post->delete();

        ActivityLog::record(
            'DELETE',
            'CMS Berita',
            "Menghapus berita/pengumuman '{$title}'."
        );

        return back()->with('success', 'Berita / pengumuman berhasil dihapus.');
    }
}
