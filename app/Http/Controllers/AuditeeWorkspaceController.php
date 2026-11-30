<?php

namespace App\Http\Controllers;

use App\Models\AuditAssignment;
use Illuminate\Support\Facades\Auth;

class AuditeeWorkspaceController extends Controller
{
    protected function unitAssignmentsWith(array $relations)
    {
        $unitId = Auth::user()?->work_unit_id;

        if (empty($unitId)) {
            return collect();
        }

        return AuditAssignment::where('work_unit_id', $unitId)
            ->where('status', '!=', 'draft')
            ->with($relations)
            ->latest()
            ->get();
    }

    // 1. Halaman Permintaan Dokumen
    public function documents()
    {
        $assignments = $this->unitAssignmentsWith(['documentRequests.submissions.submitter']);

        return view('auditee.documents', compact('assignments'));
    }

    // 2. Halaman Temuan & Tanggapan
    public function findings()
    {
        $assignments = $this->unitAssignmentsWith(['findings.recommendations', 'findings.responses.user']);

        return view('auditee.findings', compact('assignments'));
    }

    // 3. Halaman Tindak Lanjut & Bukti Perbaikan
    public function followups()
    {
        $assignments = $this->unitAssignmentsWith([
            'findings.recommendations.followUps.submittedBy',
            'findings.recommendations.followUps.verifiedBy',
        ]);

        return view('auditee.followups', compact('assignments'));
    }
}
