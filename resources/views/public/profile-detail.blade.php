<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $page['title'] }} - SPI ITH</title>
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
                    <a href="{{ route('public.home') }}" class="{{ request()->routeIs('public.home') ? 'text-indigo-600 font-bold' : 'text-slate-600 hover:text-indigo-600 transition' }}">Beranda</a>

                    <div class="relative"
                         x-data="{ open: false }"
                         @click.outside="open = false"
                         @keydown.escape.window="open = false">
                        <button type="button"
                                @click="open = !open"
                                :aria-expanded="open"
                                class="flex items-center gap-1 text-xs font-semibold {{ request()->routeIs('public.profile*', 'public.vision-mission') ? 'text-indigo-600 font-bold' : 'text-slate-600 hover:text-indigo-600' }} transition cursor-pointer">
                            <span>Profil SPI</span>
                            <span :class="open ? 'rotate-180' : ''" class="text-[10px] leading-none transition-transform duration-150 inline-block">▼</span>
                        </button>

                        @include('public.partials.profile-dropdown')
                    </div>

                    <div class="relative"
                         x-data="{ open: false }"
                         @click.outside="open = false"
                         @keydown.escape.window="open = false">
                        <button type="button"
                                @click="open = !open"
                                :aria-expanded="open"
                                class="flex items-center gap-1 text-xs font-semibold {{ request()->routeIs('public.work-programs*', 'public.service*') ? 'text-indigo-600 font-bold' : 'text-slate-600 hover:text-indigo-600' }} transition cursor-pointer">
                            <span>Layanan</span>
                            <span :class="open ? 'rotate-180' : ''" class="text-[10px] leading-none transition-transform duration-150 inline-block">▼</span>
                        </button>

                        @include('public.partials.services-dropdown')
                    </div>

                    <a href="{{ route('surveys.index') }}" class="{{ request()->routeIs('surveys.*') ? 'text-indigo-600 font-bold' : 'text-slate-600 hover:text-indigo-600 transition' }}">Survey</a>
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

    <!-- Konten Detail Profil SPI -->
    <main class="max-w-4xl mx-auto px-6 py-12 flex-1 w-full">
        <div class="bg-white p-8 rounded-2xl border border-slate-200 shadow-sm space-y-6">
            <div class="space-y-2 border-b border-slate-100 pb-5">
                @if (!empty($page['code']))
                    <span class="text-xs font-bold text-indigo-600 uppercase tracking-wider">Profil SPI {{ $page['code'] }}</span>
                @endif
                <h1 class="text-2xl md:text-3xl font-extrabold text-slate-800">{{ $page['title'] }}</h1>
                @if (!empty($page['summary']))
                    <p class="text-sm text-slate-600 leading-relaxed whitespace-pre-line">{{ $page['summary'] }}</p>
                @endif
            </div>

            @if (!empty($page['items']))
                <div class="space-y-3">
                    @foreach ($page['items'] as $item)
                        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/70 text-sm text-slate-700 leading-relaxed">
                            {{ $item }}
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </main>

    <footer class="bg-slate-900 text-slate-400 text-xs py-8 border-t border-slate-800 text-center mt-auto">
        <p>&copy; {{ date('Y') }} Satuan Pengawas Intern (SPI) - Institut Teknologi Bacharuddin Jusuf Habibie.</p>
    </footer>

</body>
</html>
