@extends('layouts.app')
@section('title', 'Kelola Pengguna')
@section('page_heading', 'Manajemen Akun Pengguna SPI')

@section('content')
<div x-data="{ editingUserId: null }" class="space-y-6">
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
        <!-- Form Tambah User -->
        <div x-data="{ role: '{{ old('role', 'auditor') }}' }" class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm h-fit">
            <h3 class="text-md font-bold text-slate-800 mb-4">Tambah Pengguna Baru</h3>
            <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Nama Lengkap <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" required class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:ring-2 focus:ring-indigo-600 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Email <span class="text-rose-500">*</span></label>
                    <input type="email" name="email" value="{{ old('email') }}" required class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:ring-2 focus:ring-indigo-600 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">NIP (Opsional)</label>
                    <input type="text" name="nip" value="{{ old('nip') }}" class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:ring-2 focus:ring-indigo-600 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Peran (Role) <span class="text-rose-500">*</span></label>
                    <select name="role" x-model="role" required class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:ring-2 focus:ring-indigo-600 focus:outline-none">
                        <option value="admin">Administrator</option>
                        <option value="auditor">Auditor SPI</option>
                        <option value="auditee">Auditee (Unit Kerja)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">
                        Unit Kerja
                        <span x-show="role === 'auditee'" x-cloak class="text-rose-500">* (Wajib untuk Auditee)</span>
                        <span x-show="role !== 'auditee'" class="text-slate-400 font-normal">(Khusus Auditee)</span>
                    </label>
                    <select name="work_unit_id"
                            :required="role === 'auditee'"
                            :disabled="role !== 'auditee'"
                            class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:ring-2 focus:ring-indigo-600 focus:outline-none disabled:bg-slate-100 disabled:text-slate-400">
                        <option value="">-- Pilih Unit Kerja --</option>
                        @foreach ($units as $u)
                            <option value="{{ $u->id }}" {{ (string) old('work_unit_id') === (string) $u->id ? 'selected' : '' }}>
                                {{ $u->name }} ({{ $u->unit_code }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Kata Sandi Default <span class="text-rose-500">*</span></label>
                    <input type="password" name="password" required placeholder="Minimal 8 karakter" class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:ring-2 focus:ring-indigo-600 focus:outline-none">
                </div>
                <div class="pt-1">
                    <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-700 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', '1') ? 'checked' : '' }} class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-600">
                        <span>Akun Aktif</span>
                    </label>
                </div>
                <button type="submit" class="w-full py-2.5 px-4 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-sm font-semibold transition cursor-pointer">
                    Simpan Akun
                </button>
            </form>
        </div>

        <!-- Tabel User -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-slate-200">
                <h3 class="text-md font-bold text-slate-800">Daftar Akun Pengguna</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-slate-400 text-xs uppercase border-b border-slate-200">
                        <tr>
                            <th class="p-4">Pengguna</th>
                            <th class="p-4">Role</th>
                            <th class="p-4">Unit Kerja</th>
                            <th class="p-4">Status</th>
                            <th class="p-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($users as $user)
                            @php
                                $isActive = (bool) ($user->is_active ?? true);
                                $isSelf = (int) $user->id === (int) Auth::id();
                            @endphp
                            <tr class="hover:bg-slate-50 align-top">
                                <td class="p-4">
                                    <p class="font-semibold text-slate-800">{{ $user->name }}</p>
                                    <p class="text-xs text-slate-400">{{ $user->email }}</p>
                                    @if ($user->nip)
                                        <p class="text-[11px] text-slate-400 mt-0.5">NIP: {{ $user->nip }}</p>
                                    @endif
                                </td>
                                <td class="p-4 whitespace-nowrap">
                                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full
                                        {{ $user->role === 'admin' ? 'bg-purple-100 text-purple-700' : '' }}
                                        {{ $user->role === 'auditor' ? 'bg-blue-100 text-blue-700' : '' }}
                                        {{ $user->role === 'auditee' ? 'bg-amber-100 text-amber-700' : '' }}">
                                        {{ strtoupper($user->role) }}
                                    </span>
                                </td>
                                <td class="p-4 text-xs font-medium text-slate-700">
                                    {{ $user->workUnit->name ?? '-' }}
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
                                                @click="editingUserId = (editingUserId === {{ $user->id }} ? null : {{ $user->id }})"
                                                class="px-2.5 py-1 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-xs font-semibold transition cursor-pointer">
                                            <span x-show="editingUserId !== {{ $user->id }}">Edit</span>
                                            <span x-show="editingUserId === {{ $user->id }}" x-cloak>Tutup</span>
                                        </button>

                                        @unless ($isSelf)
                                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Hapus akun ini?')" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-2.5 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 hover:text-rose-800 text-xs font-semibold transition cursor-pointer">
                                                    Hapus
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-xs text-slate-400 italic">Akun Anda</span>
                                        @endunless
                                    </div>
                                </td>
                            </tr>

                            <!-- Baris Form Edit User & Status Aktif -->
                            <tr x-show="editingUserId === {{ $user->id }}" x-cloak class="bg-slate-50/90">
                                <td colspan="5" class="p-4">
                                    <form x-data="{ editRole: '{{ $user->role }}' }" action="{{ route('admin.users.update', $user) }}" method="POST" class="bg-white p-5 rounded-xl border border-slate-200 space-y-4">
                                        @csrf
                                        @method('PUT')

                                        <div class="flex items-center justify-between border-b border-slate-100 pb-2.5">
                                            <h4 class="text-xs font-extrabold uppercase tracking-wider text-slate-700">
                                                Edit Akun: {{ $user->name }}
                                            </h4>
                                            <button type="button" @click="editingUserId = null" class="text-xs text-slate-400 hover:text-slate-600 cursor-pointer">
                                                Batal
                                            </button>
                                        </div>

                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                            <div>
                                                <label class="block text-xs font-semibold text-slate-600 mb-1">Nama Lengkap <span class="text-rose-500">*</span></label>
                                                <input type="text" name="name" value="{{ $user->name }}" required class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:ring-2 focus:ring-indigo-600 focus:outline-none">
                                            </div>
                                            <div>
                                                <label class="block text-xs font-semibold text-slate-600 mb-1">Email <span class="text-rose-500">*</span></label>
                                                <input type="email" name="email" value="{{ $user->email }}" required class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:ring-2 focus:ring-indigo-600 focus:outline-none">
                                            </div>
                                            <div>
                                                <label class="block text-xs font-semibold text-slate-600 mb-1">NIP (Opsional)</label>
                                                <input type="text" name="nip" value="{{ $user->nip }}" class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:ring-2 focus:ring-indigo-600 focus:outline-none">
                                            </div>
                                            <div>
                                                <label class="block text-xs font-semibold text-slate-600 mb-1">Peran (Role) <span class="text-rose-500">*</span></label>
                                                <select name="role" x-model="editRole" {{ $isSelf ? 'disabled' : '' }} required class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:ring-2 focus:ring-indigo-600 focus:outline-none disabled:bg-slate-100 disabled:text-slate-500">
                                                    <option value="admin">Administrator</option>
                                                    <option value="auditor">Auditor SPI</option>
                                                    <option value="auditee">Auditee (Unit Kerja)</option>
                                                </select>
                                                @if ($isSelf)
                                                    <input type="hidden" name="role" value="{{ $user->role }}">
                                                @endif
                                            </div>
                                            <div>
                                                <label class="block text-xs font-semibold text-slate-600 mb-1">
                                                    Unit Kerja
                                                    <span x-show="editRole === 'auditee'" x-cloak class="text-rose-500">* (Wajib untuk Auditee)</span>
                                                    <span x-show="editRole !== 'auditee'" class="text-slate-400 font-normal">(Khusus Auditee)</span>
                                                </label>
                                                <select name="work_unit_id"
                                                        :required="editRole === 'auditee'"
                                                        :disabled="editRole !== 'auditee'"
                                                        class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:ring-2 focus:ring-indigo-600 focus:outline-none disabled:bg-slate-100 disabled:text-slate-400">
                                                    <option value="">-- Pilih Unit Kerja --</option>
                                                    @foreach ($units as $u)
                                                        <option value="{{ $u->id }}" {{ (string) $user->work_unit_id === (string) $u->id ? 'selected' : '' }}>
                                                            {{ $u->name }} ({{ $u->unit_code }})
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div>
                                                <label class="block text-xs font-semibold text-slate-600 mb-1">Kata Sandi Baru (Kosongkan jika tidak diubah)</label>
                                                <input type="password" name="password" placeholder="Minimal 8 karakter" class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 focus:ring-2 focus:ring-indigo-600 focus:outline-none">
                                            </div>
                                        </div>

                                        <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-slate-100">
                                            <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-700 {{ $isSelf ? 'cursor-not-allowed opacity-75' : 'cursor-pointer' }}">
                                                <input type="checkbox" name="is_active" value="1" {{ $isActive ? 'checked' : '' }} {{ $isSelf ? 'disabled' : '' }} class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-600">
                                                <span>{{ $isSelf ? 'Akun Aktif (Akun sendiri tidak dapat dinonaktifkan)' : 'Aktifkan Akun Pengguna' }}</span>
                                            </label>

                                            <div class="flex items-center gap-2">
                                                <button type="button" @click="editingUserId = null" class="px-3.5 py-2 rounded-lg border border-slate-300 text-xs font-semibold text-slate-600 hover:bg-slate-50 cursor-pointer">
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
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="p-4 border-t border-slate-100">
                {{ $users->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
