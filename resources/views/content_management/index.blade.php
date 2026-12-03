@extends('layouts.app')
@section('title', 'Kelola Konten Publik SPI')
@section('page_heading', 'Kelola Konten Publik')

@section('content')
@php
    $profilesCollection = $profileMenus ?? collect();
    $servicesCollection = $serviceMenus ?? collect();

    $initialTab = session('_tab') ?? old('_tab') ?? (request()->has('service') ? 'layanan' : 'profil');

    $selectedProfileId = old('selected_profile_id')
        ?? request()->query('profile')
        ?? ($profilesCollection->first()->id ?? null);

    $selectedServiceId = old('selected_service_id')
        ?? request()->query('service')
        ?? ($servicesCollection->first()->id ?? null);
@endphp

<div x-data="{
        activeTab: '{{ $initialTab }}',
        selectedProfileId: {{ $selectedProfileId ? (int) $selectedProfileId : 'null' }},
        selectedServiceId: {{ $selectedServiceId ? (int) $selectedServiceId : 'null' }},
        showAddProfileForm: false,
        showAddServiceForm: false
     }"
     class="space-y-6">

    {{-- Notifikasi Sukses & Error --}}
    @if (session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-semibold">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs space-y-1">
            <p class="font-bold">Perubahan gagal disimpan:</p>
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Wadah Utama Bergaya Card Modern --}}
    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-sm overflow-hidden">

        {{-- Navigasi Tab Utama: Profil | Layanan --}}
        <div class="px-6 pt-5 border-b border-slate-200 flex items-center gap-7 text-sm font-bold">
            <button type="button"
                    @click="activeTab = 'profil'"
                    :class="activeTab === 'profil'
                        ? 'text-indigo-700 border-b-[3px] border-indigo-700 pb-3.5 -mb-[1px]'
                        : 'text-slate-600 hover:text-indigo-700 pb-3.5 -mb-[1px] transition'"
                    class="cursor-pointer">
                Profil
            </button>

            <button type="button"
                    @click="activeTab = 'layanan'"
                    :class="activeTab === 'layanan'
                        ? 'text-indigo-700 border-b-[3px] border-indigo-700 pb-3.5 -mb-[1px]'
                        : 'text-slate-600 hover:text-indigo-700 pb-3.5 -mb-[1px] transition'"
                    class="cursor-pointer">
                Layanan
            </button>
        </div>

        {{-- ===================================================================== --}}
        {{-- TAB 1: PROFIL SPI (MASTER-DETAIL SUBMENU PROFIL)                      --}}
        {{-- ===================================================================== --}}
        <div x-show="activeTab === 'profil'" x-cloak class="grid grid-cols-1 lg:grid-cols-12 min-h-[460px]">

            {{-- Kolom Kiri: Daftar Submenu Profil --}}
            <div class="lg:col-span-4 border-b lg:border-b-0 lg:border-r border-slate-200 p-6 space-y-4">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-base font-extrabold text-slate-900">Submenu Profil</h2>
                    <button type="button"
                            @click="showAddProfileForm = !showAddProfileForm"
                            class="px-3 py-1.5 rounded-xl bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-xs font-bold transition cursor-pointer">
                        <span x-show="!showAddProfileForm">+ Tambah</span>
                        <span x-show="showAddProfileForm" x-cloak>Tutup</span>
                    </button>
                </div>

                {{-- Form Tambah Submenu Profil Baru --}}
                <form x-show="showAddProfileForm"
                      x-cloak
                      action="{{ route('content.profile-menus.store') }}"
                      method="POST"
                      enctype="multipart/form-data"
                      class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
                    @csrf
                    <input type="hidden" name="_tab" value="profil">
                    <p class="text-xs font-bold text-slate-800">Tambah Submenu Profil</p>

                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Urutan</label>
                        <input type="number" name="order_num" min="1" placeholder="1"
                               class="w-full px-3 py-2 text-xs bg-white border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-600">
                    </div>

                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Nama Submenu</label>
                        <input type="text" name="title" required placeholder="misal: Struktur Organisasi"
                               class="w-full px-3 py-2 text-xs bg-white border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-600">
                    </div>

                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Ringkasan</label>
                        <textarea name="summary" rows="2" placeholder="Ringkasan singkat submenu profil..."
                                  class="w-full px-3 py-2 text-xs bg-white border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-600"></textarea>
                    </div>

                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Gambar (Opsional)</label>
                        <input type="file" name="image" accept="image/*"
                               class="w-full text-[11px] text-slate-600 file:mr-2.5 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[11px] file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                    </div>

                    <button type="submit"
                            class="w-full py-2 bg-indigo-700 hover:bg-indigo-800 text-white rounded-xl text-xs font-bold transition cursor-pointer">
                        Simpan Submenu Profil
                    </button>
                </form>

                {{-- List Submenu Profil --}}
                <div class="space-y-1.5">
                    @forelse ($profilesCollection as $pMenu)
                        <button type="button"
                                @click="selectedProfileId = {{ $pMenu->id }}"
                                :class="selectedProfileId === {{ $pMenu->id }}
                                    ? 'bg-indigo-50/90 text-indigo-800 font-bold'
                                    : 'text-slate-700 hover:bg-slate-50 font-semibold'"
                                class="w-full flex items-center justify-between gap-3 px-4 py-3 rounded-2xl text-left text-sm transition cursor-pointer">
                            <span class="truncate">{{ $pMenu->title }}</span>
                            <span class="text-slate-400 text-xs shrink-0">&rsaquo;</span>
                        </button>
                    @empty
                        <div class="p-6 rounded-2xl border border-dashed border-slate-200 text-center text-xs text-slate-400">
                            Belum ada submenu profil. Klik <strong>+ Tambah</strong> untuk membuat submenu pertama.
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Kolom Kanan: Editor Submenu Profil Terpilih --}}
            <div class="lg:col-span-8 p-6 md:p-8">
                @forelse ($profilesCollection as $pMenu)
                    <div x-show="selectedProfileId === {{ $pMenu->id }}" x-cloak class="space-y-6">
                        <div class="flex flex-wrap items-start justify-between gap-3 border-b border-slate-100 pb-4">
                            <div>
                                <h3 class="text-xl font-extrabold text-slate-900">Edit {{ $pMenu->title }}</h3>
                            </div>

                            <form action="{{ route('content.profile-menus.destroy', $pMenu) }}"
                                  method="POST"
                                  onsubmit="return confirm('Hapus submenu profil ini beserta seluruh rinciannya?')">
                                @csrf
                                @method('DELETE')
                                <input type="hidden" name="_tab" value="profil">
                                <button type="submit"
                                        class="px-3.5 py-2 rounded-xl text-xs font-bold text-rose-600 hover:bg-rose-50 transition cursor-pointer">
                                    Hapus Submenu
                                </button>
                            </form>
                        </div>

                        <form action="{{ route('content.profile-menus.update', $pMenu) }}"
                              method="POST"
                              enctype="multipart/form-data"
                              class="space-y-4">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="_tab" value="profil">

                            <div class="grid grid-cols-1 sm:grid-cols-12 gap-4">
                                <div class="sm:col-span-3">
                                    <label class="block text-xs font-bold text-slate-800 mb-1.5">Urutan</label>
                                    <input type="number" name="order_num" min="1" value="{{ old('order_num', $pMenu->order_num) }}"
                                           class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-2xl focus:outline-none focus:ring-2 focus:ring-indigo-600">
                                </div>
                                <div class="sm:col-span-9">
                                    <label class="block text-xs font-bold text-slate-800 mb-1.5">Judul Submenu</label>
                                    <input type="text" name="title" required value="{{ old('title', $pMenu->title) }}"
                                           class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-2xl focus:outline-none focus:ring-2 focus:ring-indigo-600">
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-800 mb-1.5">Ringkasan / Deskripsi Utama</label>
                                <textarea name="summary" rows="4"
                                          class="w-full px-4 py-3 text-sm border border-slate-300 rounded-2xl focus:outline-none focus:ring-2 focus:ring-indigo-600">{{ old('summary', $pMenu->summary) }}</textarea>
                            </div>

                            <div class="space-y-2">
                                <label class="block text-xs font-bold text-slate-800">Gambar (Opsional)</label>
                                @if (!empty($pMenu->image_path))
                                    <div class="flex items-center gap-3 p-2.5 rounded-2xl bg-slate-50 border border-slate-200/80 w-fit">
                                        <img src="{{ asset('storage/' . $pMenu->image_path) }}"
                                             alt="{{ $pMenu->title }}"
                                             class="h-16 w-24 object-cover rounded-xl border border-slate-200">
                                        <span class="text-xs text-slate-500">Gambar saat ini terpasang</span>
                                    </div>
                                @endif
                                <input type="file" name="image" accept="image/*"
                                       class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                            </div>

                            <div class="flex justify-end">
                                <button type="submit"
                                        class="px-6 py-2.5 bg-indigo-700 hover:bg-indigo-800 text-white rounded-2xl text-xs font-bold shadow-sm transition cursor-pointer">
                                    Simpan Perubahan
                                </button>
                            </div>
                        </form>

                        {{-- Rincian Poin Submenu Profil --}}
                        <div class="pt-5 border-t border-slate-100 space-y-3">
                            <h4 class="text-sm font-extrabold text-slate-800">Rincian Poin ({{ $pMenu->items->count() }})</h4>

                            <div class="space-y-2.5">
                                @forelse ($pMenu->items as $item)
                                    <div x-data="{ editingItem: false }" class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-2">
                                        <div class="flex items-start justify-between gap-3">
                                            <p class="text-xs sm:text-sm text-slate-700 leading-relaxed whitespace-pre-line">{{ $item->content }}</p>
                                            <div class="flex items-center gap-2 shrink-0">
                                                <button type="button"
                                                        @click="editingItem = !editingItem"
                                                        class="text-xs font-bold text-indigo-700 hover:underline cursor-pointer">
                                                    Edit
                                                </button>
                                                <form action="{{ route('content.profile-menu-items.destroy', $item) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <input type="hidden" name="_tab" value="profil">
                                                    <button type="submit"
                                                            class="text-xs font-bold text-rose-600 hover:underline cursor-pointer">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </div>

                                        <form x-show="editingItem"
                                              x-cloak
                                              action="{{ route('content.profile-menu-items.update', $item) }}"
                                              method="POST"
                                              class="flex flex-col sm:flex-row gap-2 pt-2 border-t border-slate-200/70">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="_tab" value="profil">
                                            <input type="text" name="content" required value="{{ $item->content }}"
                                                   class="flex-1 px-3.5 py-2 text-xs bg-white border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-600">
                                            <button type="submit"
                                                    class="px-4 py-2 bg-indigo-700 hover:bg-indigo-800 text-white rounded-xl text-xs font-bold cursor-pointer">
                                                Simpan Poin
                                            </button>
                                        </form>
                                    </div>
                                @empty
                                    <p class="text-xs text-slate-400">Belum ada rincian poin untuk submenu ini.</p>
                                @endforelse
                            </div>

                            <form action="{{ route('content.profile-menu-items.store', $pMenu) }}" method="POST" class="flex flex-col sm:flex-row gap-2.5 pt-1">
                                @csrf
                                <input type="hidden" name="_tab" value="profil">
                                <input type="text" name="content" required placeholder="Tambah rincian poin baru..."
                                       class="flex-1 px-4 py-2.5 text-xs bg-slate-50 border border-slate-300 rounded-2xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-600">
                                <button type="submit"
                                        class="px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white rounded-2xl text-xs font-bold transition cursor-pointer">
                                    + Tambah Poin
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="py-12 text-center text-xs text-slate-400">
                        Belum ada submenu profil. Klik <strong>+ Tambah</strong> di panel kiri untuk mulai mengisi.
                    </div>
                @endforelse
            </div>
        </div>

        {{-- ===================================================================== --}}
        {{-- TAB 2: LAYANAN (SUBMENU LAYANAN & PROGRAM KERJA / RINCIANNYA)       --}}
        {{-- ===================================================================== --}}
        <div x-show="activeTab === 'layanan'" x-cloak class="grid grid-cols-1 lg:grid-cols-12 min-h-[460px]">

            {{-- Kolom Kiri: Daftar Submenu Layanan --}}
            <div class="lg:col-span-4 border-b lg:border-b-0 lg:border-r border-slate-200 p-6 space-y-4">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-base font-extrabold text-slate-900">Submenu Layanan</h2>
                    <button type="button"
                            @click="showAddServiceForm = !showAddServiceForm"
                            class="px-3 py-1.5 rounded-xl bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-xs font-bold transition cursor-pointer">
                        <span x-show="!showAddServiceForm">+ Tambah</span>
                        <span x-show="showAddServiceForm" x-cloak>Tutup</span>
                    </button>
                </div>

                {{-- Form Tambah Submenu Layanan Baru --}}
                <form x-show="showAddServiceForm"
                      x-cloak
                      action="{{ route('content.services.store') }}"
                      method="POST"
                      enctype="multipart/form-data"
                      class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
                    @csrf
                    <input type="hidden" name="_tab" value="layanan">
                    <p class="text-xs font-bold text-slate-800">Tambah Submenu Layanan</p>

                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Urutan</label>
                        <input type="number" name="order_num" min="1" placeholder="1"
                               class="w-full px-3 py-2 text-xs bg-white border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-600">
                    </div>

                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Nama Submenu Layanan</label>
                        <input type="text" name="title" required placeholder="misal: Audit"
                               class="w-full px-3 py-2 text-xs bg-white border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-600">
                    </div>

                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Ringkasan</label>
                        <textarea name="summary" rows="2" placeholder="Deskripsi singkat layanan &amp; program kerja..."
                                  class="w-full px-3 py-2 text-xs bg-white border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-600"></textarea>
                    </div>

                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Gambar (Opsional)</label>
                        <input type="file" name="image" accept="image/*"
                               class="w-full text-[11px] text-slate-600 file:mr-2.5 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[11px] file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                    </div>

                    <button type="submit"
                            class="w-full py-2 bg-indigo-700 hover:bg-indigo-800 text-white rounded-xl text-xs font-bold transition cursor-pointer">
                        Simpan Submenu Layanan
                    </button>
                </form>

                {{-- List Submenu Layanan --}}
                <div class="space-y-1.5">
                    @forelse ($servicesCollection as $sMenu)
                        <button type="button"
                                @click="selectedServiceId = {{ $sMenu->id }}"
                                :class="selectedServiceId === {{ $sMenu->id }}
                                    ? 'bg-indigo-50/90 text-indigo-800 font-bold'
                                    : 'text-slate-700 hover:bg-slate-50 font-semibold'"
                                class="w-full flex items-center justify-between gap-3 px-4 py-3 rounded-2xl text-left text-sm transition cursor-pointer">
                            <span class="truncate">{{ $sMenu->title }}</span>
                            <span class="text-slate-400 text-xs shrink-0">&rsaquo;</span>
                        </button>
                    @empty
                        <div class="p-6 rounded-2xl border border-dashed border-slate-200 text-center text-xs text-slate-400">
                            Belum ada submenu layanan. Klik <strong>+ Tambah</strong> untuk membuat submenu pertama.
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Kolom Kanan: Editor Submenu Layanan & Program Kerja / Rinciannya --}}
            <div class="lg:col-span-8 p-6 md:p-8">
                @forelse ($servicesCollection as $sMenu)
                    <div x-show="selectedServiceId === {{ $sMenu->id }}" x-cloak class="space-y-6">
                        <div class="flex flex-wrap items-start justify-between gap-3 border-b border-slate-100 pb-4">
                            <div>
                                <h3 class="text-xl font-extrabold text-slate-900">Edit {{ $sMenu->title }}</h3>
                            </div>

                            <form action="{{ route('content.services.destroy', $sMenu) }}"
                                  method="POST"
                                  onsubmit="return confirm('Hapus submenu layanan ini beserta seluruh program kerja/rinciannya?')">
                                @csrf
                                @method('DELETE')
                                <input type="hidden" name="_tab" value="layanan">
                                <button type="submit"
                                        class="px-3.5 py-2 rounded-xl text-xs font-bold text-rose-600 hover:bg-rose-50 transition cursor-pointer">
                                    Hapus Submenu
                                </button>
                            </form>
                        </div>

                        <form action="{{ route('content.services.update', $sMenu) }}"
                              method="POST"
                              enctype="multipart/form-data"
                              class="space-y-4">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="_tab" value="layanan">

                            <div class="grid grid-cols-1 sm:grid-cols-12 gap-4">
                                <div class="sm:col-span-3">
                                    <label class="block text-xs font-bold text-slate-800 mb-1.5">Urutan</label>
                                    <input type="number" name="order_num" min="1" value="{{ old('order_num', $sMenu->order_num) }}"
                                           class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-2xl focus:outline-none focus:ring-2 focus:ring-indigo-600">
                                </div>
                                <div class="sm:col-span-9">
                                    <label class="block text-xs font-bold text-slate-800 mb-1.5">Nama Submenu Layanan</label>
                                    <input type="text" name="title" required value="{{ old('title', $sMenu->title) }}"
                                           class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-2xl focus:outline-none focus:ring-2 focus:ring-indigo-600">
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-800 mb-1.5">Ringkasan Layanan</label>
                                <textarea name="summary" rows="3"
                                          class="w-full px-4 py-3 text-sm border border-slate-300 rounded-2xl focus:outline-none focus:ring-2 focus:ring-indigo-600">{{ old('summary', $sMenu->summary) }}</textarea>
                            </div>

                            <div class="space-y-2">
                                <label class="block text-xs font-bold text-slate-800">Gambar (Opsional)</label>
                                @if (!empty($sMenu->image_path))
                                    <div class="flex items-center gap-3 p-2.5 rounded-2xl bg-slate-50 border border-slate-200/80 w-fit">
                                        <img src="{{ asset('storage/' . $sMenu->image_path) }}"
                                             alt="{{ $sMenu->title }}"
                                             class="h-16 w-24 object-cover rounded-xl border border-slate-200">
                                        <span class="text-xs text-slate-500">Gambar saat ini terpasang</span>
                                    </div>
                                @endif
                                <input type="file" name="image" accept="image/*"
                                       class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                            </div>

                            <div class="flex justify-end">
                                <button type="submit"
                                        class="px-6 py-2.5 bg-indigo-700 hover:bg-indigo-800 text-white rounded-2xl text-xs font-bold shadow-sm transition cursor-pointer">
                                    Simpan Perubahan
                                </button>
                            </div>
                        </form>

                        {{-- Program Kerja & Rincian pada Submenu Layanan Ini --}}
                        <div class="pt-5 border-t border-slate-100 space-y-3">
                            <h4 class="text-sm font-extrabold text-slate-800">
                                Program Kerja &amp; Rincian {{ $sMenu->title }} ({{ $sMenu->items->count() }})
                            </h4>

                            <div class="space-y-2.5">
                                @forelse ($sMenu->items as $item)
                                    <div x-data="{ editingItem: false }" class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-2">
                                        <div class="flex items-start justify-between gap-3">
                                            <p class="text-xs sm:text-sm text-slate-700 leading-relaxed whitespace-pre-line">{{ $item->content }}</p>
                                            <div class="flex items-center gap-2 shrink-0">
                                                <button type="button"
                                                        @click="editingItem = !editingItem"
                                                        class="text-xs font-bold text-indigo-700 hover:underline cursor-pointer">
                                                    Edit
                                                </button>
                                                <form action="{{ route('content.service-items.destroy', $item) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <input type="hidden" name="_tab" value="layanan">
                                                    <button type="submit"
                                                            class="text-xs font-bold text-rose-600 hover:underline cursor-pointer">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </div>

                                        <form x-show="editingItem"
                                              x-cloak
                                              action="{{ route('content.service-items.update', $item) }}"
                                              method="POST"
                                              class="flex flex-col sm:flex-row gap-2 pt-2 border-t border-slate-200/70">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="_tab" value="layanan">
                                            <input type="text" name="content" required value="{{ $item->content }}"
                                                   class="flex-1 px-3.5 py-2 text-xs bg-white border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-600">
                                            <button type="submit"
                                                    class="px-4 py-2 bg-indigo-700 hover:bg-indigo-800 text-white rounded-xl text-xs font-bold cursor-pointer">
                                                Simpan
                                            </button>
                                        </form>
                                    </div>
                                @empty
                                    <p class="text-xs text-slate-400">Belum ada program kerja atau rincian untuk submenu layanan ini.</p>
                                @endforelse
                            </div>

                            <form action="{{ route('content.service-items.store', $sMenu) }}" method="POST" class="flex flex-col sm:flex-row gap-2.5 pt-1">
                                @csrf
                                <input type="hidden" name="_tab" value="layanan">
                                <input type="text" name="content" required placeholder="Tambah program kerja atau rincian layanan..."
                                       class="flex-1 px-4 py-2.5 text-xs bg-slate-50 border border-slate-300 rounded-2xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-600">
                                <button type="submit"
                                        class="px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white rounded-2xl text-xs font-bold transition cursor-pointer">
                                    + Tambah Program Kerja
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="py-12 text-center text-xs text-slate-400">
                        Belum ada submenu layanan. Klik <strong>+ Tambah</strong> di panel kiri untuk menambahkan.
                    </div>
                @endforelse
            </div>
        </div>

    </div>
</div>
@endsection
