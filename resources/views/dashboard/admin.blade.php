@extends('layouts.app')

@section('page_heading')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 w-full">
        <div>
            <h1 class="text-lg font-black text-slate-900">Selamat datang, {{ Auth::user()->name }} 👋</h1>
            <p class="text-xs text-slate-500 font-normal mt-0.5">Pusat Kendali Administrator — Kelola master data, pengguna, dan sistem SPI.</p>
        </div>
    </div>
@endsection

@section('content')
<div class="space-y-8">
    <!-- Kartu Statistik Interaktif Admin -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <a href="{{ route('admin.units.index') }}"
           class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-2xs hover:border-blue-500 hover:shadow-md transition-all duration-200 block group">
            <div>
                <p class="text-[10px] font-black uppercase tracking-widest text-slate-400">Total Unit Kerja</p>
                <h3 class="text-3xl font-black text-slate-800 mt-2 group-hover:text-blue-600 transition">{{ $stats['units_count'] ?? 0 }}</h3>
            </div>
            <div class="mt-4 pt-4 border-t border-slate-100 flex items-center justify-between text-[11px] font-bold text-blue-600">
                <span>Kelola unit kerja</span>
                <span class="group-hover:translate-x-1 transition">&rarr;</span>
            </div>
        </a>

        <a href="{{ route('admin.users.index') }}"
           class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-2xs hover:border-indigo-500 hover:shadow-md transition-all duration-200 block group">
            <div>
                <p class="text-[10px] font-black uppercase tracking-widest text-slate-400">Total Pengguna</p>
                <h3 class="text-3xl font-black text-slate-800 mt-2 group-hover:text-indigo-600 transition">{{ $stats['users_count'] ?? 0 }}</h3>
            </div>
            <div class="mt-4 pt-4 border-t border-slate-100 flex items-center justify-between text-[11px] font-bold text-indigo-600">
                <span>Kelola akun</span>
                <span class="group-hover:translate-x-1 transition">&rarr;</span>
            </div>
        </a>

        <a href="{{ route('assignments.index') }}"
           class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-2xs hover:border-amber-500 hover:shadow-md transition-all duration-200 block group">
            <div>
                <p class="text-[10px] font-black uppercase tracking-widest text-slate-400">Penugasan Aktif</p>
                <h3 class="text-3xl font-black text-slate-800 mt-2 group-hover:text-amber-600 transition">{{ $stats['active_assignments'] ?? 0 }}</h3>
            </div>
            <div class="mt-4 pt-4 border-t border-slate-100 flex items-center justify-between text-[11px] font-bold text-amber-600">
                <span>Pantau penugasan</span>
                <span class="group-hover:translate-x-1 transition">&rarr;</span>
            </div>
        </a>

        <a href="{{ route('surveys.results') }}"
           class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-2xs hover:border-emerald-500 hover:shadow-md transition-all duration-200 block group">
            <div>
                <p class="text-[10px] font-black uppercase tracking-widest text-slate-400">Respon Survei</p>
                <h3 class="text-3xl font-black text-slate-800 mt-2 group-hover:text-emerald-600 transition">{{ $stats['total_surveys'] ?? 0 }}</h3>
            </div>
            <div class="mt-4 pt-4 border-t border-slate-100 flex items-center justify-between text-[11px] font-bold text-emerald-600">
                <span>Lihat hasil survei</span>
                <span class="group-hover:translate-x-1 transition">&rarr;</span>
            </div>
        </a>
    </div>

    <!-- Penugasan Audit Terbaru & Aktivitas Sistem -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-7 bg-white rounded-3xl border border-slate-200/80 shadow-2xs overflow-hidden">
            <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-bold text-slate-800">Penugasan Audit Terbaru</h3>
                    <p class="text-xs text-slate-400 mt-0.5">Ringkasan surat tugas pengawasan yang tercatat pada sistem.</p>
                </div>
                <a href="{{ route('assignments.index') }}" class="text-xs font-bold text-blue-600 hover:text-blue-800 transition">Semua &rarr;</a>
            </div>

            <div class="divide-y divide-slate-100 text-xs">
                @forelse ($stats['recent_audits'] ?? collect() as $audit)
                    <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:bg-slate-50/60 transition">
                        <div class="space-y-1">
                            <div class="flex items-center gap-2">
                                <span class="font-mono font-bold text-blue-600 bg-blue-50 px-2.5 py-0.5 rounded-lg">{{ $audit->assignment_number }}</span>
                                <span class="px-2.5 py-0.5 text-[10px] font-bold rounded-full uppercase bg-slate-100 text-slate-700">
                                    {{ str_replace('_', ' ', $audit->status) }}
                                </span>
                            </div>
                            <p class="font-bold text-slate-800 text-sm">{{ $audit->title }}</p>
                            <p class="text-slate-400">Unit: <strong class="text-slate-600">{{ $audit->workUnit->name ?? '-' }}</strong></p>
                        </div>
                        <a href="{{ route('assignments.show', $audit) }}" class="px-3.5 py-2 bg-slate-100 hover:bg-blue-600 text-slate-700 hover:text-white font-bold rounded-xl transition shrink-0">
                            Detail &rarr;
                        </a>
                    </div>
                @empty
                    <div class="p-8 text-center text-slate-400">Belum ada penugasan audit tercatat.</div>
                @endforelse
            </div>
        </div>

        <div class="lg:col-span-5 bg-white rounded-3xl border border-slate-200/80 shadow-2xs overflow-hidden">
            <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-bold text-slate-800">Jejak Aktivitas Terbaru</h3>
                    <p class="text-xs text-slate-400 mt-0.5">Log perubahan data terkini pada sistem.</p>
                </div>
                <a href="{{ route('logs.index') }}" class="text-xs font-bold text-blue-600 hover:text-blue-800 transition">Log Lengkap &rarr;</a>
            </div>

            <div class="divide-y divide-slate-100 text-xs">
                @forelse ($stats['recent_logs'] ?? collect() as $log)
                    <div class="p-4 space-y-1">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-bold text-slate-800">{{ $log->user?->name ?? 'Sistem' }}</span>
                            <span class="text-[10px] font-mono text-slate-400">{{ optional($log->created_at)->diffForHumans() }}</span>
                        </div>
                        <p class="text-slate-600 leading-relaxed">{{ $log->description }}</p>
                    </div>
                @empty
                    <div class="p-8 text-center text-slate-400">Belum ada aktivitas terekam.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
