@extends('layouts.app')
@section('title', 'Manajemen CMS - SPI ITH')
@section('page_heading', 'Manajemen Publikasi Berita')

@section('content')
<div x-data="{ editingPostId: null }" class="space-y-8">

    @if (session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-semibold">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs space-y-1">
            <p class="font-bold">Data gagal disimpan:</p>
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        {{-- Form Terbitkan Berita --}}
        <div class="lg:col-span-5 bg-white p-6 md:p-7 rounded-3xl border border-slate-200/90 shadow-sm">
            <h2 class="text-base font-extrabold text-slate-900 mb-5">
                Terbitkan Berita / Pengumuman
            </h2>

            <form action="{{ route('admin.cms.posts.store') }}"
                  method="POST"
                  enctype="multipart/form-data"
                  class="space-y-4">
                @csrf

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Judul Artikel / Warta</label>
                    <input type="text"
                           name="title"
                           required
                           value="{{ old('title') }}"
                           placeholder="misal: Sosialisasi Pengendalian Gratifikasi"
                           class="w-full px-4 py-2.5 text-sm border border-slate-300 rounded-2xl focus:outline-none focus:ring-2 focus:ring-indigo-600">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Foto / Gambar Berita</label>
                    <input type="file"
                           name="image"
                           accept="image/jpg,image/jpeg,image/png,image/webp"
                           class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                    <p class="text-[11px] text-slate-400 mt-1">Format JPG, JPEG, PNG, atau WEBP (maks. 2 MB).</p>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Isi Berita / Rincian</label>
                    <textarea name="content"
                              rows="6"
                              required
                              placeholder="Tuliskan isi pengumuman atau berita secara lengkap..."
                              class="w-full px-4 py-3 text-sm border border-slate-300 rounded-2xl focus:outline-none focus:ring-2 focus:ring-indigo-600">{{ old('content') }}</textarea>
                </div>

                <button type="submit"
                        class="w-full py-3 px-5 bg-indigo-700 hover:bg-indigo-800 text-white rounded-2xl text-xs font-bold shadow-sm transition cursor-pointer">
                    Publikasikan ke Website
                </button>
            </form>
        </div>

        {{-- Daftar Warta Terbit --}}
        <div class="lg:col-span-7 bg-white rounded-3xl border border-slate-200/90 shadow-sm overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between">
                <h2 class="text-base font-extrabold text-slate-900">Daftar Warta yang Terbit</h2>
                <span class="text-xs font-bold px-2.5 py-1 rounded-full bg-indigo-50 text-indigo-700">
                    {{ $posts->count() }} Artikel
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/80 border-b border-slate-200/80 text-[11px] font-extrabold uppercase tracking-wider text-slate-500">
                            <th class="px-5 py-3.5">Foto</th>
                            <th class="px-5 py-3.5">Tanggal</th>
                            <th class="px-5 py-3.5">Judul Artikel</th>
                            <th class="px-5 py-3.5">Ringkasan</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse ($posts as $post)
                            @php
                                $photo = $post->image_path ?? $post->image ?? $post->thumbnail ?? null;
                            @endphp
                            <tr class="hover:bg-slate-50/60 transition align-top">
                                <td class="px-5 py-4 w-24">
                                    @if ($photo)
                                        <img src="{{ asset('storage/' . $photo) }}"
                                             alt="{{ $post->title }}"
                                             class="w-16 h-12 object-cover rounded-xl border border-slate-200">
                                    @else
                                        <div class="w-16 h-12 rounded-xl bg-slate-100 border border-slate-200 flex items-center justify-center text-[10px] font-semibold text-slate-400">
                                            Tanpa Foto
                                        </div>
                                    @endif
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap text-slate-500 font-medium">
                                    {{ optional($post->created_at)->format('d M Y') }}
                                </td>
                                <td class="px-5 py-4 font-bold text-slate-800">
                                    {{ $post->title }}
                                </td>
                                <td class="px-5 py-4 text-slate-600 leading-relaxed">
                                    {{ \Illuminate\Support\Str::limit(strip_tags($post->content), 110) }}
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap text-right">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button type="button"
                                                @click="editingPostId = (editingPostId === {{ $post->id }} ? null : {{ $post->id }})"
                                                class="px-3 py-1.5 rounded-xl bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-bold transition cursor-pointer">
                                            <span x-show="editingPostId !== {{ $post->id }}">Edit</span>
                                            <span x-show="editingPostId === {{ $post->id }}" x-cloak>Tutup</span>
                                        </button>

                                        <form action="{{ route('admin.cms.posts.destroy', $post) }}"
                                              method="POST"
                                              onsubmit="return confirm('Hapus berita ini?')"
                                              class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="px-3 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold transition cursor-pointer">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>

                            {{-- Baris Form Edit Berita --}}
                            <tr x-show="editingPostId === {{ $post->id }}" x-cloak class="bg-slate-50/90">
                                <td colspan="5" class="px-5 py-5">
                                    <form action="{{ route('admin.cms.posts.update', $post) }}"
                                          method="POST"
                                          enctype="multipart/form-data"
                                          class="bg-white p-5 rounded-2xl border border-slate-200 space-y-4">
                                        @csrf
                                        @method('PUT')

                                        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                                            <h3 class="text-sm font-extrabold text-slate-900">
                                                Edit Berita: {{ $post->title }}
                                            </h3>
                                            <button type="button"
                                                    @click="editingPostId = null"
                                                    class="text-xs font-semibold text-slate-500 hover:text-slate-700 cursor-pointer">
                                                Batal
                                            </button>
                                        </div>

                                        <div>
                                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Judul Artikel / Warta</label>
                                            <input type="text"
                                                   name="title"
                                                   required
                                                   value="{{ old('title', $post->title) }}"
                                                   class="w-full px-4 py-2.5 text-sm border border-slate-300 rounded-2xl focus:outline-none focus:ring-2 focus:ring-indigo-600">
                                        </div>

                                        <div class="space-y-2">
                                            <label class="block text-xs font-bold text-slate-700">Ganti Foto / Gambar Berita (Opsional)</label>
                                            @if ($photo)
                                                <div class="flex items-center gap-3 p-2 rounded-xl bg-slate-50 border border-slate-200/80 w-fit">
                                                    <img src="{{ asset('storage/' . $photo) }}"
                                                         alt="{{ $post->title }}"
                                                         class="w-16 h-12 object-cover rounded-lg border border-slate-200">
                                                    <span class="text-[11px] text-slate-500">Foto saat ini</span>
                                                </div>
                                            @endif
                                            <input type="file"
                                                   name="image"
                                                   accept="image/jpg,image/jpeg,image/png,image/webp"
                                                   class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                                        </div>

                                        <div>
                                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Isi Berita / Rincian</label>
                                            <textarea name="content"
                                                      rows="5"
                                                      required
                                                      class="w-full px-4 py-3 text-sm border border-slate-300 rounded-2xl focus:outline-none focus:ring-2 focus:ring-indigo-600">{{ old('content', $post->content) }}</textarea>
                                        </div>

                                        <div class="flex justify-end gap-2">
                                            <button type="button"
                                                    @click="editingPostId = null"
                                                    class="px-4 py-2.5 rounded-2xl border border-slate-300 text-xs font-bold text-slate-700 hover:bg-slate-50 transition cursor-pointer">
                                                Batal
                                            </button>
                                            <button type="submit"
                                                    class="px-5 py-2.5 bg-indigo-700 hover:bg-indigo-800 text-white rounded-2xl text-xs font-bold shadow-sm transition cursor-pointer">
                                                Simpan Perubahan
                                            </button>
                                        </div>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-xs text-slate-400">
                                    Belum ada artikel warta yang dipublikasikan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</div>
@endsection
