<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use App\Models\WorkUnit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Throwable;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('workUnit')->latest()->paginate(10);
        $units = WorkUnit::where('is_active', true)->orderBy('name')->get();

        return view('admin.users.index', compact('users', 'units'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nip' => ['nullable', 'string', 'max:50'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', Rule::in(['admin', 'auditor', 'auditee'])],
            'work_unit_id' => ['nullable', 'required_if:role,auditee', 'exists:work_units,id'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'work_unit_id.required_if' => 'Unit kerja wajib dipilih untuk akun dengan peran Auditee.',
        ]);

        $isActive = $request->boolean('is_active', true);

        $user = User::create([
            'name' => $validated['name'],
            'nip' => $validated['nip'] ?? null,
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'work_unit_id' => $validated['role'] === 'auditee' ? ($validated['work_unit_id'] ?? null) : null,
            'is_active' => $isActive,
        ]);

        ActivityLog::record(
            'CREATE',
            'Manajemen Pengguna',
            "Menambahkan akun {$user->name} ({$user->email}) dengan peran {$user->role}."
        );

        return redirect()->route('admin.users.index')->with('success', 'Akun pengguna berhasil dibuat.');
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nip' => ['nullable', 'string', 'max:50'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8'],
            'role' => ['required', Rule::in(['admin', 'auditor', 'auditee'])],
            'work_unit_id' => ['nullable', 'required_if:role,auditee', 'exists:work_units,id'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'work_unit_id.required_if' => 'Unit kerja wajib dipilih untuk akun dengan peran Auditee.',
        ]);

        $isActive = $request->boolean('is_active', false);

        if ((int) $user->id === (int) Auth::id() && !$isActive) {
            return back()->withErrors(['error' => 'Anda tidak dapat menonaktifkan akun Anda sendiri.']);
        }

        if ((int) $user->id === (int) Auth::id() && $validated['role'] !== $user->role) {
            return back()->withErrors(['error' => 'Anda tidak dapat mengubah peran akun Anda sendiri.']);
        }

        $data = [
            'name' => $validated['name'],
            'nip' => $validated['nip'] ?? null,
            'email' => $validated['email'],
            'role' => $validated['role'],
            'work_unit_id' => $validated['role'] === 'auditee' ? ($validated['work_unit_id'] ?? null) : null,
            'is_active' => $isActive,
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        ActivityLog::record(
            'UPDATE',
            'Manajemen Pengguna',
            "Memperbarui data akun {$user->name} ({$user->email}) — peran: {$user->role}, status aktif: " . ($isActive ? 'Aktif' : 'Nonaktif') . "."
        );

        return redirect()->route('admin.users.index')->with('success', 'Data akun pengguna berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        if ((int) $user->id === (int) Auth::id()) {
            return back()->withErrors(['error' => 'Anda tidak dapat menghapus akun Anda sendiri.']);
        }

        $userName = $user->name;
        $userEmail = $user->email;

        try {
            $user->delete();

            ActivityLog::record(
                'DELETE',
                'Manajemen Pengguna',
                "Menghapus akun {$userName} ({$userEmail})."
            );

            return redirect()->route('admin.users.index')->with('success', 'Akun pengguna berhasil dihapus.');
        } catch (Throwable $e) {
            return back()->withErrors([
                'error' => 'Akun tidak dapat dihapus karena masih terkait dengan data lain pada sistem. Nonaktifkan akun jika sudah tidak digunakan.',
            ]);
        }
    }
}
