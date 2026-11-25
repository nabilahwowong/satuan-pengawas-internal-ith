@extends('layouts.app')
@section('title', 'Permintaan Dokumen')
@section('page_heading', 'Daftar Permintaan Dokumen Pemeriksaan')

@section('content')
<div class="space-y-6">
    @if(session('success'))
        <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-semibold">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold">
            {{ session('error') }}
        </div>
    @endif

    @forelse($assignments as $assignment)
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6 space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-3">
                <div>
                    <span class="font-mono text-[11px] font-bold text-indigo-600 bg-indigo-50 px-2.5 py-1 rounded-lg">
                        {{ $assignment->assignment_number }}
                    </span>
                    <h3 class="text-sm font-bold text-slate-800 mt-1.5">{{ $assignment->title }}</h3>
                </div>
                <span class="text-xs text-slate-400">
                    Periode: {{ \Carbon\Carbon::parse($assignment->start_date)->format('Y-m-d') }} s.d {{ \Carbon\Carbon::parse($assignment->end_date)->format('Y-m-d') }}
                </span>
            </div>

            <div class="space-y-4">
                @forelse($assignment->documentRequests as $docReq)
                    @php
                        $submissions = $docReq->submissions ?? collect();
                        $latestSub = $submissions->sortByDesc('created_at')->first();
                        $latestStatus = strtoupper($latestSub->verification_status ?? '');
                    @endphp

                    <div class="p-4 rounded-xl border border-slate-200 bg-white space-y-3">
                        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                            <div class="space-y-1">
                                <h4 class="text-xs font-bold text-slate-800">{{ $docReq->document_name }}</h4>
                                <p class="text-xs text-slate-500">{{ $docReq->description ?? 'Tidak ada catatan tambahan.' }}</p>
                                <div class="flex flex-wrap items-center gap-2 pt-1">
                                    <span class="px-2.5 py-0.5 text-[10px] font-bold rounded-full {{ $docReq->status === 'fulfilled' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                        Status: {{ strtoupper(str_replace('_', ' ', $docReq->status)) }}
                                    </span>

                                    @if($latestSub)
                                        <span class="px-2.5 py-0.5 text-[10px] font-black uppercase rounded-full
                                            {{ $latestStatus === 'ACCEPTED' ? 'bg-emerald-100 text-emerald-800 border border-emerald-200' : ($latestStatus === 'REJECTED' ? 'bg-rose-100 text-rose-800 border border-rose-200' : 'bg-amber-100 text-amber-800 border border-amber-200') }}">
                                            Verifikasi Auditor:
                                            @if($latestStatus === 'ACCEPTED')
                                                ✓ DITERIMA (ACCEPTED)
                                            @elseif($latestStatus === 'REJECTED')
                                                ✕ DITOLAK / REVISI (REJECTED)
                                            @else
                                                ⏳ MENUNGGU VERIFIKASI
                                            @endif
                                        </span>
                                    @endif
                                </div>
                                @if($docReq->deadline)
                                    <p class="text-[10px] text-amber-600 font-semibold">Batas Waktu: {{ $docReq->deadline }}</p>
                                @endif
                            </div>

                            <!-- Form Unggah Berkas -->
                            @if($latestStatus !== 'ACCEPTED')
                                <form action="{{ route('documents.submit', $docReq->id) }}" method="POST" enctype="multipart/form-data" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 shrink-0">
                                    @csrf
                                    <input type="file" name="file" required class="text-xs file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 cursor-pointer">
                                    <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-xl transition shrink-0 cursor-pointer">
                                        {{ $latestStatus === 'REJECTED' ? 'Unggah Revisi' : 'Unggah Berkas' }}
                                    </button>
                                </form>
                            @endif
                        </div>

                        <!-- Riwayat Berkas Terunggah & Status Verifikasi Auditor -->
                        @if($submissions->count() > 0)
                            <div class="bg-slate-50 p-3 rounded-xl border border-slate-100 space-y-2">
                                <span class="text-[10px] font-black uppercase text-slate-400 tracking-wider">Riwayat Berkas Terunggah:</span>
                                @foreach($submissions as $sub)
                                    @php
                                        $subStatus = strtoupper($sub->verification_status ?? 'pending');
                                    @endphp
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs bg-white p-2.5 rounded-lg border border-slate-200">
                                        <div class="space-y-0.5">
                                            <a href="{{ Storage::url($sub->file_path) }}" target="_blank" class="font-bold text-indigo-600 hover:underline">
                                                📄 {{ $sub->file_name }}
                                            </a>
                                            @if(!empty($sub->verification_notes))
                                                <p class="text-[11px] {{ $subStatus === 'REJECTED' ? 'text-rose-600 font-medium' : 'text-slate-600 italic' }}">
                                                    Catatan Auditor: "{{ $sub->verification_notes }}"
                                                </p>
                                            @endif
                                            <p class="text-[10px] text-slate-400">
                                                Diunggah: {{ $sub->created_at->format('d M Y H:i') }}
                                            </p>
                                        </div>

                                        <span class="px-2.5 py-1 text-[9px] font-black uppercase rounded-full self-start sm:self-center
                                            {{ $subStatus === 'ACCEPTED' ? 'bg-emerald-100 text-emerald-700' : ($subStatus === 'REJECTED' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700') }}">
                                            @if($subStatus === 'ACCEPTED')
                                                Diterima
                                            @elseif($subStatus === 'REJECTED')
                                                Ditolak / Revisi
                                            @else
                                                {{ str_replace('_', ' ', $sub->verification_status ?? 'pending') }}
                                            @endif
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @empty
                    <p class="text-xs text-slate-400 text-center py-4">Belum ada permintaan dokumen untuk penugasan ini.</p>
                @endforelse
            </div>
        </div>
    @empty
        <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center text-slate-400 text-xs">
            Tidak ada penugasan untuk unit kerja Anda.
        </div>
    @endforelse
</div>
@endsection
