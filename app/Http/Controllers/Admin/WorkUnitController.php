<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\WorkUnit;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class WorkUnitController extends Controller
{
    public function index()
    {
        $units = WorkUnit::withCount(['users', 'assignments'])->latest()->paginate(10);

        return view('admin.units.index', compact('units'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'unit_code' => ['required', 'string', 'max:50', 'unique:work_units,unit_code'],
            'name' => ['required', 'string', 'max:255'],
            'leader_name' => ['nullable', 'string', 'max:255'],
            'leader_nip' => ['nullable', 'string', 'max:50'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $unitCode = strtoupper(trim($validated['unit_code']));
        $unitName = trim($validated['name']);
        $isActive = $request->boolean('is_active', true);

        $unit = WorkUnit::create([
            'unit_code' => $unitCode,
            'name' => $unitName,
            'leader_name' => $validated['leader_name'] ?? null,
            'leader_nip' => $validated['leader_nip'] ?? null,
            'is_active' => $isActive,
        ]);

        ActivityLog::record(
            'CREATE',
            'Unit Kerja',
            "Menambahkan unit kerja {$unit->name} ({$unit->unit_code})."
        );

        return redirect()->route('admin.units.index')->with('success', 'Unit kerja berhasil ditambahkan.');
    }

    public function update(Request $request, WorkUnit $unit)
    {
        $validated = $request->validate([
            'unit_code' => ['required', 'string', 'max:50', Rule::unique('work_units', 'unit_code')->ignore($unit->id)],
            'name' => ['required', 'string', 'max:255'],
            'leader_name' => ['nullable', 'string', 'max:255'],
            'leader_nip' => ['nullable', 'string', 'max:50'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $unitCode = strtoupper(trim($validated['unit_code']));
        $unitName = trim($validated['name']);
        $isActive = $request->boolean('is_active', false);

        $unit->update([
            'unit_code' => $unitCode,
            'name' => $unitName,
            'leader_name' => $validated['leader_name'] ?? null,
            'leader_nip' => $validated['leader_nip'] ?? null,
            'is_active' => $isActive,
        ]);

        ActivityLog::record(
            'UPDATE',
            'Unit Kerja',
            "Memperbarui unit kerja {$unit->name} ({$unit->unit_code}) — status: " . ($isActive ? 'Aktif' : 'Nonaktif') . "."
        );

        return redirect()->route('admin.units.index')->with('success', 'Unit kerja berhasil diperbarui.');
    }

    public function destroy(WorkUnit $unit)
    {
        if ($unit->users()->exists() || $unit->assignments()->exists()) {
            return back()->withErrors([
                'error' => "Unit kerja {$unit->name} ({$unit->unit_code}) tidak dapat dihapus karena masih digunakan oleh akun pengguna atau penugasan audit. Nonaktifkan unit jika sudah tidak dipakai.",
            ]);
        }

        $unitCode = $unit->unit_code;
        $unitName = $unit->name;

        $unit->delete();

        ActivityLog::record(
            'DELETE',
            'Unit Kerja',
            "Menghapus unit kerja {$unitName} ({$unitCode})."
        );

        return redirect()->route('admin.units.index')->with('success', 'Unit kerja berhasil dihapus.');
    }
}
