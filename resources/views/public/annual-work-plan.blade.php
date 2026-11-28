<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rencana Kerja Tahunan 2026 - SPI ITH</title>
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

                        @include('public.partials.work-programs-dropdown', ['programs' => $programs])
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
            <h1 class="text-3xl font-extrabold tracking-tight">Rencana Kerja Tahunan 2026</h1>
            <p class="text-xs md:text-sm text-slate-400">Klik salah satu program kerja untuk membuka halaman rinciannya masing-masing.</p>
        </div>
    </div>

    <!-- Daftar Program Kerja (Masing-Masing Mengarah ke Halaman Sendiri) -->
    <main class="max-w-6xl mx-auto w-full px-6 py-12 flex-1">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @forelse ($programs as $prog)
                <a href="{{ route('public.work-programs.show', $prog) }}"
                   class="bg-white p-6 rounded-2xl border border-slate-200 hover:border-indigo-300 shadow-sm hover:shadow transition flex items-center justify-between gap-4 group">
                    <div class="flex items-start gap-4">
                        <span class="w-8 h-8 rounded-xl bg-indigo-50 text-indigo-700 font-extrabold text-xs flex items-center justify-center shrink-0 border border-indigo-100">
                            {{ $prog->order_num }}
                        </span>
                        <div class="space-y-1">
                            <h2 class="text-sm font-bold text-slate-800 group-hover:text-indigo-700 transition leading-snug">
                                {{ $prog->title }}
                            </h2>
                            <p class="text-xs text-slate-500 line-clamp-2 leading-relaxed">
                                {{ $prog->description ?: 'Buka halaman detail program kerja.' }}
                            </p>
                        </div>
                    </div>
                    <span class="text-xs font-bold text-indigo-600 shrink-0 group-hover:translate-x-0.5 transition-transform">
                        &rarr;
                    </span>
                </a>
            @empty
                <div class="col-span-2 p-8 text-center bg-white rounded-2xl border border-slate-200 text-xs text-slate-400">
                    Belum ada data program kerja yang ditambahkan.
                </div>
            @endforelse
        </div>
    </main>

    <footer class="bg-slate-900 text-slate-400 text-xs py-8 border-t border-slate-800 text-center mt-auto">
        <p>&copy; {{ date('Y') }} Satuan Pengawas Intern (SPI) - Institut Teknologi Bacharuddin Jusuf Habibie.</p>
    </footer>

</body>
</html>
