<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\AuditAssignment;
use App\Models\User;
use App\Models\WorkUnit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AuditAssignmentController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'auditee') {
            if (empty($user->work_unit_id)) {
                $assignments = AuditAssignment::whereRaw('1 = 0')->paginate(10);
            } else {
                $assignments = AuditAssignment::with(['workUnit', 'leader'])
                    ->where('work_unit_id', $user->work_unit_id)
                    ->where('status', '!=', 'draft')
                    ->latest()
                    ->paginate(10);
            }
        } else {
            $assignments = AuditAssignment::with(['workUnit', 'leader'])
                ->latest()
                ->paginate(10);
        }

        return view('assignments.index', compact('assignments'));
    }

    public function create()
    {
        $units = WorkUnit::where('is_active', true)->get();
        $auditors = User::where('role', 'auditor')->where('is_active', true)->get();

        return view('assignments.create', compact('units', 'auditors'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'assignment_number' => ['required', 'string', 'max:100', 'unique:audit_assignments,assignment_number'],
            'title' => ['required', 'string', 'max:255'],
            'work_unit_id' => ['required', 'exists:work_units,id'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'scope' => ['nullable', 'string'],
            'leader_id' => ['required', 'exists:users,id'],
            'member_ids' => ['nullable', 'array'],
            'member_ids.*' => ['exists:users,id'],
        ]);

        DB::transaction(function () use ($validated) {
            $assignment = AuditAssignment::create([
                'assignment_number' => $validated['assignment_number'],
                'title' => $validated['title'],
                'work_unit_id' => $validated['work_unit_id'],
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'],
                'scope' => $validated['scope'] ?? null,
                'status' => 'draft',
                'created_by' => Auth::id(),
            ]);

            $assignment->auditors()->attach($validated['leader_id'], [
                'role_in_team' => 'ketua_tim',
            ]);

            if (!empty($validated['member_ids'])) {
                foreach ($validated['member_ids'] as $memberId) {
                    if ($memberId != $validated['leader_id']) {
                        $assignment->auditors()->attach($memberId, [
                            'role_in_team' => 'anggota',
                        ]);
                    }
                }
            }

            $assignment->load('workUnit');
            ActivityLog::record(
                'CREATE',
                'Penugasan Audit',
                "Membuat surat tugas baru nomor {$assignment->assignment_number} untuk unit {$assignment->workUnit->name}."
            );
        });

        return redirect()->route('assignments.index')->with('success', 'Penugasan audit berhasil dibuat.');
    }

    public function show(AuditAssignment $assignment)
    {
        $user = Auth::user();

        if ($user->role === 'auditee' && (empty($user->work_unit_id) || (int) $assignment->work_unit_id !== (int) $user->work_unit_id)) {
            abort(403, 'Anda tidak memiliki akses ke penugasan audit ini.');
        }

        $assignment->load([
            'workUnit',
            'auditors',
            'documentRequests.submissions.submitter',
            'findings.responses.user',
            'findings.recommendations.followUps.submittedBy',
        ]);

        return view('assignments.show', compact('assignment'));
    }
}
