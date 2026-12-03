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
    @include('public.partials.navbar')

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
