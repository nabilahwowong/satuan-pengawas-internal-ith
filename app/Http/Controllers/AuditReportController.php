<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\AuditAssignment;
use App\Models\AuditReport;
use App\Models\User;
use App\Notifications\SpiActivityNotification;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

class AuditReportController extends Controller
{

    // Cek apakah seluruh tindak lanjut pada penugasan sudah selesai
    protected function isFollowUpCompleted(AuditAssignment $assignment): bool
    {
        // Jika LHP sudah terlanjur dibuat, tetap tampilkan agar bisa dikelola/dicetak
        if ($assignment->report) {
            return true;
        }

        $recommendations = $assignment->findings->flatMap(function ($finding) {
            return $finding->recommendations ?? collect();
        });

        if ($recommendations->isEmpty()) {
            return false;
        }

        return $recommendations->every(function ($rec) {
            $isClosed = strtolower((string) ($rec->status ?? '')) === 'closed';
            $subs = $rec->followUps ?? $rec->followUpSubmissions ?? collect();
            $hasVerified = $subs->contains(function ($sub) {
                return strtolower((string) ($sub->status ?? '')) === 'verified';
            });

            return $isClosed || $hasVerified;
        });
    }

    // Menampilkan daftar penugasan yang tindak lanjutnya sudah selesai di menu LHP
    public function index()
    {
        $allAssignments = AuditAssignment::with([
            'workUnit',
            'report',
            'findings.recommendations.followUps',
        ])
            ->latest()
            ->get();

        $assignments = $allAssignments->filter(function ($item) {
            return $this->isFollowUpCompleted($item);
        })->values();

        $selectedId = request('assignment');
        $assignment = $selectedId
            ? $assignments->firstWhere('id', (int) $selectedId)
            : $assignments->first();

        if ($assignment) {
            $assignment->load(['workUnit', 'auditors', 'findings.recommendations', 'report']);
        }

        $report = $assignment?->report;

        return view('reports.show', compact('assignments', 'assignment', 'report'));
    }
    
    // Menampilkan halaman LHP per penugasan
    public function show(AuditAssignment $assignment)
    {
        $assignment->load(['workUnit', 'auditors', 'findings.recommendations', 'report']);
        $report = $assignment->report;

        return view('reports.show', compact('assignment', 'report'));
    }

    // Ekspor / Cetak LHP Resmi dalam Format PDF langsung dari pdf_template
    public function downloadPdf(AuditAssignment $assignment)
    {
        $assignment->load([
            'workUnit',
            'leader.user',
            'members.user',
            'report.creator',
            'report.approver',
            'findings.recommendations.followUps',
        ]);

        $report = $assignment->report;

        if (!$report) {
            return back()->withErrors(['error' => 'Laporan Hasil Pengawasan (LHP) belum dibuat.']);
        }

        $pdf = Pdf::loadView('reports.pdf_template', compact('assignment', 'report'))
            ->setPaper('a4', 'portrait');

        $fileName = 'LHP-' . str_replace(['/', ' '], '-', $report->report_number) . '.pdf';

        return $pdf->download($fileName);
    }

    // Auditor/Admin membuat atau memperbarui data LHP (langsung siap dicetak ke PDF)
    public function storeOrUpdate(Request $request, AuditAssignment $assignment)
    {
        $validated = $request->validate([
            'report_number' => ['required', 'string', 'max:100'],
            'report_date' => ['required', 'date'],
            'executive_summary' => ['required', 'string'],
        ]);

        $report = $assignment->report;

        if ($report) {
            $report->update([
                'report_number' => $validated['report_number'],
                'report_date' => $validated['report_date'],
                'executive_summary' => $validated['executive_summary'],
                'status' => 'draft',
            ]);
        } else {
            $assignment->report()->create([
                'report_number' => $validated['report_number'],
                'report_date' => $validated['report_date'],
                'executive_summary' => $validated['executive_summary'],
                'status' => 'draft',
            ]);
        }

        $assignment->update(['status' => 'draft_lhp']);

        return back()->with('success', 'Data Laporan Hasil Pengawasan (LHP) berhasil disimpan dan siap diunduh dalam bentuk PDF.');
    }

    // Mengajukan LHP (tanpa mewajibkan upload file eksternal karena PDF digenerate dari sistem)
    public function submitForApproval(AuditReport $report)
    {
        $report->update(['status' => 'submitted_for_approval']);
        $report->assignment->update(['status' => 'lhp_review']);

        ActivityLog::record(
            'SUBMIT',
            'Laporan (LHP)',
            "Mengajukan draf LHP nomor {$report->report_number}."
        );

        $admins = User::where('role', 'admin')->where('is_active', true)->get();
        if ($admins->isNotEmpty()) {
            Notification::send($admins, new SpiActivityNotification(
                'Pengajuan Telaah LHP Baru',
                "Tim Auditor mengajukan draf LHP {$report->report_number} untuk ditelaah.",
                route('assignments.report', $report->assignment_id),
                'warning'
            ));
        }

        return back()->with('success', 'LHP berhasil diajukan.');
    }
}
