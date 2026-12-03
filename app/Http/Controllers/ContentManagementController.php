<?php

namespace App\Http\Controllers;

use App\Models\ProfileMenu;
use App\Models\ProfileMenuItem;
use App\Models\ServiceMenu;
use App\Models\ServiceMenuItem;
use App\Models\SpiProfile;
use App\Models\WorkProgram;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ContentManagementController extends Controller
{
    private function backWithTab(Request $request, string $key, string $message)
    {
        $redirect = back()->with($key, $message);
        if ($request->filled('_tab')) {
            $redirect->with('_tab', $request->input('_tab'));
        }

        return $redirect;
    }

    private function storeMenuImage(Request $request, string $folder): ?string
    {
        if (!$request->hasFile('image')) {
            return null;
        }

        return $request->file('image')->store($folder, 'public');
    }

    private function replaceMenuImage(Request $request, object $model, string $folder): ?string
    {
        if (!$request->hasFile('image')) {
            return null;
        }

        $column = Schema::hasColumn($model->getTable(), 'image_path')
            ? 'image_path'
            : (Schema::hasColumn($model->getTable(), 'image') ? 'image' : null);

        if ($column && !empty($model->{$column})) {
            Storage::disk('public')->delete(ltrim(str_replace('\\', '/', $model->{$column}), '/'));
        }

        return $request->file('image')->store($folder, 'public');
    }

    // Menampilkan halaman editor profil, program kerja, sub menu layanan & sub menu profil SPI
    public function index()
    {
        $this->reorderPrograms();
        $this->reorderServiceMenus();
        $this->reorderProfileMenus();

        $profile = SpiProfile::first();
        $programs = WorkProgram::orderBy('order_num', 'asc')
            ->orderBy('id', 'asc')
            ->get();
        $serviceMenus = ServiceMenu::with('items')
            ->orderBy('order_num', 'asc')
            ->orderBy('id', 'asc')
            ->get();
        $profileMenus = ProfileMenu::with('items')
            ->orderBy('order_num', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        return view('content_management.index', compact(
            'profile',
            'programs',
            'serviceMenus',
            'profileMenus'
        ));
    }

    // Update Visi, Misi, dan Profil SPI
    public function updateProfile(Request $request)
    {
        $validated = $request->validate([
            'about' => ['required', 'string'],
            'vision' => ['required', 'string'],
            'mission' => ['required', 'string'],
        ]);

        $profile = SpiProfile::firstOrCreate(['id' => 1]);
        $profile->update([
            'about' => $validated['about'],
            'vision' => $validated['vision'],
            'mission' => $validated['mission'],
            'updated_by' => Auth::id(),
        ]);

        return $this->backWithTab($request, 'success', 'Profil, visi, dan misi SPI berhasil diperbarui.');
    }

    // Tambah Program Kerja Baru
    public function storeProgram(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['nullable', 'in:terencana,berjalan,terealisasi'],
            'order_num' => ['nullable', 'integer', 'min:1'],
        ]);

        DB::transaction(function () use ($validated) {
            $highestOrder = WorkProgram::max('order_num') ?? 0;
            $targetOrder = !empty($validated['order_num']) ? (int) $validated['order_num'] : ($highestOrder + 1);

            if ($targetOrder <= $highestOrder) {
                WorkProgram::where('order_num', '>=', $targetOrder)->increment('order_num');
            }

            WorkProgram::create([
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'status' => $validated['status'] ?? 'terencana',
                'order_num' => $targetOrder,
                'created_by' => Auth::id(),
            ]);

            $this->reorderPrograms();
        });

        return $this->backWithTab($request, 'success', 'Program kerja berhasil ditambahkan.');
    }

    // Edit Program Kerja
    public function updateProgram(Request $request, WorkProgram $program)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['nullable', 'in:terencana,berjalan,terealisasi'],
            'order_num' => ['nullable', 'integer', 'min:1'],
        ]);

        DB::transaction(function () use ($request, $validated, $program) {
            $newOrder = !empty($validated['order_num']) ? (int) $validated['order_num'] : (int) $program->order_num;

            $program->update([
                'title' => $validated['title'],
                'description' => $request->input('description'),
                'status' => $validated['status'] ?? ($program->status ?: 'terencana'),
                'order_num' => $newOrder,
            ]);

            $this->reorderPrograms();
        });

        return $this->backWithTab($request, 'success', 'Program kerja berhasil diperbarui.');
    }

    // Hapus Program Kerja & Rapikan Urutan di Bawahnya
    public function destroyProgram(Request $request, WorkProgram $program)
    {
        DB::transaction(function () use ($program) {
            $program->delete();
            $this->reorderPrograms();
        });

        return $this->backWithTab($request, 'success', 'Program kerja berhasil dihapus dan nomor urutan telah disesuaikan.');
    }

    // Tambah Sub Menu Layanan Baru
    public function storeServiceMenu(Request $request)
    {
        $validated = $request->validate([
            'code' => ['nullable', 'string', 'max:20'],
            'title' => ['required', 'string', 'max:255'],
            'summary' => ['nullable', 'string'],
            'order_num' => ['nullable', 'integer', 'min:1'],
            'sync_work_programs' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        DB::transaction(function () use ($request, $validated) {
            $highest = ServiceMenu::max('order_num') ?? 0;
            $order = !empty($validated['order_num']) ? (int) $validated['order_num'] : ($highest + 1);

            $baseSlug = Str::slug($validated['title']) ?: 'layanan';
            $slug = $baseSlug;
            $counter = 1;
            while (ServiceMenu::where('slug', $slug)->exists()) {
                $slug = "{$baseSlug}-{$counter}";
                $counter++;
            }

            $payload = [
                'code' => $validated['code'] ?? null,
                'slug' => $slug,
                'title' => $validated['title'],
                'summary' => $validated['summary'] ?? null,
                'order_num' => $order,
                'sync_work_programs' => (bool) ($validated['sync_work_programs'] ?? false),
                'created_by' => Auth::id(),
            ];

            $imgPath = $this->storeMenuImage($request, 'service_menus');
            if ($imgPath && Schema::hasColumn('service_menus', 'image_path')) {
                $payload['image_path'] = $imgPath;
            }

            ServiceMenu::create($payload);

            $this->reorderServiceMenus();
        });

        return $this->backWithTab($request, 'success', 'Sub menu layanan berhasil ditambahkan.');
    }

    // Edit Sub Menu Layanan
    public function updateServiceMenu(Request $request, ServiceMenu $serviceMenu)
    {
        $validated = $request->validate([
            'code' => ['nullable', 'string', 'max:20'],
            'title' => ['required', 'string', 'max:255'],
            'summary' => ['nullable', 'string'],
            'order_num' => ['nullable', 'integer', 'min:1'],
            'sync_work_programs' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        DB::transaction(function () use ($request, $validated, $serviceMenu) {
            $payload = [
                'code' => $validated['code'] ?? null,
                'title' => $validated['title'],
                'summary' => $validated['summary'] ?? null,
                'order_num' => !empty($validated['order_num']) ? (int) $validated['order_num'] : $serviceMenu->order_num,
                'sync_work_programs' => (bool) ($validated['sync_work_programs'] ?? false),
            ];

            $imgPath = $this->replaceMenuImage($request, $serviceMenu, 'service_menus');
            if ($imgPath && Schema::hasColumn('service_menus', 'image_path')) {
                $payload['image_path'] = $imgPath;
            }

            $serviceMenu->update($payload);

            $this->reorderServiceMenus();
        });

        return $this->backWithTab($request, 'success', 'Sub menu layanan berhasil diperbarui.');
    }

    // Hapus Sub Menu Layanan
    public function destroyServiceMenu(Request $request, ServiceMenu $serviceMenu)
    {
        DB::transaction(function () use ($serviceMenu) {
            if (Schema::hasColumn('service_menus', 'image_path') && !empty($serviceMenu->image_path)) {
                Storage::disk('public')->delete(ltrim(str_replace('\\', '/', $serviceMenu->image_path), '/'));
            }
            $serviceMenu->delete();
            $this->reorderServiceMenus();
        });

        return $this->backWithTab($request, 'success', 'Sub menu layanan berhasil dihapus.');
    }

    // Tambah Rincian Item ke Sub Menu Layanan
    public function storeServiceMenuItem(Request $request, ServiceMenu $serviceMenu)
    {
        $validated = $request->validate([
            'content' => ['required', 'string'],
        ]);

        $nextOrder = ($serviceMenu->items()->max('order_num') ?? 0) + 1;

        $serviceMenu->items()->create([
            'content' => $validated['content'],
            'order_num' => $nextOrder,
        ]);

        return $this->backWithTab($request, 'success', 'Rincian layanan berhasil ditambahkan.');
    }

    // Edit Rincian Item Sub Menu Layanan
    public function updateServiceMenuItem(Request $request, ServiceMenuItem $item)
    {
        $validated = $request->validate([
            'content' => ['required', 'string'],
        ]);

        $item->update([
            'content' => $validated['content'],
        ]);

        return $this->backWithTab($request, 'success', 'Rincian layanan berhasil diperbarui.');
    }

    // Hapus Rincian Item Sub Menu Layanan
    public function destroyServiceMenuItem(Request $request, ServiceMenuItem $item)
    {
        $menuId = $item->service_menu_id;
        $item->delete();

        ServiceMenuItem::where('service_menu_id', $menuId)
            ->orderBy('order_num', 'asc')
            ->orderBy('id', 'asc')
            ->get()
            ->values()
            ->each(fn ($row, $idx) => $row->update(['order_num' => $idx + 1]));

        return $this->backWithTab($request, 'success', 'Rincian layanan berhasil dihapus.');
    }

    // Tambah Sub Menu Profil SPI Baru
    public function storeProfileMenu(Request $request)
    {
        $validated = $request->validate([
            'code' => ['nullable', 'string', 'max:20'],
            'title' => ['required', 'string', 'max:255'],
            'summary' => ['nullable', 'string'],
            'order_num' => ['nullable', 'integer', 'min:1'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        DB::transaction(function () use ($request, $validated) {
            $highest = ProfileMenu::max('order_num') ?? 0;
            $order = !empty($validated['order_num']) ? (int) $validated['order_num'] : ($highest + 1);

            $baseSlug = Str::slug($validated['title']) ?: 'profil';
            $slug = $baseSlug;
            $counter = 1;
            while (ProfileMenu::where('slug', $slug)->exists()) {
                $slug = "{$baseSlug}-{$counter}";
                $counter++;
            }

            $payload = [
                'code' => $validated['code'] ?? null,
                'slug' => $slug,
                'title' => $validated['title'],
                'summary' => $validated['summary'] ?? null,
                'order_num' => $order,
                'created_by' => Auth::id(),
            ];

            $imgPath = $this->storeMenuImage($request, 'profile_menus');
            if ($imgPath && Schema::hasColumn('profile_menus', 'image_path')) {
                $payload['image_path'] = $imgPath;
            }

            ProfileMenu::create($payload);

            $this->reorderProfileMenus();
        });

        return $this->backWithTab($request, 'success', 'Sub menu Profil SPI berhasil ditambahkan.');
    }

    // Edit Sub Menu Profil SPI
    public function updateProfileMenu(Request $request, ProfileMenu $profileMenu)
    {
        $validated = $request->validate([
            'code' => ['nullable', 'string', 'max:20'],
            'title' => ['required', 'string', 'max:255'],
            'summary' => ['nullable', 'string'],
            'order_num' => ['nullable', 'integer', 'min:1'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        DB::transaction(function () use ($request, $validated, $profileMenu) {
            $payload = [
                'code' => $validated['code'] ?? null,
                'title' => $validated['title'],
                'summary' => $validated['summary'] ?? null,
                'order_num' => !empty($validated['order_num']) ? (int) $validated['order_num'] : $profileMenu->order_num,
            ];

            $imgPath = $this->replaceMenuImage($request, $profileMenu, 'profile_menus');
            if ($imgPath && Schema::hasColumn('profile_menus', 'image_path')) {
                $payload['image_path'] = $imgPath;
            }

            $profileMenu->update($payload);

            $this->reorderProfileMenus();
        });

        return $this->backWithTab($request, 'success', 'Sub menu Profil SPI berhasil diperbarui.');
    }

    // Hapus Sub Menu Profil SPI
    public function destroyProfileMenu(Request $request, ProfileMenu $profileMenu)
    {
        DB::transaction(function () use ($profileMenu) {
            if (Schema::hasColumn('profile_menus', 'image_path') && !empty($profileMenu->image_path)) {
                Storage::disk('public')->delete(ltrim(str_replace('\\', '/', $profileMenu->image_path), '/'));
            }
            $profileMenu->delete();
            $this->reorderProfileMenus();
        });

        return $this->backWithTab($request, 'success', 'Sub menu Profil SPI berhasil dihapus.');
    }

    // Tambah Rincian Item ke Sub Menu Profil SPI
    public function storeProfileMenuItem(Request $request, ProfileMenu $profileMenu)
    {
        $validated = $request->validate([
            'content' => ['required', 'string'],
        ]);

        $nextOrder = ($profileMenu->items()->max('order_num') ?? 0) + 1;

        $profileMenu->items()->create([
            'content' => $validated['content'],
            'order_num' => $nextOrder,
        ]);

        return $this->backWithTab($request, 'success', 'Rincian Profil SPI berhasil ditambahkan.');
    }

    // Edit Rincian Item Sub Menu Profil SPI
    public function updateProfileMenuItem(Request $request, ProfileMenuItem $item)
    {
        $validated = $request->validate([
            'content' => ['required', 'string'],
        ]);

        $item->update([
            'content' => $validated['content'],
        ]);

        return $this->backWithTab($request, 'success', 'Rincian Profil SPI berhasil diperbarui.');
    }

    // Hapus Rincian Item Sub Menu Profil SPI
    public function destroyProfileMenuItem(Request $request, ProfileMenuItem $item)
    {
        $menuId = $item->profile_menu_id;
        $item->delete();

        ProfileMenuItem::where('profile_menu_id', $menuId)
            ->orderBy('order_num', 'asc')
            ->orderBy('id', 'asc')
            ->get()
            ->values()
            ->each(fn ($row, $idx) => $row->update(['order_num' => $idx + 1]));

        return $this->backWithTab($request, 'success', 'Rincian Profil SPI berhasil dihapus.');
    }

    // Rapikan nomor urut program kerja menjadi 1, 2, 3, ...
    private function reorderPrograms(): void
    {
        $allPrograms = WorkProgram::orderBy('order_num', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        foreach ($allPrograms as $index => $item) {
            $expectedOrder = $index + 1;
            if ((int) $item->order_num !== $expectedOrder) {
                $item->update(['order_num' => $expectedOrder]);
            }
        }
    }

    // Rapikan nomor urut sub menu layanan menjadi 1, 2, 3, ...
    private function reorderServiceMenus(): void
    {
        ServiceMenu::orderBy('order_num', 'asc')
            ->orderBy('id', 'asc')
            ->get()
            ->values()
            ->each(fn ($menu, $idx) => $menu->update(['order_num' => $idx + 1]));
    }

    // Rapikan nomor urut sub menu Profil SPI menjadi 1, 2, 3, ...
    private function reorderProfileMenus(): void
    {
        ProfileMenu::orderBy('order_num', 'asc')
            ->orderBy('id', 'asc')
            ->get()
            ->values()
            ->each(fn ($menu, $idx) => $menu->update(['order_num' => $idx + 1]));
    }
}
