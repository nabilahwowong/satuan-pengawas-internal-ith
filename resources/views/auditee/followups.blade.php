@extends('layouts.app')
@section('title', 'Tindak Lanjut Perbaikan')
@section('page_heading', 'Pemantauan Rekomendasi & Unggah Bukti Perbaikan')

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
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6 space-y-4">
            <h3 class="text-sm font-bold text-slate-800 border-b border-slate-100 pb-3">{{ $assignment->title }}</h3>

            <div class="space-y-4">
                @foreach($assignment->findings as $finding)
                    @foreach($finding->recommendations as $rec)
                        @php
                            $submissions = $rec->followUps ?? $rec->followUpSubmissions ?? collect();
                            $latestSub = $submissions->first();
                            $canSubmit = $rec->status !== 'closed' && (!$latestSub || $latestSub->status === 'revision_required');
                        @endphp

                        <div class="p-4 rounded-xl border border-slate-200 bg-white space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="text-[10px] font-bold uppercase px-2 py-0.5 bg-indigo-100 text-indigo-700 rounded">Rekomendasi</span>
                                <span class="text-[10px] font-bold uppercase px-2 py-0.5 rounded {{ $rec->status === 'closed' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                    Status: {{ str_replace('_', ' ', $rec->status) }}
                                </span>
                            </div>
                            <p class="text-xs font-semibold text-slate-800">{{ $rec->recommendation_text ?? $rec->recommendation ?? $rec->content }}</p>

                            @if($submissions->count() > 0)
                                <div class="bg-slate-50 p-3 rounded-xl border border-slate-100 space-y-2">
                                    <span class="text-[10px] font-black uppercase text-slate-400 tracking-wider">Riwayat Bukti Tindak Lanjut:</span>
                                    @foreach($submissions as $sub)
                                        @php
                                            $evidencePath = $sub->evidence_file_path ?? $sub->evidence_path;
                                        @endphp
                                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs bg-white p-2.5 rounded-lg border border-slate-200">
                                            <div class="space-y-0.5">
                                                @if($evidencePath)
                                                    <a href="{{ Storage::url($evidencePath) }}" target="_blank" class="font-bold text-indigo-600 hover:underline">
                                                        📎 Lihat Bukti Perbaikan
                                                    </a>
                                                @endif
                                                <p class="text-slate-700">{{ $sub->action_taken ?? $sub->notes ?? '-' }}</p>
                                                @if($sub->verification_notes)
                                                    <p class="text-[11px] text-rose-600 italic">Catatan Auditor: "{{ $sub->verification_notes }}"</p>
                                                @endif
                                                <p class="text-[10px] text-slate-400">{{ $sub->created_at->format('d M Y H:i') }}</p>
                                            </div>
                                            <span class="px-2.5 py-1 text-[9px] font-black uppercase rounded-full self-start sm:self-center
                                                {{ $sub->status === 'verified' ? 'bg-emerald-100 text-emerald-700' : ($sub->status === 'revision_required' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700') }}">
                                                {{ str_replace('_', ' ', $sub->status) }}
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            <!-- Form Unggah Bukti (Hanya tampil jika belum pernah kirim atau diminta revisi) -->
                            @if($canSubmit)
                                <form action="{{ route('followups.store', $rec->id) }}" method="POST" enctype="multipart/form-data" class="pt-3 border-t border-slate-100 flex flex-col sm:flex-row items-center gap-3">
                                    @csrf
                                    <input type="file" name="evidence_file" required class="text-xs w-full sm:w-auto file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-emerald-50 file:text-emerald-700 cursor-pointer">
                                    <input type="text" name="action_taken" placeholder="Uraian rencana/tindakan perbaikan..." required class="text-xs p-2 rounded-lg border border-slate-200 w-full focus:outline-indigo-600">
                                    <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-lg transition shrink-0 cursor-pointer w-full sm:w-auto">
                                        Kirim Bukti
                                    </button>
                                </form>
                            @elseif($latestSub)
                                <div class="pt-2 border-t border-slate-100 text-[11px] text-slate-500 italic">
                                    Bukti tindak lanjut sudah dikirim dan sedang dalam proses verifikasi / penyelesaian.
                                </div>
                            @endif
                        </div>
                    @endforeach
                @endforeach
            </div>
        </div>
    @empty
        <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center text-slate-400 text-xs">
            Tidak ada penugasan aktif untuk unit kerja Anda.
        </div>
    @endforelse
</div>
@endsection
