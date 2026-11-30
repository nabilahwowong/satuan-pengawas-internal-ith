<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Survei Persepsi & Kepuasan Publik - SPI ITH</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col">

    <!-- NAVBAR PUBLIK SERAGAM -->
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-slate-200/80">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
            <a href="{{ route('public.home') }}" class="flex items-center gap-3 shrink-0">
                <div class="w-9 h-9 rounded-xl bg-blue-600 text-white font-black text-xs flex items-center justify-center shadow-xs">
                    SPI
                </div>
                <div class="leading-tight">
                    <span class="block text-xs font-extrabold text-slate-900 tracking-tight">SPI ITH</span>
                    <span class="block text-[10px] text-slate-500">Satuan Pengawas Internal</span>
                </div>
            </a>

            <nav class="hidden md:flex items-center gap-6 text-xs font-semibold text-slate-600">
                <a href="{{ route('public.home') }}" class="hover:text-blue-600 transition">Beranda</a>

                <!-- Dropdown Profil SPI -->
                <div class="relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                    <button type="button" @click="open = !open" class="flex items-center gap-1 hover:text-blue-600 transition cursor-pointer">
                        <span>Profil SPI</span>
                        <span class="text-[10px]">▾</span>
                    </button>
                    <div x-show="open" x-cloak
                         class="absolute left-0 mt-2 w-56 bg-white rounded-xl border border-slate-200 shadow-lg py-1.5 z-50">
                        <a href="{{ route('public.vision-mission') }}" class="block px-4 py-2 text-xs text-slate-700 hover:bg-slate-50 hover:text-blue-600">
                            Visi & Misi
                        </a>
                        @foreach ($profileMenus ?? collect() as $pm)
                            <a href="{{ route('public.profile.show', $pm->slug) }}" class="block px-4 py-2 text-xs text-slate-700 hover:bg-slate-50 hover:text-blue-600">
                                {{ $pm->title }}
                            </a>
                        @endforeach
                    </div>
                </div>

                <!-- Dropdown Layanan -->
                <div class="relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                    <button type="button" @click="open = !open" class="flex items-center gap-1 hover:text-blue-600 transition cursor-pointer">
                        <span>Layanan</span>
                        <span class="text-[10px]">▾</span>
                    </button>
                    <div x-show="open" x-cloak
                         class="absolute left-0 mt-2 w-56 bg-white rounded-xl border border-slate-200 shadow-lg py-1.5 z-50">
                        <a href="{{ route('public.work-programs') }}" class="block px-4 py-2 text-xs text-slate-700 hover:bg-slate-50 hover:text-blue-600">
                            Program Kerja Pengawasan
                        </a>
                        @foreach ($serviceMenus ?? collect() as $sm)
                            <a href="{{ route('public.service.show', $sm->slug) }}" class="block px-4 py-2 text-xs text-slate-700 hover:bg-slate-50 hover:text-blue-600">
                                {{ $sm->title }}
                            </a>
                        @endforeach
                    </div>
                </div>

                <a href="{{ route('surveys.index') }}" class="text-blue-600 font-bold">Survei</a>
            </nav>

            <div class="flex items-center gap-2">
                @auth
                    <a href="{{ route(Auth::user()->role . '.dashboard') }}"
                       class="px-3.5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold transition shadow-2xs">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="px-3.5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold transition shadow-2xs">
                        Portal Masuk
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- KONTEN UTAMA SURVEI -->
    <main class="flex-1 py-8 px-4 sm:px-6">
        <div class="max-w-3xl mx-auto bg-white p-6 md:p-8 rounded-2xl border border-slate-200 shadow-xs space-y-6">

            <!-- Header Survei -->
            <div class="border-b border-slate-100 pb-5">
                <span class="inline-block px-2.5 py-0.5 rounded-full bg-indigo-50 text-indigo-700 text-[10px] font-bold uppercase tracking-wider mb-2">
                    Partisipasi Publik
                </span>
                <h1 class="text-lg md:text-xl font-extrabold text-slate-900">
                    Survei Aspirasi & Persepsi Publik Kampus ITH
                </h1>
                <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                    Partisipasi Anda sangat berarti bagi pengawasan internal dalam mendorong perbaikan berkelanjutan, integritas, dan mutu layanan Institut Teknologi Bacharuddin Jusuf Habibie.
                </p>
            </div>

            @if (session('success'))
                <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-emerald-800 text-xs font-semibold">
                    ✅ {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="p-4 bg-rose-50 border border-rose-200 rounded-xl text-rose-700 text-xs font-semibold">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @forelse ($surveys as $survey)
                <form action="{{ route('surveys.store', $survey) }}" method="POST" class="space-y-6">
                    @csrf

                    @if (!empty($survey->title))
                        <div class="pb-1">
                            <h2 class="text-sm font-bold text-slate-800">{{ $survey->title }}</h2>
                            @if (!empty($survey->description))
                                <p class="text-xs text-slate-500 mt-0.5">{{ $survey->description }}</p>
                            @endif
                        </div>
                    @endif

                    <!-- Profil Pengunjung -->
                    <div class="p-5 bg-indigo-50/50 rounded-xl border border-indigo-100 space-y-4">
                        <h3 class="text-xs font-bold text-indigo-950 uppercase tracking-wider">Identitas Responden (Opsional)</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1">Nama Lengkap</label>
                                <input type="text" name="respondent_name" value="{{ old('respondent_name') }}" placeholder="Boleh dikosongkan (Anonim)"
                                       class="w-full px-3 py-2 text-xs bg-white border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-600">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1">Kategori Pengunjung <span class="text-rose-500">*</span></label>
                                <select name="visitor_category" required
                                        class="w-full px-3 py-2 text-xs bg-white border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-600">
                                    <option value="">-- Pilih Kategori Anda --</option>
                                    @foreach ([
                                        'Mahasiswa ITH',
                                        'Dosen / Tenaga Kependidikan',
                                        'Alumni ITH',
                                        'Orang Tua / Wali Mahasiswa',
                                        'Mitra Kerjasama / Industri',
                                        'Masyarakat Umum',
                                    ] as $cat)
                                        <option value="{{ $cat }}" {{ old('visitor_category') === $cat ? 'selected' : '' }}>
                                            {{ $cat }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Daftar Pertanyaan Survei -->
                    <div class="space-y-4 pt-1">
                        @foreach ($survey->questions as $idx => $q)
                            <div class="p-4 sm:p-5 bg-slate-50 rounded-xl border border-slate-200 space-y-3">
                                <p class="text-xs font-bold text-slate-800 leading-snug">
                                    {{ $idx + 1 }}. {{ $q->question_text }}
                                    @if ($q->question_type === 'rating_5' || ($q->is_required ?? false))
                                        <span class="text-rose-500">*</span>
                                    @endif
                                </p>

                                @if ($q->question_type === 'rating_5')
                                    <div class="flex flex-wrap items-center gap-2.5 sm:gap-3 text-xs text-slate-700 pt-1">
                                        <span class="text-[11px] text-slate-400">Sangat Tidak Puas</span>
                                        @for ($i = 1; $i <= 5; $i++)
                                            <label class="flex items-center gap-1.5 cursor-pointer px-3 py-1.5 bg-white border border-slate-200 rounded-lg hover:border-indigo-400 transition">
                                                <input type="radio"
                                                       name="answers[{{ $q->id }}]"
                                                       value="{{ $i }}"
                                                       {{ (string) old('answers.' . $q->id) === (string) $i ? 'checked' : '' }}
                                                       required
                                                       class="text-indigo-600 focus:ring-indigo-500">
                                                <span class="font-bold">{{ $i }}</span>
                                            </label>
                                        @endfor
                                        <span class="text-[11px] text-slate-400">Sangat Puas</span>
                                    </div>
                                @elseif ($q->question_type === 'text')
                                    <textarea name="answers[{{ $q->id }}]"
                                              rows="3"
                                              placeholder="Tuliskan pandangan, saran, atau harapan Anda..."
                                              class="w-full px-3 py-2 text-xs bg-white border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-600">{{ old('answers.' . $q->id) }}</textarea>
                                @endif
                            </div>
                        @endforeach
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex justify-end">
                        <button type="submit" class="w-full sm:w-auto px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 text-white rounded-xl text-xs font-bold shadow-xs transition cursor-pointer">
                            Kirim Penilaian & Aspirasi
                        </button>
                    </div>
                </form>
            @empty
                <div class="p-8 text-center text-slate-400 text-xs bg-slate-50 rounded-xl border border-slate-200/70">
                    Saat ini belum ada survei persepsi publik yang dipublikasikan.
                </div>
            @endforelse
        </div>
    </main>

    <!-- FOOTER PUBLIK RINGKAS -->
    <footer class="bg-white border-t border-slate-200/80 py-5 px-4 sm:px-6 mt-auto">
        <div class="max-w-6xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-2 text-[11px] text-slate-500">
            <p>&copy; {{ date('Y') }} Satuan Pengawas Internal — Institut Teknologi Bacharuddin Jusuf Habibie</p>
            <p>Jl. Balai Kota No. 1, Parepare &bull; spi@ith.ac.id</p>
        </div>
    </footer>
</body>
</html>
