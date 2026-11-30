@extends('layouts.app')

@section('title', 'Laporan Hasil Pengawasan')
@section('page_heading', 'Laporan Hasil Pengawasan')

@section('content')
    @php
        $assignment = $assignment ?? null;
        $report = $report ?? ($assignment?->report ?? null);
        $hasAssignments = isset($assignments) && $assignments->isNotEmpty();

        $statusLabels = [
            'draft'                  => 'Draf',
            'submitted_for_approval' => 'Menunggu persetujuan',
            'approved'               => 'Disetujui',
            'rejected'               => 'Ditolak',
        ];

        $statusStyles = [
            'draft'                  => 'bg-slate-100 text-slate-800',
            'submitted_for_approval' => 'bg-amber-100 text-amber-900',
            'approved'               => 'bg-emerald-100 text-emerald-900',
            'rejected'               => 'bg-rose-100 text-rose-900',
        ];

        $status = $report->status ?? null;
        $canEditDraft = in_array(auth()->user()->role, ['admin', 'auditor'], true)
            && (!$report || in_array($status, ['draft', 'rejected'], true));
        $canSubmit = $report
            && in_array($status, ['draft', 'rejected'], true)
            && in_array(auth()->user()->role, ['admin', 'auditor'], true);

        $focus = 'focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700';
        $secondaryButton = 'inline-flex min-h-10 items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50';
    @endphp

    <div class="mx-auto max-w-4xl space-y-5 text-xs leading-relaxed text-slate-700">

        <a href="{{ $assignment ? route('assignments.show', $assignment) : route('assignments.index') }}"
           class="inline-flex items-center gap-1.5 rounded text-xs font-semibold text-blue-700 hover:underline {{ $focus }}">
            <span aria-hidden="true">&larr;</span>
            {{ $assignment ? 'Kembali ke detail penugasan' : 'Kembali ke daftar penugasan' }}
        </a>

        {{-- Pemilih penugasan yang tindak lanjutnya sudah selesai --}}
        @if ($hasAssignments)
            <section aria-labelledby="pilih-penugasan"
                     class="rounded-2xl border border-slate-200 bg-white p-4 sm:p-5">
                <h2 id="pilih-penugasan" class="mb-2 text-xs font-bold text-slate-800">
                    <label for="assignment-url">Pilih penugasan audit (tindak lanjut selesai)</label>
                </h2>

                <form class="flex flex-col gap-2.5 sm:flex-row"
                      onsubmit="event.preventDefault(); if (this.elements.assignment_url.value) { window.location.assign(this.elements.assignment_url.value); }">
                    <select id="assignment-url"
                            name="assignment_url"
                            required
                            class="min-h-10 w-full min-w-0 flex-1 rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs text-slate-800 {{ $focus }}">
                        <option value="" disabled @selected(!$assignment)>
                            Pilih nomor dan judul audit
                        </option>

                        @foreach ($assignments as $item)
                            <option value="{{ route('assignments.report', $item) }}"
                                    @selected($assignment && $assignment->id === $item->id)>
                                {{ $item->assignment_number }} — {{ $item->title }}
                            </option>
                        @endforeach
                    </select>

                    <button type="submit" class="{{ $secondaryButton }} {{ $focus }}">
                        Tampilkan
                    </button>
                </form>
            </section>
        @endif

        @if (!$assignment)
            <div class="rounded-2xl border border-slate-200 bg-white p-5 space-y-1">
                <p class="text-xs font-bold text-slate-800">
                    {{ $hasAssignments
                        ? 'Pilih penugasan di atas untuk melihat atau menyusun LHP.'
                        : 'Belum ada penugasan audit yang tindak lanjutnya telah selesai.' }}
                </p>
                <p class="text-[11px] text-slate-500">
                    Penugasan audit akan otomatis masuk ke menu Laporan (LHP) setelah seluruh rekomendasi tindak lanjutnya dinyatakan selesai/terverifikasi.
                </p>
            </div>
        @else
            <section aria-labelledby="judul-audit"
                     class="overflow-hidden rounded-2xl border border-slate-200 bg-white">

                {{-- Identitas audit dan status laporan --}}
                <div class="space-y-3.5 p-5">
                    <div>
                        <p class="text-[11px] text-slate-500">
                            Nomor audit:
                            <span class="font-mono font-bold text-indigo-700">
                                {{ $assignment->assignment_number }}
                            </span>
                        </p>

                        <h2 id="judul-audit"
                            class="mt-1 wrap-break-word text-base font-bold leading-snug text-slate-900">
                            {{ $assignment->title }}
                        </h2>
                    </div>

                    <dl class="flex flex-wrap gap-x-8 gap-y-3 text-xs">
                        <div>
                            <dt class="mb-1 text-[11px] text-slate-500">Status laporan</dt>
                            <dd>
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $statusStyles[$status] ?? 'bg-slate-100 text-slate-700' }}">
                                    {{ $report
                                        ? ($statusLabels[$status] ?? ucfirst(str_replace('_', ' ', $status ?? '')))
                                        : 'Belum dibuat' }}
                                </span>
                            </dd>
                        </div>

                        @if ($report && $report->report_number)
                            <div>
                                <dt class="mb-1 text-[11px] text-slate-500">Nomor LHP</dt>
                                <dd class="py-0.5 text-xs font-bold text-slate-800">
                                    {{ $report->report_number }}
                                </dd>
                            </div>
                        @endif
                    </dl>
                </div>

                {{-- Tindakan untuk laporan yang sudah tersedia --}}
                @if ($report)
                    <div class="flex flex-col gap-2.5 border-t border-slate-200 bg-slate-50 px-5 py-3.5 sm:flex-row">
                        <a href="{{ route('reports.pdf', $assignment) }}"
                           target="_blank"
                           rel="noopener"
                           class="{{ $secondaryButton }} {{ $focus }}">
                            Unduh LHP (PDF)
                            <span class="sr-only">, dibuka di tab baru</span>
                        </a>

                        @if ($canSubmit)
                            <form action="{{ route('reports.submit', $report) }}"
                                  method="POST"
                                  onsubmit="return confirm('Ajukan LHP ini?')">
                                @csrf

                                <button type="submit"
                                        class="inline-flex min-h-10 w-full items-center justify-center rounded-lg bg-blue-700 px-4 py-2 text-xs font-semibold text-white hover:bg-blue-800 sm:w-auto {{ $focus }}">
                                    Ajukan LHP
                                </button>
                            </form>
                        @endif
                    </div>
                @endif
            </section>

            {{-- Form Penyusunan / Pembaruan LHP --}}
            @if ($canEditDraft)
                <section aria-labelledby="form-lhp"
                         class="rounded-2xl border border-slate-200 bg-white p-5 space-y-4">
                    <h3 id="form-lhp" class="text-sm font-bold text-slate-800">
                        {{ $report ? 'Perbarui data LHP' : 'Buat draf LHP baru' }}
                    </h3>

                    <form action="{{ route('reports.store', $assignment) }}"
                          method="POST"
                          class="space-y-3.5">
                        @csrf

                        <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2">
                            <div>
                                <label for="report_number" class="mb-1 block text-xs font-semibold text-slate-700">
                                    Nomor LHP
                                </label>
                                <input id="report_number"
                                       type="text"
                                       name="report_number"
                                       value="{{ old('report_number', $report->report_number ?? '') }}"
                                       required
                                       placeholder="misal: 01/LHP-SPI/ITH/2026"
                                       class="min-h-10 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs text-slate-800 {{ $focus }}">
                            </div>

                            <div>
                                <label for="report_date" class="mb-1 block text-xs font-semibold text-slate-700">
                                    Tanggal terbit laporan
                                </label>
                                <input id="report_date"
                                       type="date"
                                       name="report_date"
                                       value="{{ old('report_date', $report->report_date ?? date('Y-m-d')) }}"
                                       required
                                       class="min-h-10 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs text-slate-800 {{ $focus }}">
                            </div>
                        </div>

                        <div>
                            <label for="executive_summary" class="mb-1 block text-xs font-semibold text-slate-700">
                                Ringkasan eksekutif
                            </label>
                            <textarea id="executive_summary"
                                      name="executive_summary"
                                      rows="4"
                                      required
                                      placeholder="Tuliskan ringkasan eksekutif hasil pemeriksaan..."
                                      class="w-full rounded-lg border border-slate-300 bg-white p-3 text-xs text-slate-800 {{ $focus }}">{{ old('executive_summary', $report->executive_summary ?? '') }}</textarea>
                        </div>

                        <button type="submit"
                                class="inline-flex min-h-10 items-center justify-center rounded-lg bg-slate-900 px-4 py-2 text-xs font-semibold text-white hover:bg-slate-800 {{ $focus }}">
                            Simpan LHP (Siap Cetak PDF)
                        </button>
                    </form>
                </section>
            @endif

            {{-- Ringkasan Eksekutif Tersimpan --}}
            <section aria-labelledby="ringkasan-eksekutif"
                     class="rounded-2xl border border-slate-200 bg-white p-5 space-y-1.5">
                <h3 id="ringkasan-eksekutif" class="text-sm font-bold text-slate-800">
                    Ringkasan eksekutif
                </h3>

                @if ($report && filled($report->executive_summary))
                    <p class="whitespace-pre-line text-xs text-slate-600">{{ $report->executive_summary }}</p>
                @else
                    <p class="text-xs italic text-slate-400">Belum ada ringkasan eksekutif yang disimpan.</p>
                @endif
            </section>

            {{-- Ringkasan Temuan & Rekomendasi --}}
            <section aria-labelledby="ringkasan-temuan"
                     class="rounded-2xl border border-slate-200 bg-white p-5 space-y-3">
                <h3 id="ringkasan-temuan" class="text-sm font-bold text-slate-800">
                    Ringkasan temuan & rekomendasi terkait
                </h3>

                @forelse ($assignment->findings ?? collect() as $finding)
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-3 space-y-1 text-xs">
                        <p class="font-bold text-slate-800">
                            Temuan #{{ $finding->finding_number ?? $loop->iteration }}: {{ $finding->title }}
                        </p>
                        @php
                            $recList = ($finding->recommendations ?? collect())
                                ->map(fn ($r) => $r->description ?? $r->recommendation_text ?? $r->recommendation ?? $r->content ?? null)
                                ->filter()
                                ->implode(' | ');
                        @endphp
                        <p class="text-[11px] text-slate-600">
                            Rekomendasi: {{ $recList !== '' ? $recList : '-' }}
                        </p>
                    </div>
                @empty
                    <p class="text-xs italic text-slate-400">Belum ada temuan yang dicatat pada penugasan ini.</p>
                @endforelse
            </section>
        @endif
    </div>
@endsection
