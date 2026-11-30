@extends('layouts.app')
@section('title', 'Ruang Kerja Pemeriksaan')
@section('page_heading', 'Ruang Kerja Pemeriksaan Unit Kerja')

@section('content')
@php
    // 1. Cek apakah semua permintaan dokumen (Tab 1) sudah ditanggapi/diunggah oleh Auditee
    $docRequests = $assignment->documentRequests ?? collect();
    $pendingDocRequests = $docRequests->filter(function ($docReq) {
        return !($docReq->submissions && $docReq->submissions->count() > 0);
    });
    $allDocsResponded = $docRequests->isEmpty() || $pendingDocRequests->isEmpty();

    // 2. Cek apakah semua temuan (Tab 2) sudah mendapat tanggapan dari Auditee
    $findings = $assignment->findings ?? collect();
    $unrespondedFindings = $findings->filter(function ($finding) {
        return !($finding->responses && $finding->responses->count() > 0);
    });
    $allFindingsResponded = $findings->isEmpty() || $unrespondedFindings->isEmpty();

    // 3. Cek apakah semua rekomendasi (Tab 3) sudah memiliki bukti tindak lanjut dari Auditee
    $allRecommendations = $findings->flatMap(function ($finding) {
        return $finding->recommendations ?? collect();
    });
    $unsubmittedRecommendations = $allRecommendations->filter(function ($rec) {
        $subs = $rec->followUps ?? $rec->followUpSubmissions ?? collect();
        return $subs->isEmpty();
    });
    $allFollowupsResponded = $allRecommendations->isEmpty() || $unsubmittedRecommendations->isEmpty();

    // Status keseluruhan: Tab 1, 2, dan 3 sudah ditanggapi Auditee
    $allTabsRespondedByAuditee = $allDocsResponded && $allFindingsResponded && $allFollowupsResponded;

    $resolveFileUrl = function (?string $path, ?string $name = null): string {
        if (!$path) {
            return '#';
        }
        $cleanPath = ltrim(str_replace('\\', '/', $path), '/');
        $ext = strtolower(pathinfo($name ?: $cleanPath, PATHINFO_EXTENSION));
        if ($ext === 'pdf') {
            return route('files.preview', ['path' => $cleanPath]);
        }
        return Storage::url($cleanPath);
    };
@endphp

