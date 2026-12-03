<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\AuditAssignment;
use App\Models\AuditFinding;
use App\Models\DocumentRequest;
use App\Models\Recommendation;
use App\Models\SurveyResponse;
use App\Models\User;
use App\Models\WorkUnit;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function admin()
    {
        $totalUnits = WorkUnit::count();
        $totalUsers = User::count();
        $totalAudits = AuditAssignment::count();
        $activeAssignments = AuditAssignment::where('status', '!=', 'completed')->count();
        $totalSurveys = SurveyResponse::count();

        $stats = [
            'units_count' => $totalUnits,
            'users_count' => $totalUsers,
            'total_audits' => $totalAudits,
            'active_assignments' => $activeAssignments,
            'total_surveys' => $totalSurveys,
            'audit_statuses' => [
                'draft' => AuditAssignment::where('status', 'draft')->count(),
                'ongoing' => AuditAssignment::where('status', 'ongoing')->count(),
                'in_monitoring' => AuditAssignment::where('status', 'in_monitoring')->count(),
                'completed' => AuditAssignment::where('status', 'completed')->count(),
            ],
            'recent_audits' => AuditAssignment::with(['workUnit', 'leader.user'])->latest()->take(5)->get(),
            'recent_logs' => ActivityLog::with('user')->latest()->take(5)->get(),
        ];

        return view('dashboard.admin', compact('stats'));
    }

    public function auditor()
    {
        $userId = Auth::id();

        $assignedAuditIds = AuditAssignment::whereHas('members', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })->pluck('id');

        $findingIds = AuditFinding::whereIn('assignment_id', $assignedAuditIds)->pluck('id');

        $stats = [
            'my_audits_count' => $assignedAuditIds->count(),
            'my_active_audits' => AuditAssignment::whereIn('id', $assignedAuditIds)
                ->whereIn('status', ['draft', 'ongoing', 'draft_lhp', 'lhp_review'])
                ->count(),
            'findings_count' => $findingIds->count(),
            'pending_verifications' => Recommendation::whereIn('finding_id', $findingIds)
                ->where('status', 'under_review')
                ->count(),
            'active_assignments' => AuditAssignment::whereIn('id', $assignedAuditIds)
                ->with(['workUnit', 'leader.user'])
                ->latest()
                ->take(5)
                ->get(),
        ];

        return view('dashboard.auditor', compact('stats'));
    }

    public function auditee()
    {
        $unitId = Auth::user()->work_unit_id;

        $unitAssignmentIds = AuditAssignment::where('work_unit_id', $unitId)
            ->where('status', '!=', 'draft')
            ->pluck('id');

        $unitFindingIds = AuditFinding::whereIn('assignment_id', $unitAssignmentIds)->pluck('id');

        $pendingDocuments = DocumentRequest::whereIn('assignment_id', $unitAssignmentIds)
            ->whereIn('status', ['requested', 'revision_needed'])
            ->count();

        $stats = [
            'unit_audits_count' => $unitAssignmentIds->count(),
            'pending_documents' => $pendingDocuments,
            'open_recommendations' => Recommendation::whereIn('finding_id', $unitFindingIds)
                ->whereIn('status', ['open', 'in_progress'])
                ->count(),
            'submitted_followups' => Recommendation::whereIn('finding_id', $unitFindingIds)
                ->where('status', 'under_review')
                ->count(),
            'resolved_recommendations' => Recommendation::whereIn('finding_id', $unitFindingIds)
                ->where('status', 'closed')
                ->count(),
            'recent_assignments' => AuditAssignment::where('work_unit_id', $unitId)
                ->where('status', '!=', 'draft')
                ->with('leader.user')
                ->latest()
                ->take(5)
                ->get(),
        ];

        return view('dashboard.auditee', compact('stats'));
    }
}
