@extends('layouts.app')
@section('title', 'Jejak Audit Sistem')
@section('page_heading', 'Audit Trail & Log Aktivitas Pengguna')

@section('content')
<div class="space-y-6">
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs space-y-4">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
            <div>
                <h3 class="text-sm font-bold text-slate-800">Rekam Jejak Aktivitas Pengawasan</h3>
                <p class="text-xs text-slate-400 mt-0.5">Memantau seluruh riwayat perubahan data, pengajuan laporan, dan verifikasi secara kronologis.</p>
            </div>
        </div>

        <form method="GET" action="{{ route('logs.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 text-xs pt-2 border-t border-slate-100">
            <div>
                <label class="block font-semibold text-slate-600 mb-1">Modul</label>
                <select name="module" onchange="this.form.submit()" class="w-full px-3 py-2 text-xs border border-slate-300 rounded-lg bg-white focus:ring-2 focus:ring-indigo-600 focus:outline-none">
                    <option value="">-- Semua Modul --</option>
                    @foreach ($modules as $mod)
                        <option value="{{ $mod }}" {{ request('module') === $mod ? 'selected' : '' }}>
                            {{ $mod }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block font-semibold text-slate-600 mb-1">Jenis Aksi</label>
                <select name="action" onchange="this.form.submit()" class="w-full px-3 py-2 text-xs border border-slate-300 rounded-lg bg-white focus:ring-2 focus:ring-indigo-600 focus:outline-none">
                    <option value="">-- Semua Aksi --</option>
                    @foreach ($actions as $act)
                        <option value="{{ $act }}" {{ strtoupper((string) request('action')) === strtoupper((string) $act) ? 'selected' : '' }}>
                            {{ $act }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block font-semibold text-slate-600 mb-1">Pencarian</label>
                <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari pengguna / keterangan..."
                       class="w-full px-3 py-2 text-xs border border-slate-300 rounded-lg bg-white focus:ring-2 focus:ring-indigo-600 focus:outline-none">
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white font-semibold transition cursor-pointer">
                    Filter
                </button>
                @if (request()->filled('module') || request()->filled('action') || request()->filled('search'))
                    <a href="{{ route('logs.index') }}" class="px-3.5 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold transition">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-400 uppercase border-b border-slate-100">
                    <tr>
                        <th class="p-4">Waktu</th>
                        <th class="p-4">Pengguna</th>
                        <th class="p-4">Modul</th>
                        <th class="p-4">Aksi</th>
                        <th class="p-4">Keterangan Aktivitas</th>
                        <th class="p-4">Alamat IP</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-600">
                    @forelse ($logs as $log)
                        @php
                            $actionUpper = strtoupper((string) $log->action);
                            $badgeClass = match ($actionUpper) {
                                'CREATE', 'APPROVED' => 'bg-emerald-100 text-emerald-700',
                                'SUBMIT', 'VERIFY' => 'bg-blue-100 text-blue-700',
                                'UPDATE' => 'bg-amber-100 text-amber-700',
                                'DELETE', 'REJECTED' => 'bg-rose-100 text-rose-700',
                                default => 'bg-slate-100 text-slate-700',
                            };
                        @endphp
                        <tr class="hover:bg-slate-50 transition">
                            <td class="p-4 whitespace-nowrap font-mono text-[11px] text-slate-500">
                                {{ $log->created_at?->format('d/m/Y H:i:s') ?? '-' }}
                            </td>
                            <td class="p-4 font-bold text-slate-800 whitespace-nowrap">
                                {{ $log->user?->name ?? 'Sistem' }}
                            </td>
                            <td class="p-4 whitespace-nowrap">
                                <span class="px-2 py-0.5 bg-slate-100 text-slate-700 rounded text-[10px] font-semibold">
                                    {{ $log->module }}
                                </span>
                            </td>
                            <td class="p-4 whitespace-nowrap">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $badgeClass }}">
                                    {{ $actionUpper }}
                                </span>
                            </td>
                            <td class="p-4 text-slate-700">{{ $log->description }}</td>
                            <td class="p-4 font-mono text-[11px] text-slate-400 whitespace-nowrap">{{ $log->ip_address ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-6 text-center text-slate-400">Belum ada catatan aktivitas yang terekam.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-100">
            {{ $logs->links() }}
        </div>
    </div>
</div>
@endsection 
