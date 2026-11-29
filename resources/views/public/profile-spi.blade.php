<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil SPI - SPI ITH</title>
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
                                class="flex items-center gap-1 text-xs font-semibold {{ request()->routeIs('public.vision-mission') ? 'text-indigo-600 font-bold' : 'text-slate-600 hover:text-indigo-600' }} transition cursor-pointer">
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

                        @include('public.partials.service-dropdown')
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

    <!-- Header Judul -->
    <div class="bg-slate-900 text-white py-14 px-6 text-center">
        <div class="max-w-3xl mx-auto space-y-2">
            <span class="text-xs font-bold text-indigo-400 uppercase tracking-widest">Profil SPI</span>
            <h1 class="text-3xl font-extrabold tracking-tight">{{ $sections[$activeSection] ?? 'Profil SPI ITH' }}</h1>
            <p class="text-xs md:text-sm text-slate-400">Satuan Pengawas Intern - Institut Teknologi Bacharuddin Jusuf Habibie.</p>
            @auth
                @if (Auth::user()->role === 'auditor')
                    <div class="pt-2">
                        <a href="{{ route('content.index') }}" class="inline-block px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white rounded-lg text-xs font-semibold transition">
                            Edit Profil &amp; Layanan &rarr;
                        </a>
                    </div>
                @endif
            @endauth
        </div>
    </div>

    <!-- Navigasi Tab Bagian Profil -->
    <div class="bg-white border-b border-slate-200">
        <div class="max-w-4xl mx-auto px-6 py-3 flex flex-wrap gap-2 text-xs font-semibold">
            @foreach ($sections as $key => $label)
                <a href="{{ route('public.vision-mission', ['section' => $key]) }}"
                   class="px-3.5 py-1.5 rounded-lg transition {{ $activeSection === $key ? 'bg-indigo-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>
    </div>

    <!-- Konten Profil SPI -->
    <main class="max-w-4xl mx-auto px-6 py-12 flex-1 space-y-6">
        @if ($activeSection === 'struktur-organisasi')
            <div class="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm space-y-3">
                <span class="text-xs font-bold text-indigo-600 uppercase tracking-wider">Struktur Organisasi</span>
                <h2 class="text-xl font-bold text-slate-800">Struktur Organisasi SPI ITH</h2>
                <p class="text-sm text-slate-600 leading-relaxed whitespace-pre-line">{{ $profile->structure ?? $profile->about }}</p>
            </div>
        @elseif ($activeSection === 'sejarah')
            <div class="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm space-y-3">
                <span class="text-xs font-bold text-indigo-600 uppercase tracking-wider">Sejarah</span>
                <h2 class="text-xl font-bold text-slate-800">Sejarah Pembentukan SPI ITH</h2>
                <p class="text-sm text-slate-600 leading-relaxed whitespace-pre-line">{{ $profile->history ?? $profile->about }}</p>
            </div>
        @elseif ($activeSection === 'dasar-hukum')
            <div class="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm space-y-3">
                <span class="text-xs font-bold text-indigo-600 uppercase tracking-wider">Dasar Hukum</span>
                <h2 class="text-xl font-bold text-slate-800">Dasar Hukum Pengawasan Internal</h2>
                <p class="text-sm text-slate-600 leading-relaxed whitespace-pre-line">{{ $profile->legal_basis ?? $profile->about }}</p>
            </div>
        @elseif ($activeSection === 'ruang-lingkup')
            <div class="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm space-y-3">
                <span class="text-xs font-bold text-indigo-600 uppercase tracking-wider">Ruang Lingkup</span>
                <h2 class="text-xl font-bold text-slate-800">Ruang Lingkup Tugas &amp; Pengawasan</h2>
                <p class="text-sm text-slate-600 leading-relaxed whitespace-pre-line">{{ $profile->scope ?? $profile->about }}</p>
            </div>
        @else
            <div class="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm space-y-3">
                <span class="text-xs font-bold text-indigo-600 uppercase tracking-wider">Tentang Organisasi</span>
                <h2 class="text-xl font-bold text-slate-800">Satuan Pengawas Intern ITH</h2>
                <p class="text-sm text-slate-600 leading-relaxed">{{ $profile->about }}</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm space-y-3">
                    <h3 class="text-lg font-bold text-slate-800">Visi SPI</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">{{ $profile->vision }}</p>
                </div>

                <div class="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm space-y-3">
                    <h3 class="text-lg font-bold text-slate-800">Misi SPI</h3>
                    <div class="text-sm text-slate-600 leading-relaxed whitespace-pre-line">{{ $profile->mission }}</div>
                </div>
            </div>
        @endif
    </main>

    <footer class="bg-slate-900 text-slate-400 text-xs py-8 border-t border-slate-800 text-center mt-auto">
        <p>&copy; {{ date('Y') }} Satuan Pengawas Intern (SPI) - Institut Teknologi Bacharuddin Jusuf Habibie.</p>
    </footer>

</body>
</html>
