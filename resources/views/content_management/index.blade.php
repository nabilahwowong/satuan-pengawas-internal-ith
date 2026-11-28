@extends('layouts.app')
@section('title', 'Kelola Konten Publik SPI')
@section('page_heading', 'Pengelolaan Visi, Misi & Rencana Kerja Tahunan SPI 2026')

@section('content')
<div class="space-y-8">

    <!-- BAGIAN 1: FORM VISI, MISI & TENTANG SPI -->
    <div class="bg-white p-6 md:p-8 rounded-2xl border border-slate-200 shadow-sm">
        <div class="border-b border-slate-100 pb-4 mb-6">
            <h3 class="text-base font-bold text-slate-800">Profil, Visi &amp; Misi SPI ITH</h3>
            <p class="text-xs text-slate-500 mt-1">Perbarui profil organisasi, visi, dan misi SPI.</p>
        </div>

        <form action="{{ route('content.profile.update') }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Tentang Organisasi SPI ITH</label>
                <textarea name="about" rows="3" required class="w-full px-4 py-2.5 text-sm border border-slate-300 rounded-xl focus:ring-2 focus:ring-indigo-600 focus:outline-none">{{ old('about', $profile->about) }}</textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Visi SPI</label>
                    <textarea name="vision" rows="4" required class="w-full px-4 py-2.5 text-sm border border-slate-300 rounded-xl focus:ring-2 focus:ring-indigo-600 focus:outline-none">{{ old('vision', $profile->vision) }}</textarea>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Misi SPI (Pisahkan dengan baris baru per poin)</label>
                    <textarea name="mission" rows="4" required class="w-full px-4 py-2.5 text-sm border border-slate-300 rounded-xl focus:ring-2 focus:ring-indigo-600 focus:outline-none">{{ old('mission', $profile->mission) }}</textarea>
                </div>
            </div>

            <div class="flex justify-end pt-2">
                <button type="submit" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-bold transition shadow-sm cursor-pointer">
                    Simpan Visi &amp; Misi
                </button>
            </div>
        </form>
    </div>

    <!-- BAGIAN 2: PROGRAM KERJA PENGAWASAN TAHUNAN SPI -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
        <!-- Form Tambah Program Kerja -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
            <h3 class="text-sm font-bold text-slate-800 mb-4">+ Tambah Program Kerja Pengawasan</h3>
            <form action="{{ route('content.programs.store') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="status" value="terencana">

                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Nomor Urutan</label>
                    <input type="number" name="order_num" placeholder="misal: 11"
                           class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-600">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Nama Program Kerja</label>
                    <input type="text" name="title" required placeholder="misal: Pelaksanaan Pengawasan Non Akademik (Audit, Reviu dan Monev)"
                           class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-600">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Indikator, Target &amp; Rincian Output</label>
                    <textarea name="description" rows="4" placeholder="Tuliskan indikator kegiatan, target, dan rincian output..."
                              class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-600"></textarea>
                </div>

                <button type="submit" class="w-full py-2.5 bg-slate-800 hover:bg-slate-900 text-white rounded-xl text-xs font-bold transition cursor-pointer">
                    Simpan Program Kerja
                </button>
            </form>
        </div>

        <!-- Daftar Program Kerja -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-slate-200">
                <h3 class="text-sm font-bold text-slate-800">Daftar Program Kerja Pengawasan ({{ $programs->count() }})</h3>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse ($programs as $prog)
                    <div class="p-5 flex items-start justify-between gap-4 hover:bg-slate-50 transition">
                        <div class="space-y-1">
                            <span class="inline-block px-2 py-0.5 text-xs font-bold rounded bg-indigo-50 text-indigo-700">
                                #{{ $prog->order_num }}
                            </span>
                            <h4 class="text-sm font-bold text-slate-800">{{ $prog->title }}</h4>
                            @if ($prog->description)
                                <p class="text-xs text-slate-500 leading-relaxed whitespace-pre-line">{{ $prog->description }}</p>
                            @endif
                        </div>

                        <form action="{{ route('content.programs.destroy', $prog) }}" method="POST" onsubmit="return confirm('Hapus program kerja ini?')" class="shrink-0">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3 py-1.5 text-xs text-rose-600 hover:bg-rose-50 rounded-lg transition font-semibold cursor-pointer">
                                Hapus
                            </button>
                        </form>
                    </div>
                @empty
                    <div class="p-8 text-center text-slate-400 text-xs">Belum ada program kerja yang ditambahkan.</div>
                @endforelse
            </div>
        </div>
    </div>

</div>
@endsection