<div class="max-w-5xl mx-auto space-y-5"
     x-data="{
         activeTab: 'documents',
         init() {
             const savedTab = window.location.hash ? window.location.hash.replace('#', '') : sessionStorage.getItem('spi_active_tab');
             if (['documents', 'findings', 'followups'].includes(savedTab)) {
                 this.activeTab = savedTab;
             }
             this.$watch('activeTab', (val) => {
                 sessionStorage.setItem('spi_active_tab', val);
                 if (history.replaceState) {
                     history.replaceState(null, '', '#' + val);
                 }
             });
         }
     }">
    <!-- Informasi Utama Surat Tugas -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200/90 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div class="space-y-1">
            <div class="flex flex-wrap items-center gap-2">
                <span class="font-mono text-[11px] font-bold text-indigo-700 bg-indigo-50 px-2.5 py-0.5 rounded-lg">{{ $assignment->assignment_number }}</span>
                <span class="text-xs text-slate-500">Unit: <strong class="text-slate-700">{{ $assignment->workUnit->name ?? '-' }}</strong></span>
            </div>
            <h2 class="text-base sm:text-lg font-bold text-slate-900">{{ $assignment->title }}</h2>
            <p class="text-xs text-slate-500">{{ $assignment->scope ?? 'Pemeriksaan operasional dan kepatuhan unit kerja.' }}</p>
        </div>

        <div class="flex flex-col sm:flex-row md:flex-col items-stretch sm:items-center md:items-end gap-2.5 shrink-0 w-full md:w-auto">
            <div class="bg-slate-50 px-4 py-2.5 rounded-xl border border-slate-200/70 md:text-right">
                <p class="text-[10px] uppercase font-bold text-slate-400">Masa Pemeriksaan</p>
                <p class="text-xs font-semibold text-slate-700 mt-0.5">
                    {{ \Carbon\Carbon::parse($assignment->start_date)->format('d M Y') }} - {{ \Carbon\Carbon::parse($assignment->end_date)->format('d M Y') }}
                </p>
            </div>
        </div>
    </div>

    <!-- Navigasi Tab Interaktif -->
    <div class="flex flex-wrap items-center justify-between border-b border-slate-200 gap-3">
        <div class="flex flex-wrap gap-6">
            <button type="button"
                    @click="activeTab = 'documents'"
                    :class="activeTab === 'documents' ? 'border-indigo-600 text-indigo-600 font-bold' : 'border-transparent text-slate-500 font-medium hover:text-slate-800'"
                    class="pb-3 text-xs border-b-2 transition cursor-pointer flex items-center gap-1.5">
                <span>1. Dokumen Diminta</span>
                @if(in_array(Auth::user()->role, ['admin', 'auditor']) && !$allDocsResponded)
                    <span class="px-1.5 py-0.5 text-[9px] font-bold bg-amber-100 text-amber-800 rounded-full">
                        {{ $pendingDocRequests->count() }}
                    </span>
                @endif
            </button>

            <button type="button"
                    @click="activeTab = 'findings'"
                    :class="activeTab === 'findings' ? 'border-indigo-600 text-indigo-600 font-bold' : 'border-transparent text-slate-500 font-medium hover:text-slate-800'"
                    class="pb-3 text-xs border-b-2 transition cursor-pointer flex items-center gap-1.5">
                <span>2. Temuan & Tanggapan</span>
                @if(in_array(Auth::user()->role, ['admin', 'auditor']) && !$allFindingsResponded)
                    <span class="px-1.5 py-0.5 text-[9px] font-bold bg-amber-100 text-amber-800 rounded-full">
                        {{ $unrespondedFindings->count() }}
                    </span>
                @endif
            </button>

            <button type="button"
                    @click="activeTab = 'followups'"
                    :class="activeTab === 'followups' ? 'border-indigo-600 text-indigo-600 font-bold' : 'border-transparent text-slate-500 font-medium hover:text-slate-800'"
                    class="pb-3 text-xs border-b-2 transition cursor-pointer flex items-center gap-1.5">
                <span>3. Tindak Lanjut</span>
                @if(in_array(Auth::user()->role, ['admin', 'auditor']) && !$allFollowupsResponded)
                    <span class="px-1.5 py-0.5 text-[9px] font-bold bg-amber-100 text-amber-800 rounded-full">
                        {{ $unsubmittedRecommendations->count() }}
                    </span>
                @endif
            </button>
        </div>

        @if(in_array(Auth::user()->role, ['admin', 'auditor']) && $allTabsRespondedByAuditee)
            <span class="pb-2 text-[11px] font-semibold text-emerald-700">
                Semua Ditanggapi Auditee
            </span>
        @endif
    </div>

    <!-- TAB 1: DOKUMEN DIMINTA -->
    <div x-show="activeTab === 'documents'" class="bg-white rounded-2xl border border-slate-200/90 p-5 sm:p-6 space-y-4">
        <div class="border-b border-slate-100 pb-3">
            <h3 class="text-sm font-bold text-slate-800">Daftar Permintaan Dokumen</h3>
            <p class="text-xs text-slate-400 mt-0.5">
                @if(Auth::user()->role === 'auditee')
                    Unggah berkas dokumen sesuai permintaan sebelum batas waktu berakhir.
                @else
                    Berkas yang diunggah unit kerja dan status verifikasi auditor.
                @endif
            </p>
        </div>

        <div class="divide-y divide-slate-100">
            @forelse($assignment->documentRequests as $docReq)
                @php
                    $isFulfilled = strtolower((string) ($docReq->status ?? '')) === 'fulfilled';
                @endphp
                <div x-data="{ expanded: {{ $isFulfilled ? 'false' : 'true' }} }" class="py-3.5 space-y-2.5">
                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-3">
                        <div class="space-y-0.5">
                            <div class="flex flex-wrap items-center gap-2">
                                <h4 class="text-xs font-bold text-slate-800">{{ $docReq->document_name }}</h4>
                                <span class="px-2 py-0.5 text-[9px] font-bold uppercase rounded-full {{ $isFulfilled ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-800' }}">
                                    {{ str_replace('_', ' ', $docReq->status) }}
                                </span>
                                @if($isFulfilled)
                                    <button type="button"
                                            @click="expanded = !expanded"
                                            class="text-[10px] font-semibold text-slate-500 hover:text-slate-800 underline cursor-pointer">
                                        <span x-text="expanded ? 'Perkecil' : 'Detail'"></span>
                                    </button>
                                @endif
                            </div>

                            <div x-show="expanded" x-cloak class="space-y-0.5 pt-0.5">
                                <p class="text-[11px] text-slate-500">{{ $docReq->description ?? 'Tidak ada catatan tambahan.' }}</p>
                                <p class="text-[10px] text-amber-700 font-medium">Batas Waktu: {{ $docReq->deadline }}</p>
                            </div>
                        </div>

                        @if(Auth::user()->role === 'auditee' && !$isFulfilled)
                            <form action="{{ route('documents.submit', $docReq->id) }}"
                                  method="POST"
                                  enctype="multipart/form-data"
                                  @submit="sessionStorage.setItem('spi_active_tab', 'documents')"
                                  class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 w-full md:w-auto">
                                @csrf
                                <input type="file" name="file" required class="text-xs file:mr-2.5 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200 cursor-pointer">
                                <button type="submit" class="px-3.5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-xl transition shrink-0 cursor-pointer">
                                    Unggah Berkas
                                </button>
                            </form>
                        @endif
                    </div>

                    <div x-show="expanded" x-cloak>
                        @if($docReq->submissions && $docReq->submissions->count() > 0)
                            <div class="bg-slate-50/80 p-3 rounded-xl border border-slate-200/70 space-y-2 mt-1">
                                @foreach($docReq->submissions as $sub)
                                    @php
                                        $verStatus = strtolower((string) ($sub->verification_status ?? 'pending'));
                                        $docFileUrl = $resolveFileUrl($sub->file_path, $sub->file_name);
                                    @endphp
                                    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2.5 text-xs bg-white p-2.5 rounded-lg border border-slate-200/70">
                                        <div class="min-w-0">
                                            <a href="{{ $docFileUrl }}" target="_blank" rel="noopener noreferrer" class="font-semibold text-indigo-600 hover:underline break-all">
                                                {{ $sub->file_name }}
                                            </a>
                                            <p class="text-[10px] text-slate-400 mt-0.5">
                                                {{ $sub->submitter->name ?? 'Unit Kerja' }} • {{ $sub->created_at->format('d M Y H:i') }}
                                            </p>
                                        </div>

                                        <div class="flex items-center gap-2 shrink-0">
                                            <span class="px-2 py-0.5 text-[9px] font-bold uppercase rounded-full
                                                {{ $verStatus === 'accepted' ? 'bg-emerald-100 text-emerald-700' : ($verStatus === 'rejected' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-800') }}">
                                                {{ strtoupper(str_replace('_', ' ', $sub->verification_status ?? 'pending')) }}
                                            </span>

                                            @if(in_array(Auth::user()->role, ['admin', 'auditor']) && !in_array($verStatus, ['accepted', 'rejected']))
                                                <form action="{{ route('submissions.verify', $sub->id) }}"
                                                      method="POST"
                                                      @submit="sessionStorage.setItem('spi_active_tab', 'documents')"
                                                      class="inline">
                                                    @csrf
                                                    <input type="hidden" name="verification_status" value="accepted">
                                                    <button type="submit" class="px-2.5 py-1 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold rounded-lg transition cursor-pointer text-[10px]">
                                                        Terima
                                                    </button>
                                                </form>
                                                <form action="{{ route('submissions.verify', $sub->id) }}"
                                                      method="POST"
                                                      @submit="sessionStorage.setItem('spi_active_tab', 'documents')"
                                                      class="inline">
                                                    @csrf
                                                    <input type="hidden" name="verification_status" value="rejected">
                                                    <button type="submit" class="px-2.5 py-1 bg-rose-600 hover:bg-rose-700 text-white font-semibold rounded-lg transition cursor-pointer text-[10px]">
                                                        Revisi
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @elseif(Auth::user()->role !== 'auditee')
                            <p class="text-[11px] text-amber-700 italic">Menunggu unggahan berkas dari unit kerja.</p>
                        @endif
                    </div>
                </div>
            @empty
                <p class="text-xs text-slate-400 text-center py-6">Belum ada daftar dokumen yang diminta.</p>
            @endforelse
        </div>
    </div>

    <!-- TAB 2: TEMUAN & TANGGAPAN -->
    <div x-show="activeTab === 'findings'" class="bg-white rounded-2xl border border-slate-200/90 p-5 sm:p-6 space-y-4" x-cloak x-data="{ openFindingModal: false }">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 border-b border-slate-100 pb-3">
            <div>
                <h3 class="text-sm font-bold text-slate-800">Catatan Temuan Pemeriksaan</h3>
                <p class="text-xs text-slate-400 mt-0.5">Unsur temuan dan tanggapan unit kerja.</p>
            </div>

            @if(in_array(Auth::user()->role, ['admin', 'auditor']))
                <button type="button" @click="openFindingModal = true" class="px-3.5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-xl transition cursor-pointer shrink-0">
                    + Tambah Temuan
                </button>
            @endif
        </div>

        <div class="space-y-3">
            @forelse($assignment->findings as $finding)
                <div class="p-4 rounded-xl border border-slate-200/80 bg-slate-50/50 space-y-3 text-xs">
                    <div class="flex items-center justify-between gap-2 border-b border-slate-200/60 pb-2">
                        <h4 class="text-sm font-bold text-slate-900">{{ $finding->title ?? 'Temuan Pemeriksaan' }}</h4>
                        <span class="text-[11px] text-slate-400 shrink-0">{{ $finding->created_at->format('d M Y') }}</span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-2.5">
                        <div class="p-3 bg-white rounded-lg border border-slate-200/70">
                            <span class="text-[10px] font-bold uppercase text-indigo-700 block mb-0.5">Kondisi</span>
                            <p class="text-slate-700">{{ $finding->condition ?? $finding->description }}</p>
                        </div>
                        <div class="p-3 bg-white rounded-lg border border-slate-200/70">
                            <span class="text-[10px] font-bold uppercase text-indigo-700 block mb-0.5">Kriteria</span>
                            <p class="text-slate-700">{{ $finding->criteria ?? '-' }}</p>
                        </div>
                        <div class="p-3 bg-white rounded-lg border border-slate-200/70">
                            <span class="text-[10px] font-bold uppercase text-amber-700 block mb-0.5">Sebab</span>
                            <p class="text-slate-700">{{ $finding->cause ?? '-' }}</p>
                        </div>
                        <div class="p-3 bg-white rounded-lg border border-slate-200/70">
                            <span class="text-[10px] font-bold uppercase text-rose-700 block mb-0.5">Dampak</span>
                            <p class="text-slate-700">{{ $finding->impact ?? $finding->effect ?? '-' }}</p>
                        </div>
                    </div>

                    <div class="p-3 bg-white rounded-lg border border-slate-200/70">
                        <span class="text-[10px] font-bold uppercase text-emerald-700 block mb-0.5">Rekomendasi</span>
                        <div class="text-slate-800 space-y-0.5">
                            @if(isset($finding->recommendations) && $finding->recommendations->count() > 0)
                                @foreach($finding->recommendations as $rec)
                                    <p>- {{ $rec->recommendation_text ?? $rec->recommendation ?? $rec->content }}</p>
                                @endforeach
                            @else
                                <p>{{ $finding->recommendation ?? '-' }}</p>
                            @endif
                        </div>
                    </div>

                    <div class="pt-2 border-t border-slate-200/70 space-y-2">
                        <span class="font-semibold text-slate-800 block">Tanggapan Unit Kerja</span>
                        @if(isset($finding->responses) && $finding->responses->count() > 0)
                            @foreach($finding->responses as $resp)
                                <div class="p-3 bg-white rounded-lg border border-slate-200/70">
                                    <div class="flex items-center justify-between text-[10px] text-slate-400">
                                        <span class="font-semibold text-slate-700">{{ $resp->user->name ?? 'Unit Kerja' }}</span>
                                        <span>{{ $resp->created_at->format('d M Y, H:i') }}</span>
                                    </div>
                                    <p class="text-slate-700 italic mt-1">"{{ $resp->response }}"</p>
                                </div>
                            @endforeach
                        @else
                            <p class="text-slate-400 italic">Belum ada tanggapan dari unit kerja.</p>
                        @endif

                        @if(Auth::user()->role === 'auditee')
                            @php
                                $myResponse = isset($finding->responses) ? $finding->responses->where('user_id', Auth::id())->first() : null;
                            @endphp
                            @if(!$myResponse)
                                <form action="{{ route('findings.response', $finding->id) }}"
                                      method="POST"
                                      @submit="sessionStorage.setItem('spi_active_tab', 'findings')"
                                      class="pt-2 space-y-2">
                                    @csrf
                                    <textarea name="response" rows="2" placeholder="Tuliskan tanggapan unit kerja..." class="w-full p-2.5 rounded-lg border border-slate-200 bg-white focus:outline-indigo-600" required></textarea>
                                    <button type="submit" class="px-3.5 py-1.5 bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold rounded-lg transition cursor-pointer">
                                        Kirim Tanggapan
                                    </button>
                                </form>
                            @endif
                        @endif
                    </div>
                </div>
            @empty
                <p class="text-xs text-slate-400 text-center py-8">Belum ada catatan temuan.</p>
            @endforelse
        </div>

        @if(in_array(Auth::user()->role, ['admin', 'auditor']))
            <div x-show="openFindingModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4 overflow-y-auto">
                <div @click.away="openFindingModal = false" class="bg-white rounded-2xl max-w-xl w-full p-6 space-y-4 shadow-xl border border-slate-200 my-8">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <h3 class="text-sm font-bold text-slate-900">Tambah Temuan Audit</h3>
                        <button type="button" @click="openFindingModal = false" class="text-slate-400 hover:text-slate-600 font-bold text-xs cursor-pointer">✕</button>
                    </div>

                    <form action="{{ route('findings.store', $assignment->id) }}"
                          method="POST"
                          @submit="sessionStorage.setItem('spi_active_tab', 'findings')"
                          class="space-y-3 text-xs">
                        @csrf
                        <div>
                            <label class="font-semibold text-slate-700 block mb-1">Judul Temuan</label>
                            <input type="text" name="title" value="{{ old('title') }}" required class="w-full p-2.5 rounded-lg border border-slate-200">
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="font-semibold text-slate-700 block mb-1">Kondisi</label>
                                <textarea name="condition" rows="2" required class="w-full p-2.5 rounded-lg border border-slate-200">{{ old('condition') }}</textarea>
                            </div>
                            <div>
                                <label class="font-semibold text-slate-700 block mb-1">Kriteria</label>
                                <textarea name="criteria" rows="2" required class="w-full p-2.5 rounded-lg border border-slate-200">{{ old('criteria') }}</textarea>
                            </div>
                            <div>
                                <label class="font-semibold text-slate-700 block mb-1">Sebab</label>
                                <textarea name="cause" rows="2" required class="w-full p-2.5 rounded-lg border border-slate-200">{{ old('cause') }}</textarea>
                            </div>
                            <div>
                                <label class="font-semibold text-slate-700 block mb-1">Dampak</label>
                                <textarea name="effect" rows="2" required class="w-full p-2.5 rounded-lg border border-slate-200">{{ old('effect') }}</textarea>
                            </div>
                        </div>
                        <div>
                            <label class="font-semibold text-slate-700 block mb-1">Rekomendasi</label>
                            <textarea name="recommendations[]" rows="2" required class="w-full p-2.5 rounded-lg border border-slate-200">{{ old('recommendations.0') }}</textarea>
                        </div>
                        <div class="flex justify-end gap-2 pt-2">
                            <button type="button" @click="openFindingModal = false" class="px-3.5 py-2 bg-slate-100 text-slate-700 font-semibold rounded-lg cursor-pointer">Batal</button>
                            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white font-semibold rounded-lg cursor-pointer">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    </div>

    <!-- TAB 3: TINDAK LANJUT -->
    <div x-show="activeTab === 'followups'" class="bg-white rounded-2xl border border-slate-200/90 p-5 sm:p-6 space-y-4" x-cloak>
        <div class="border-b border-slate-100 pb-3">
            <h3 class="text-sm font-bold text-slate-800">Rencana Aksi & Bukti Tindak Lanjut</h3>
            <p class="text-xs text-slate-400 mt-0.5">Bukti perbaikan dari unit kerja dan verifikasi auditor.</p>
        </div>

        <div class="space-y-3">
            @foreach($assignment->findings as $finding)
                @foreach($finding->recommendations as $rec)
                    @php
                        $submissions = $rec->followUps ?? $rec->followUpSubmissions ?? collect();
                        $latestSub = $submissions->first();
                        $canSubmit = $rec->status !== 'closed' && (!$latestSub || $latestSub->status === 'revision_required');
                    @endphp
                    <div class="p-4 rounded-xl border border-slate-200/80 bg-slate-50/50 space-y-3 text-xs">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[10px] font-bold uppercase px-2 py-0.5 bg-indigo-50 text-indigo-700 rounded">Rekomendasi</span>
                            <span class="text-[10px] font-bold uppercase px-2 py-0.5 rounded-full {{ $rec->status === 'closed' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-800' }}">
                                {{ str_replace('_', ' ', $rec->status) }}
                            </span>
                        </div>
                        <p class="text-xs sm:text-sm font-semibold text-slate-800">{{ $rec->recommendation_text ?? $rec->recommendation ?? $rec->content }}</p>

                        @if($submissions->count() > 0)
                            <div class="space-y-2 pt-1">
                                @foreach($submissions as $sub)
                                    @php
                                        $evidencePath = $sub->evidence_file_path ?? $sub->evidence_path;
                                        $evidenceUrl = $resolveFileUrl($evidencePath, $sub->evidence_file_name ?? null);
                                        $subStatus = strtolower((string) ($sub->status ?? 'submitted'));
                                    @endphp
                                    <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-3 bg-white p-3 rounded-lg border border-slate-200/70">
                                        <div class="space-y-0.5">
                                            @if($evidencePath)
                                                <a href="{{ $evidenceUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 font-semibold text-indigo-600 hover:underline">
                                                    <span>📎</span>
                                                    <span>Lihat Berkas Bukti</span>
                                                </a>
                                            @endif
                                            <p class="text-slate-700">{{ $sub->action_taken ?? $sub->notes ?? '-' }}</p>
                                            @if($sub->verification_notes)
                                                <p class="text-[11px] text-slate-500 italic">Catatan: "{{ $sub->verification_notes }}"</p>
                                            @endif
                                            <p class="text-[10px] text-slate-400">
                                                Oleh: {{ $sub->submittedBy->name ?? 'Unit Kerja' }} • {{ $sub->created_at->format('d M Y H:i') }}
                                            </p>
                                        </div>

                                        <div class="flex flex-wrap items-center gap-2 shrink-0">
                                            <span class="px-2 py-0.5 text-[9px] font-bold uppercase rounded-full
                                                {{ $subStatus === 'verified' ? 'bg-emerald-100 text-emerald-700' : ($subStatus === 'revision_required' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-800') }}">
                                                {{ str_replace('_', ' ', $sub->status) }}
                                            </span>

                                            @if(in_array(Auth::user()->role, ['admin', 'auditor']) && $subStatus !== 'verified')
                                                <form action="{{ route('followups.verify', $sub->id) }}"
                                                      method="POST"
                                                      @submit="sessionStorage.setItem('spi_active_tab', 'followups')"
                                                      class="flex flex-wrap items-center gap-1.5">
                                                    @csrf
                                                    <input type="text" name="verification_notes" value="{{ $sub->verification_notes }}" placeholder="Catatan..." class="text-[11px] px-2.5 py-1 rounded-lg border border-slate-200 bg-white focus:outline-indigo-600">
                                                    <button type="submit" name="status" value="verified" class="px-2.5 py-1 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold rounded-lg transition cursor-pointer text-[10px]">
                                                        Terima
                                                    </button>
                                                    <button type="submit" name="status" value="revision_required" class="px-2.5 py-1 bg-rose-600 hover:bg-rose-700 text-white font-semibold rounded-lg transition cursor-pointer text-[10px]">
                                                        Revisi
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @elseif(Auth::user()->role !== 'auditee')
                            <p class="text-[11px] text-slate-400 italic">Menunggu unggahan bukti perbaikan dari unit kerja.</p>
                        @endif

                        @if(Auth::user()->role === 'auditee' && $canSubmit)
                            <form action="{{ route('followups.store', $rec->id) }}"
                                  method="POST"
                                  enctype="multipart/form-data"
                                  @submit="sessionStorage.setItem('spi_active_tab', 'followups')"
                                  class="pt-2 border-t border-slate-200/70 flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                                @csrf
                                <input type="file" name="evidence_file" required class="text-xs file:mr-2.5 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200 cursor-pointer">
                                <input type="text" name="action_taken" placeholder="Uraian rencana/tindakan perbaikan..." required class="text-xs p-2 rounded-lg border border-slate-200 bg-white flex-1 focus:outline-indigo-600">
                                <button type="submit" class="px-3.5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-lg transition shrink-0 cursor-pointer">
                                    Kirim Bukti
                                </button>
                            </form>
                        @elseif(Auth::user()->role === 'auditee' && $latestSub)
                            <p class="text-[11px] text-slate-400 italic">Bukti tindak lanjut sudah dikirim.</p>
                        @endif
                    </div>
                @endforeach
            @endforeach
        </div>
    </div>
</div>
@endsection
