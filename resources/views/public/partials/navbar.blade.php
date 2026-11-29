<header x-data="{ mobileOpen: false }"
        class="sticky top-0 z-50 bg-white border-b border-slate-200/90">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 h-20 flex items-center justify-between gap-4">
        <!-- Brand dengan Garis Vertikal Biru Tua -->
        <a href="{{ route('public.home') }}" class="flex items-stretch gap-3 shrink-0 group">
            <span class="w-1 bg-indigo-900 rounded-full my-0.5"></span>
            <div class="leading-tight flex flex-col justify-center">
                <span class="text-xl font-black tracking-tight text-indigo-950 font-serif">
                    SPI ITH
                </span>
                <span class="text-[11px] font-medium text-slate-500 mt-0.5">
                    Satuan Pengawas Internal
                </span>
            </div>
        </a>

        <!-- Menu Navigasi Desktop -->
        <div class="hidden md:flex items-center gap-7">
            <nav class="flex items-center gap-6 text-sm font-semibold text-slate-800">
                <a href="{{ route('public.home') }}"
                   class="{{ request()->routeIs('public.home') ? 'text-indigo-800 font-bold' : 'hover:text-indigo-800 transition' }}">
                    Beranda
                </a>

                <!-- Dropdown Profil SPI -->
                <div class="relative" x-data="{ open: false }" @click.outside="open = false" @keydown.escape.window="open = false">
                    <button type="button"
                            @click="open = !open"
                            :aria-expanded="open"
                            class="inline-flex items-center gap-1.5 hover:text-indigo-800 transition cursor-pointer py-2">
                        <span>Profil SPI</span>
                        <svg :class="open ? 'rotate-180' : ''"
                             class="w-3.5 h-3.5 text-indigo-950 transition-transform duration-150"
                             fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <div x-show="open"
                         x-cloak
                         class="absolute left-0 top-full mt-2 w-60 rounded-2xl bg-white border border-slate-200 shadow-lg py-2 z-[60]">
                        @if (!empty($profileMenus) && $profileMenus->count() > 0)
                            @foreach ($profileMenus as $pMenu)
                                <a href="{{ route('public.profile.show', $pMenu->slug) }}"
                                   class="block px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-indigo-50 hover:text-indigo-800 transition">
                                    {{ $pMenu->title }}
                                </a>
                            @endforeach
                        @else
                            <span class="block px-4 py-2 text-xs text-slate-400 italic">
                                Belum ada submenu profil
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Dropdown Layanan -->
                <div class="relative" x-data="{ open: false }" @click.outside="open = false" @keydown.escape.window="open = false">
                    <button type="button"
                            @click="open = !open"
                            :aria-expanded="open"
                            class="inline-flex items-center gap-1.5 hover:text-indigo-800 transition cursor-pointer py-2">
                        <span>Layanan</span>
                        <svg :class="open ? 'rotate-180' : ''"
                             class="w-3.5 h-3.5 text-indigo-950 transition-transform duration-150"
                             fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <div x-show="open"
                         x-cloak
                         class="absolute left-0 top-full mt-2 w-64 rounded-2xl bg-white border border-slate-200 shadow-lg py-2 z-[60]">
                        @if (!empty($serviceMenus) && $serviceMenus->count() > 0)
                            @foreach ($serviceMenus as $sMenu)
                                <a href="{{ route('public.service.show', $sMenu->slug) }}"
                                   class="block px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-indigo-50 hover:text-indigo-800 transition">
                                    {{ $sMenu->title }}
                                </a>
                            @endforeach
                        @else
                            <span class="block px-4 py-2 text-xs text-slate-400 italic">
                                Belum ada submenu layanan
                            </span>
                        @endif
                    </div>
                </div>

                <a href="{{ route('surveys.index') }}"
                   class="{{ request()->routeIs('surveys.*') ? 'text-indigo-800 font-bold' : 'hover:text-indigo-800 transition' }}">
                    Survei
                </a>
            </nav>

            <!-- Tombol Portal Masuk / Dashboard -->
            @auth
                <div class="flex items-center gap-2 shrink-0">
                    <a href="{{ route(auth()->user()->role . '.dashboard') }}"
                       class="px-4 py-2.5 bg-indigo-900 hover:bg-indigo-950 text-white rounded-lg text-xs font-bold shadow-2xs transition">
                        Dashboard ({{ strtoupper(auth()->user()->role) }})
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit"
                                class="px-3 py-2.5 bg-rose-50 hover:bg-rose-100 text-rose-600 rounded-lg text-xs font-semibold transition cursor-pointer">
                            Logout
                        </button>
                    </form>
                </div>
            @else
                <a href="{{ route('login') }}"
                   class="px-5 py-2.5 bg-indigo-900 hover:bg-indigo-950 text-white rounded-lg text-xs font-bold shadow-2xs transition shrink-0">
                    Portal Masuk
                </a>
            @endauth
        </div>

        <!-- Tombol Mobile -->
        <button type="button"
                @click="mobileOpen = !mobileOpen"
                class="md:hidden p-2 rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-50 cursor-pointer">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>
    </div>

    <!-- Menu Mobile -->
    <div x-show="mobileOpen" x-cloak class="md:hidden border-t border-slate-200 bg-white px-4 py-4 space-y-3 text-sm">
        <a href="{{ route('public.home') }}" class="block py-1 font-semibold text-slate-800 hover:text-indigo-800">
            Beranda
        </a>

        <div class="space-y-1 pt-2 border-t border-slate-100">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Profil SPI</p>
            @if (!empty($profileMenus) && $profileMenus->count() > 0)
                @foreach ($profileMenus as $pMenu)
                    <a href="{{ route('public.profile.show', $pMenu->slug) }}"
                       class="block py-1 pl-2 text-xs font-semibold text-slate-700 hover:text-indigo-800">
                        {{ $pMenu->title }}
                    </a>
                @endforeach
            @else
                <span class="block py-1 pl-2 text-xs text-slate-400 italic">
                    Belum ada submenu profil
                </span>
            @endif
        </div>

        <div class="space-y-1 pt-2 border-t border-slate-100">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Layanan</p>
            @if (!empty($serviceMenus) && $serviceMenus->count() > 0)
                @foreach ($serviceMenus as $sMenu)
                    <a href="{{ route('public.service.show', $sMenu->slug) }}"
                       class="block py-1 pl-2 text-xs font-semibold text-slate-700 hover:text-indigo-800">
                        {{ $sMenu->title }}
                    </a>
                @endforeach
            @else
                <span class="block py-1 pl-2 text-xs text-slate-400 italic">
                    Belum ada submenu layanan
                </span>
            @endif
        </div>

        <div class="pt-2 border-t border-slate-100">
            <a href="{{ route('surveys.index') }}" class="block py-1 font-semibold text-slate-800 hover:text-indigo-800">
                Survei
            </a>
        </div>

        <div class="pt-2 border-t border-slate-100">
            @auth
                <a href="{{ route(auth()->user()->role . '.dashboard') }}"
                   class="block w-full text-center py-2.5 bg-indigo-900 hover:bg-indigo-950 text-white rounded-lg text-xs font-bold">
                    Dashboard ({{ strtoupper(auth()->user()->role) }})
                </a>
            @else
                <a href="{{ route('login') }}"
                   class="block w-full text-center py-2.5 bg-indigo-900 hover:bg-indigo-950 text-white rounded-lg text-xs font-bold">
                    Portal Masuk
                </a>
            @endauth
        </div>
    </div>
</header>
