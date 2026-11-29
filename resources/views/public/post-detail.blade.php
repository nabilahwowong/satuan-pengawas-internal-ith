<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $post->title }} - SPI ITH</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased font-sans min-h-screen flex flex-col">
    @php
        $rawPhoto = $post->image_path ?? $post->image ?? $post->thumbnail ?? null;
        $photoPath = $rawPhoto ? ltrim(str_replace('\\', '/', $rawPhoto), '/') : null;
        $hasPhoto = $photoPath && \Illuminate\Support\Facades\Storage::disk('public')->exists($photoPath);
        $wordCount = str_word_count(strip_tags((string) $post->content));
        $readMinutes = max(1, (int) ceil($wordCount / 200));
    @endphp

    @include('public.partials.navbar')

    <main class="flex-1 max-w-4xl w-full mx-auto px-4 sm:px-6 py-8 md:py-12">
        <article class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6 sm:p-8 md:p-11 space-y-6">
            <!-- Breadcrumb -->
            <div class="text-xs font-medium text-slate-500 flex items-center gap-1.5">
                <a href="{{ route('public.home') }}" class="hover:text-indigo-800 transition">Beranda</a>
                <span>/</span>
                <a href="{{ route('public.home') }}#berita" class="text-slate-600 hover:text-indigo-800 transition">Warta SPI ITH</a>
            </div>

            <!-- Judul & Metadata -->
            <div class="space-y-3">
                <h1 class="text-2xl sm:text-3xl md:text-[34px] font-extrabold text-slate-900 leading-tight tracking-tight">
                    {{ $post->title }}
                </h1>

                <div class="flex flex-wrap items-center gap-2 text-xs text-slate-500 font-medium">
                    <span>{{ optional($post->created_at)->translatedFormat('d F Y') }}</span>
                    <span>&bull;</span>
                    <span>{{ $readMinutes }} menit baca</span>
                </div>
            </div>

            <!-- Gambar Berita -->
            @if ($hasPhoto)
                <figure class="overflow-hidden rounded-2xl border border-slate-200/70 bg-slate-100">
                    <img src="{{ asset('storage/' . $photoPath) }}"
                         alt="{{ $post->title }}"
                         class="w-full max-h-[460px] object-cover object-center">
                </figure>
            @endif

            <!-- Isi Berita -->
            <div class="text-sm sm:text-base leading-relaxed text-slate-700 whitespace-pre-line">
                {{ $post->content }}
            </div>

            <!-- Tautan Berita Lainnya -->
            <div class="pt-2">
                <a href="{{ route('public.home') }}"
                   class="inline-block text-xs sm:text-sm font-semibold text-indigo-900 underline underline-offset-4 hover:text-indigo-700 transition">
                    Lihat berita lainnya
                </a>
            </div>
        </article>
    </main>

    <footer class="bg-white text-center py-6 px-4 text-xs text-slate-500 border-t border-slate-200 mt-auto">
        &copy; {{ date('Y') }} Satuan Pengawas Internal &mdash; Institut Teknologi Bacharuddin Jusuf Habibie
    </footer>
</body>
</html>
