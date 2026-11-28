<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cakupan Pengawasan - SPI ITH</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased font-sans flex flex-col min-h-screen">

    <!-- Navbar Publik -->
    <header class="bg-white/95 backdrop-blur-md border-b border-slate-200 sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-6 h-20 flex items-center justify-between">
            <a href="{{ route('public.home') }}" class="flex items-center gap-2">
                <span class="text-2xl font-black tracking-tight text-indigo-700">SPI ITH</span>
                <span class="text-xs text-slate-500 hidden sm:inline-block border-l border-slate-300 pl-2">Satuan Pengawas Intern</span>
            </a>

            <div class="flex items-center gap-6">
                <nav class="hidden md:flex items-center gap-5 text-xs font-semibold">
                    <a href="{{ route('public.home') }}" class="text-slate-600 hover:text-indigo-600 transition">Beranda</a>
                    <a href="{{ route('public.vision-mission') }}" class="text-slate-600 hover:text-indigo-600 transition">Visi &amp; Misi</a>

                    <div class="relative"
                         x-data="{ open: false }"
                         @click.outside="open = false"
                         @keydown.escape.window="open = false">
                        <button type="button"
                                @click="open = !open"
                                :aria-expanded="open"
                                class="flex items-center gap-1 text-xs font-semibold text-indigo-600 font-bold transition cursor-pointer">
                            <span>Program Kerja</span>
                            <span :class="open ? 'rotate-180' : ''" class="text-[10px] leading-none transition-transform duration-150 inline-block">▼</span>
                        </button>

                        @include('public.partials.work-programs-dropdown')
                    </div>

                    <a href="{{ route('surveys.index') }}" class="text-slate-600 hover:text-indigo-600 transition">Survei Layanan</a>
                </nav>

                @auth
                    <a href="{{ route(Auth::user()->role . '.dashboard') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-lg text-xs font-semibold">
                        Dashboard &rarr;
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-lg text-xs font-semibold">
                        Portal Internal &rarr;
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Header Judul -->
    <div class="bg-slate-900 text-white py-14 px-6 text-center">
        <div class="max-w-3xl mx-auto space-y-2">
            <span class="text-xs font-bold text-indigo-400 uppercase tracking-widest">Program Kerja SPI</span>
            <h1 class="text-3xl font-extrabold tracking-tight">Cakupan Pengawasan &amp; Pendampingan</h1>
            <p class="text-xs md:text-sm text-slate-400">Ruang lingkup kegiatan pengawasan, lima aspek objek pemeriksaan, dan peran manajemen risiko di lingkungan ITH.</p>
        </div>
    </div>

    <!-- Konten Utama -->
    <main class="max-w-6xl mx-auto w-full px-6 py-12 flex-1 space-y-12">

        <!-- 1. Ruang Lingkup Kegiatan SPI (Bagian 2.1 - 2.3) -->
        <section class="space-y-4">
            <h2 class="text-lg font-bold text-slate-800">Ruang Lingkup Kegiatan SPI</h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- 2.1 Audit & Reviu/Monev -->
                <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm space-y-3">
                    <span class="inline-block px-2.5 py-1 rounded-lg bg-indigo-50 text-indigo-700 text-[11px] font-bold">
                        Audit &amp; Reviu / Monev
                    </span>
                    <h3 class="text-base font-bold text-slate-800">Pengawasan &amp; Evaluasi</h3>
                    <ul class="text-xs text-slate-600 space-y-2 leading-relaxed list-disc pl-4">
                        <li><strong class="text-slate-800">Audit Laporan Keuangan:</strong> Memeriksa keandalan dan akurasi laporan keuangan institut tiap semester.</li>
                        <li><strong class="text-slate-800">Reviu/Monev Penyerapan Anggaran:</strong> Memastikan efisiensi dan kesesuaian penggunaan anggaran unit.</li>
                        <li><strong class="text-slate-800">Reviu RBA Probity:</strong> Menilai kesesuaian Rencana Anggaran Unit dengan Perjanjian Kinerja dan tujuan institut.</li>
                        <li><strong class="text-slate-800">Audit Kepatutan:</strong> Memastikan kepatuhan terhadap peraturan perundang-undangan dan kebijakan kampus.</li>
                    </ul>
                </div>

                <!-- 2.2 Pendampingan & Konsultasi -->
                <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm space-y-3">
                    <span class="inline-block px-2.5 py-1 rounded-lg bg-sky-50 text-sky-700 text-[11px] font-bold">
                        Pendampingan &amp; Konsultasi
                    </span>
                    <h3 class="text-base font-bold text-slate-800">Asistensi Unit Kerja</h3>
                    <ul class="text-xs text-slate-600 space-y-2 leading-relaxed list-disc pl-4">
                        <li><strong class="text-slate-800">Pendampingan Pemeriksaan:</strong> Mendampingi unit kerja dalam proses pemeriksaan internal maupun eksternal.</li>
                        <li><strong class="text-slate-800">Pendampingan Penyusunan Laporan:</strong> Membantu penyusunan laporan pertanggungjawaban sesuai standar yang berlaku.</li>
                        <li><strong class="text-slate-800">Konsultasi Manajemen Risiko:</strong> Membantu unit kerja meningkatkan efektivitas pengelolaan dan mitigasi risiko.</li>
                    </ul>
                </div>

                <!-- 2.3 Penguatan Sistem Pengendalian Internal -->
                <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm space-y-3">
                    <span class="inline-block px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 text-[11px] font-bold">
                        Pengendalian Internal
                    </span>
                    <h3 class="text-base font-bold text-slate-800">Penguatan SPIP &amp; Tindak Lanjut</h3>
                    <ul class="text-xs text-slate-600 space-y-2 leading-relaxed list-disc pl-4">
                        <li><strong class="text-slate-800">Pemantauan Tindak Lanjut:</strong> Memastikan seluruh rekomendasi hasil audit sebelumnya ditindaklanjuti secara tuntas.</li>
                        <li><strong class="text-slate-800">Penguatan SDM SPI:</strong> Pengembangan kompetensi berkelanjutan bagi auditor internal kampus.</li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- 2. Lima Aspek Pengawasan (Bagian 2.6) -->
        <section class="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm space-y-5">
            <div>
                <span class="text-xs font-bold text-indigo-600 uppercase tracking-wider">Instrumen Pemeriksaan</span>
                <h2 class="text-lg font-bold text-slate-800 mt-1">Lima Aspek yang Diawasi SPI</h2>
                <p class="text-xs text-slate-500 mt-1">Pelaksanaan pengawasan SPI mencakup lima aspek utama tata kelola perguruan tinggi:</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                @php
                    $aspects = [
                        ['01', 'Kebijakan & Program', 'Kesesuaian pelaksanaan program kerja dengan arah kebijakan dan rencana strategis institut.'],
                        ['02', 'Keuangan', 'Pengelolaan anggaran yang bersumber dari APBN/Hibah maupun PNBP secara akuntabel.'],
                        ['03', 'Barang Milik Negara', 'Tertib administrasi, pemanfaatan, dan pemeliharaan gedung, ATK, serta aset BMN.'],
                        ['04', 'Sumber Daya Manusia', 'Kepatuhan tata kelola administrasi, pembagian tugas, dan kapasitas SDM unit kerja.'],
                        ['05', 'Kinerja', 'Capaian indikator kinerja utama dan sasaran mutu unit kerja secara berkala.'],
                    ];
                @endphp

                @foreach ($aspects as $aspect)
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-2">
                        <span class="text-xs font-black text-indigo-600">{{ $aspect[0] }}</span>
                        <h3 class="text-sm font-bold text-slate-800">{{ $aspect[1] }}</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">{{ $aspect[2] }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- 3. Pelaksanaan Manajemen Risiko (Bagian 2.9) -->
        <section class="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm space-y-5">
            <div class="space-y-2">
                <span class="text-xs font-bold text-indigo-600 uppercase tracking-wider">Lini Ketiga Pengawasan Independen</span>
                <h2 class="text-lg font-bold text-slate-800">Pelaksanaan Manajemen Risiko</h2>
                <p class="text-xs md:text-sm text-slate-600 leading-relaxed">
                    SPI bertindak sebagai <strong class="text-slate-800">Lini Ketiga (Pengawasan Independen)</strong> yang mendukung lini pertama (unit operasional) dan lini kedua (manajemen risiko) dalam membangun sistem peringatan dini, mendampingi pemetaan risiko unit kerja, serta mengevaluasi risiko agar tidak berkembang menjadi temuan.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 pt-2">
                <div class="p-4 rounded-2xl border border-slate-200 space-y-1.5">
                    <h3 class="text-xs font-bold text-slate-800">Pengawasan &amp; Audit Berkala</h3>
                    <p class="text-xs text-slate-500 leading-relaxed">Menguji keandalan sistem pengendalian internal dan mengidentifikasi kelemahan operasional, keuangan, maupun kepatuhan.</p>
                </div>
                <div class="p-4 rounded-2xl border border-slate-200 space-y-1.5">
                    <h3 class="text-xs font-bold text-slate-800">Identifikasi &amp; Pemetaan Risiko</h3>
                    <p class="text-xs text-slate-500 leading-relaxed">Membantu unit kerja memetakan proses bisnis dan titik kritis risiko (termasuk SPIP untuk pencegahan potensi korupsi).</p>
                </div>
                <div class="p-4 rounded-2xl border border-slate-200 space-y-1.5">
                    <h3 class="text-xs font-bold text-slate-800">Evaluasi &amp; Pelaporan</h3>
                    <p class="text-xs text-slate-500 leading-relaxed">Memastikan rekomendasi audit dijalankan dan melaporkan perkembangan tindak lanjut kepada pimpinan institut.</p>
                </div>
                <div class="p-4 rounded-2xl border border-slate-200 space-y-1.5">
                    <h3 class="text-xs font-bold text-slate-800">Konsultasi &amp; Peningkatan Kapasitas</h3>
                    <p class="text-xs text-slate-500 leading-relaxed">Memberikan konsultasi serta memperkuat budaya sadar risiko melalui workshop, bimtek, dan sertifikasi CRA/CRP.</p>
                </div>
                <div class="p-4 rounded-2xl border border-slate-200 space-y-1.5 md:col-span-2 lg:col-span-2">
                    <h3 class="text-xs font-bold text-slate-800">Penjaminan Kualitas (Quality Assurance)</h3>
                    <p class="text-xs text-slate-500 leading-relaxed">Memastikan pencapaian tujuan organisasi dengan meminimalkan risiko serta mendukung capaian akreditasi dan standar mutu perguruan tinggi.</p>
                </div>
            </div>
        </section>

    </main>

    <footer class="bg-slate-900 text-slate-400 text-xs py-8 border-t border-slate-800 text-center mt-auto">
        <p>&copy; {{ date('Y') }} Satuan Pengawas Intern (SPI) - Institut Teknologi Bacharuddin Jusuf Habibie.</p>
    </footer>

</body>
</html>
