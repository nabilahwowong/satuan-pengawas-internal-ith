<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $page['title'] ?? $program->title }} - SPI ITH</title>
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
                <nav class="hidden md:flex items-center gap-5 text-xs font-semibold text-slate-600">
                    <a href="{{ route('public.home') }}" class="hover:text-indigo-600 transition">Beranda</a>
                    <a href="{{ route('public.vision-mission') }}" class="hover:text-indigo-600 transition">Visi &amp; Misi</a>
                    <div class="relative"
                         x-data="{ open: false }"
                         @click.outside="open = false"
                         @keydown.escape.window="open = false">
                        <button type="button"
                                @click="open = !open"
                                :aria-expanded="open"
                                class="flex items-center gap-1 text-xs font-bold text-indigo-600 transition cursor-pointer">
                            <span>Program Kerja</span>
                            <span :class="open ? 'rotate-180' : ''" class="text-[10px] leading-none transition-transform duration-150 inline-block">▼</span>
                        </button>

                    @include('public.partials.service-dropdown')
                    </div>
                    <a href="{{ route('surveys.index') }}" class="hover:text-indigo-600 transition">Survei Layanan</a>
                </nav>

                @auth
                    <a href="{{ route(Auth::user()->role . '.dashboard') }}" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-xs font-semibold shadow-sm transition">
                        Dashboard ({{ strtoupper(Auth::user()->role) }}) &rarr;
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-xs font-semibold shadow-sm transition">
                        Portal Internal &rarr;
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Konten Detail Halaman -->
    <main class="max-w-4xl mx-auto w-full px-6 py-12 flex-1">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8 space-y-5">
            <div class="flex items-center justify-between gap-2 border-b border-slate-100 pb-4">
                <span class="text-xs font-bold text-indigo-600 bg-indigo-50 px-3 py-1 rounded-md">
                    {{ isset($page) ? 'Rencana Kerja Tahunan SPI 2026' : 'Program #' . $program->order_num }}
                </span>
                <a href="{{ route('public.home') }}" class="text-xs font-medium text-slate-500 hover:text-indigo-600">
                    &larr; Kembali ke Beranda
                </a>
            </div>

            @if (isset($page))
                <h1 class="text-2xl font-extrabold text-slate-800">{{ $page['title'] }}</h1>
                <p class="text-sm text-slate-600 leading-relaxed">{{ $page['summary'] }}</p>

                <ul class="space-y-2.5 pt-2">
                    @forelse ($page['items'] as $item)
                        @php
                            $text = is_array($item) ? ($item['text'] ?? '') : $item;
                        @endphp
                        <li class="p-3.5 rounded-xl bg-slate-50 border border-slate-100 text-xs sm:text-sm text-slate-700 leading-relaxed">
                            {{ $text }}
                        </li>
                    @empty
                        <li class="p-3.5 rounded-xl bg-slate-50 border border-slate-100 text-xs sm:text-sm text-slate-400">
                            Belum ada data program kerja yang ditambahkan oleh auditor.
                        </li>
                    @endforelse
                </ul>
            @else
                <h1 class="text-2xl font-extrabold text-slate-800">{{ $program->title }}</h1>
                <p class="text-sm text-slate-600 leading-relaxed whitespace-pre-line">
                    {{ $program->description ?: 'Belum ada uraian untuk program kerja ini.' }}
                </p>
            @endif
        </div>
    </main>

    <!-- Footer Publik -->
    <footer class="bg-slate-900 text-slate-400 text-xs py-8 border-t border-slate-800 text-center mt-auto">
        <p>&copy; {{ date('Y') }} Satuan Pengawas Intern (SPI) - Institut Teknologi Bacharuddin Jusuf Habibie.</p>
    </footer>

</body>
</html>
