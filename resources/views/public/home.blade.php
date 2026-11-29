<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Satuan Pengawas Internal - Institut Teknologi Bacharuddin Jusuf Habibie</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased font-sans">

    <!-- Navbar Publik -->
    @include('public.partials.navbar')

    <!-- Hero Banner -->
    <section class="bg-linear-to-br from-indigo-900 via-slate-900 to-slate-950 text-white py-20 px-6">
        <div class="max-w-4xl mx-auto text-center space-y-4">
            <span class="px-3 py-1 bg-indigo-500/20 text-indigo-300 text-xs font-bold rounded-full border border-indigo-400/30 uppercase tracking-widest">
                Good University Governance
            </span>
            <h1 class="text-3xl md:text-5xl font-extrabold leading-tight tracking-tight">
                Integritas, Akuntabilitas, dan Mutu Pengawasan Kampus
            </h1>
            <p class="text-slate-300 text-sm md:text-base max-w-2xl mx-auto">
                Mendukung perwujudan tata kelola perguruan tinggi yang transparan dan akuntabel di Institut Teknologi Bacharuddin Jusuf Habibie.
            </p>
        </div>
    </section>

    <!-- Konten Berita & Agenda -->
    <main class="max-w-6xl mx-auto px-6 py-16 grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Kolom Berita & Pengumuman -->
        <div class="lg:col-span-2 space-y-6">
            <h2 class="text-lg font-bold text-slate-800">Warta & Pengumuman Pengawasan</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @forelse ($posts as $post)
                    @php
                        $rawPhoto = $post->image_path ?? $post->image ?? $post->thumbnail ?? null;
                        $photoPath = $rawPhoto ? ltrim(str_replace('\\', '/', $rawPhoto), '/') : null;
                        $hasPhoto = $photoPath && \Illuminate\Support\Facades\Storage::disk('public')->exists($photoPath);
                    @endphp
                    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex flex-col justify-between overflow-hidden">
                        <div>
                            @if ($hasPhoto)
                                <a href="{{ route('public.post', $post) }}" class="block mb-3.5 overflow-hidden rounded-xl border border-slate-200/80 bg-slate-100">
                                    <img src="{{ asset('storage/' . $photoPath) }}"
                                         alt="{{ $post->title }}"
                                         class="w-full h-40 object-cover object-center hover:scale-105 transition duration-300">
                                </a>
                            @endif
                            <span class="text-[11px] text-slate-400 font-semibold">{{ $post->created_at->format('d M Y') }}</span>
                            <h3 class="font-bold text-slate-800 text-sm mt-1 leading-snug">{{ $post->title }}</h3>
                            <p class="text-xs text-slate-500 mt-2 line-clamp-3 leading-relaxed">{{ Str::limit(strip_tags($post->content), 120) }}</p>
                        </div>
                        <a href="{{ route('public.post', $post) }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800 mt-4 inline-block">
                            Baca Selengkapnya &rarr;
                        </a>
                    </div>
                @empty
                    <div class="col-span-2 p-8 text-center bg-white rounded-2xl border border-slate-200 text-slate-400 text-xs">
                        Belum ada publikasi berita atau pengumuman.
                    </div>
                @endforelse
            </div>
</div>
    </main>

    <!-- Footer Publik -->
    <footer class="bg-slate-900 text-slate-400 text-xs py-8 border-t border-slate-800 text-center">
        <p>&copy; {{ date('Y') }} Satuan Pengawas Intern (SPI) - Institut Teknologi Bacharuddin Jusuf Habibie.</p>
    </footer>

</body>
</html>
