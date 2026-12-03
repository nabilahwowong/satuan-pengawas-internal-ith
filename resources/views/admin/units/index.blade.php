@extends('layouts.app')
@section('title', 'Master Unit Kerja')
@section('page_heading', 'Manajemen Unit Kerja (Auditee)')

@section('content')
<div x-data="{ editingUnitId: null }" class="space-y-6">
    @if (session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Form Tambah Unit -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm h-fit">
            <h3 class="text-md font-bold text-slate-800 mb-4">Tambah Unit Kerja Baru</h3>
            <form action="{{ route('admin.units.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Kode Unit <span class="text-rose-500">*</span></label>
                    <input type="text" name="unit_code" value="{{ old('unit_code') }}" placeholder="misal: FTII-01" required
                           class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:ring-2 focus:ring-indigo-600 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Nama Unit Kerja <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="misal: Bagian Akademik" required
                           class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:ring-2 focus:ring-indigo-600 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Nama Pimpinan / Kepala</label>
                    <input type="text" name="leader_name" value="{{ old('leader_name') }}" placeholder="misal: Dr. Ir. Budi, M.T."
                           class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:ring-2 focus:ring-indigo-600 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">NIP Pimpinan</label>
                    <input type="text" name="leader_nip" value="{{ old('leader_nip') }}" placeholder="19800101..."
                           class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:ring-2 focus:ring-indigo-600 focus:outline-none">
                </div>
                <div class="pt-1">
                    <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-700 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', '1') ? 'checked' : '' }} class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-600">
                        <span>Unit Kerja Aktif</span>
                    </label>
                </div>
                <button type="submit" class="w-full py-2.5 px-4 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-sm font-semibold transition cursor-pointer">
                    Simpan Unit
                </button>
            </form>
        </div>

        <!-- Tabel Daftar Unit -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-slate-200">
                <h3 class="text-md font-bold text-slate-800">Daftar Unit Kerja Terdaftar</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-slate-400 text-xs uppercase border-b border-slate-200">
                        <tr>
                            <th class="p-4">Kode</th>
                            <th class="p-4">Nama Unit</th>
                            <th class="p-4">Pimpinan</th>
                            <th class="p-4">Status</th>
                            <th class="p-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($units as $unit)
                            @php
                                $isActive = (bool) ($unit->is_active ?? true);
                            @endphp
                            <tr class="hover:bg-slate-50 align-top">
                                <td class="p-4 font-semibold text-slate-800 whitespace-nowrap">{{ $unit->unit_code }}</td>
                                <td class="p-4 font-medium text-slate-800">{{ $unit->name }}</td>
                                <td class="p-4">
                                    <p class="font-medium text-slate-800">{{ $unit->leader_name ?? '-' }}</p>
                                    <p class="text-xs text-slate-400">{{ $unit->leader_nip ?? '' }}</p>
                                </td>
                                <td class="p-4 whitespace-nowrap">
                                    @if ($isActive)
                                        <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-emerald-100 text-emerald-700">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-rose-100 text-rose-700">
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>
                                <td class="p-4 text-center whitespace-nowrap">
                                    <div class="inline-flex items-center gap-2">
                                        <button type="button"
                                                @click="editingUnitId = (editingUnitId === {{ $unit->id }} ? null : {{ $unit->id }})"
                                                class="px-2.5 py-1 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-xs font-semibold transition cursor-pointer">
                                            <span x-show="editingUnitId !== {{ $unit->id }}">Edit</span>
                                            <span x-show="editingUnitId === {{ $unit->id }}" x-cloak>Tutup</span>
                                        </button>

                                        <form action="{{ route('admin.units.destroy', $unit) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus unit kerja ini?')" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2.5 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 hover:text-rose-800 text-xs font-semibold transition cursor-pointer">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>

                            <!-- Baris Form Edit Unit -->
                            <tr x-show="editingUnitId === {{ $unit->id }}" x-cloak class="bg-slate-50/90">
                                <td colspan="5" class="p-4">
                                    <form action="{{ route('admin.units.update', $unit) }}" method="POST" class="bg-white p-5 rounded-xl border border-slate-200 space-y-4">
                                        @csrf
                                        @method('PUT')

                                        <div class="flex items-center justify-between border-b border-slate-100 pb-2.5">
                                            <h4 class="text-xs font-extrabold uppercase tracking-wider text-slate-700">
                                                Edit Unit Kerja: {{ $unit->name }}
                                            </h4>
                                            <button type="button" @click="editingUnitId = null" class="text-xs text-slate-400 hover:text-slate-600 cursor-pointer">
                                                Batal
                                            </button>
                                        </div>

                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                            <div>
                                                <label class="block text-xs font-semibold text-slate-600 mb-1">Kode Unit <span class="text-rose-500">*</span></label>
                                                <input type="text" name="unit_code" value="{{ $unit->unit_code }}" required class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:ring-2 focus:ring-indigo-600 focus:outline-none">
                                            </div>
                                            <div>
                                                <label class="block text-xs font-semibold text-slate-600 mb-1">Nama Unit Kerja <span class="text-rose-500">*</span></label>
                                                <input type="text" name="name" value="{{ $unit->name }}" required class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:ring-2 focus:ring-indigo-600 focus:outline-none">
                                            </div>
                                            <div>
                                                <label class="block text-xs font-semibold text-slate-600 mb-1">Nama Pimpinan / Kepala</label>
                                                <input type="text" name="leader_name" value="{{ $unit->leader_name }}" class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:ring-2 focus:ring-indigo-600 focus:outline-none">
                                            </div>
                                            <div>
                                                <label class="block text-xs font-semibold text-slate-600 mb-1">NIP Pimpinan</label>
                                                <input type="text" name="leader_nip" value="{{ $unit->leader_nip }}" class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:ring-2 focus:ring-indigo-600 focus:outline-none">
                                            </div>
                                        </div>

                                        <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-slate-100">
                                            <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-700 cursor-pointer">
                                                <input type="checkbox" name="is_active" value="1" {{ $isActive ? 'checked' : '' }} class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-600">
                                                <span>Aktifkan Unit Kerja</span>
                                            </label>

                                            <div class="flex items-center gap-2">
                                                <button type="button" @click="editingUnitId = null" class="px-3.5 py-2 rounded-lg border border-slate-300 text-xs font-semibold text-slate-600 hover:bg-slate-50 cursor-pointer">
                                                    Batal
                                                </button>
                                                <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-xs font-semibold transition cursor-pointer">
                                                    Simpan Perubahan
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-6 text-center text-slate-400 text-sm">Belum ada unit kerja yang terdaftar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-4 border-t border-slate-100">
                {{ $units->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
