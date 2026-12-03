@extends('layouts.app')

@section('title', 'Rekap Hasil Survei Publik')
@section('page_heading', 'Rekap Hasil Survei Publik')

@section('content')
<div class="space-y-6">
    <!-- Filter Survei & Kategori Responden -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
        <form method="GET" action="{{ route('surveys.results') }}" class="flex flex-col lg:flex-row lg:items-end justify-between gap-4 text-xs">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 flex-1">
                <div>
                    <label for="survey_id" class="block font-semibold text-slate-700 mb-1">Filter Survei</label>
                    <select id="survey_id" name="survey_id"
                            class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600">
                        <option value="">Semua Survei</option>
                        @foreach ($surveys as $s)
                            <option value="{{ $s->id }}" {{ (string) $selectedSurveyId === (string) $s->id ? 'selected' : '' }}>
                                {{ $s->title }}
                            </option>
                        @endforeach
                    </select>
                </div>

                @if ($categoryCol)
                    <div>
                        <label for="category" class="block font-semibold text-slate-700 mb-1">Kategori Responden</label>
                        <select id="category" name="category"
                                class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600">
                            <option value="">Semua Kategori</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat }}" {{ (string) $selectedCategory === (string) $cat ? 'selected' : '' }}>
                                    {{ $cat }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif
            </div>

            <div class="flex flex-wrap items-center gap-2 shrink-0">
                <button type="submit"
                        class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold transition cursor-pointer">
                    Terapkan Filter
                </button>

                @if ($selectedSurveyId || $selectedCategory)
                    <a href="{{ route('surveys.results') }}"
                       class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold transition">
                        Reset
                    </a>
                @endif

                <a href="{{ route('surveys.export', array_filter(['survey_id' => $selectedSurveyId, 'category' => $selectedCategory])) }}"
                   class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold shadow-2xs transition">
                    <span>📥</span>
                    <span>Export Excel</span>
                </a>
            </div>
        </form>
    </div>

    <!-- Kartu Ringkasan KPI -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Responden</p>
            <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $totalResponses }}</p>
            <p class="text-[11px] text-slate-500 mt-0.5">Entri masuk pada filter aktif</p>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Rata-Rata Skor (1–5)</p>
            <p class="text-2xl font-extrabold text-indigo-700 mt-1">
                {{ $averageRating !== null ? number_format($averageRating, 2) . ' / 5.00' : '-' }}
            </p>
            <p class="text-[11px] text-slate-500 mt-0.5">Dari seluruh jawaban rating</p>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Aspirasi / Saran Teks</p>
            <p class="text-2xl font-extrabold text-emerald-700 mt-1">{{ $totalAspirations }}</p>
            <p class="text-[11px] text-slate-500 mt-0.5">Catatan uraian dari responden</p>
        </div>
    </div>

    <!-- Daftar Responden & Rincian Jawaban -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h2 class="text-sm font-bold text-slate-800">Rincian Respon Masuk</h2>
                <p class="text-[11px] text-slate-500 mt-0.5">Menampilkan identitas responden beserta jawaban per pertanyaan.</p>
            </div>
            <a href="{{ route('surveys.index') }}" target="_blank"
               class="text-xs font-semibold text-blue-600 hover:underline">
                Buka Form Survei Publik &rarr;
            </a>
        </div>

        <div class="divide-y divide-slate-100">
            @forelse ($responses as $resp)
                @php
                    $respAnswers = $answersByResponse[$resp->id] ?? collect();
                    $respCategory = $categoryCol ? ($resp->{$categoryCol} ?? '-') : '-';
                @endphp
                <div class="p-5 space-y-3 text-xs">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div class="space-y-0.5">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-bold text-slate-900 text-sm">{{ $resp->respondent_name ?: 'Anonim' }}</span>
                                <span class="px-2.5 py-0.5 rounded-full bg-indigo-50 text-indigo-700 text-[10px] font-bold">
                                    {{ $respCategory }}
                                </span>
                            </div>
                            <p class="text-[11px] text-slate-500">
                                {{ $resp->survey_title ?? 'Survei Publik' }}
                            </p>
                        </div>
                        <span class="text-[11px] text-slate-400 shrink-0">
                            {{ !empty($resp->created_at) ? \Carbon\Carbon::parse($resp->created_at)->format('d M Y H:i') : '-' }}
                        </span>
                    </div>

                    @if ($respAnswers->isNotEmpty())
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-2.5 pt-1">
                            @foreach ($respAnswers as $ans)
                                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/70 space-y-1">
                                    <p class="text-[11px] font-semibold text-slate-700">{{ $ans->question_text }}</p>
                                    <p class="text-xs font-bold text-slate-900">{{ $ans->answer_value }}</p>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-[11px] italic text-slate-400">Tidak ada rincian jawaban tercatat.</p>
                    @endif
                </div>
            @empty
                <div class="p-8 text-center text-xs text-slate-400">
                    Belum ada hasil survei yang masuk sesuai filter yang dipilih.
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
