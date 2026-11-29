<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\AuditAssignment;
use App\Models\AuditFinding;
use App\Models\FindingResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class AuditFindingController extends Controller
{
    public function index(AuditAssignment $assignment)
    {
        $assignment->load([
            'workUnit',
            'auditors',
            'findings.recommendations',
            'findings.responses.user'
        ]);

        return view('assignments.findings.index', compact('assignment'));
    }

    public function store(Request $request, AuditAssignment $assignment)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'condition' => ['required', 'string'],
            'criteria' => ['required', 'string'],
            'cause' => ['required', 'string'],
            'effect' => ['nullable', 'string', 'required_without:impact'],
            'impact' => ['nullable', 'string', 'required_without:effect'],
            'recommendations' => ['nullable', 'array', 'min:1', 'required_without:recommendation'],
            'recommendations.*' => ['required', 'string'],
            'recommendation' => ['nullable', 'string', 'required_without:recommendations'],
        ]);

        $effectText = $validated['effect'] ?? $validated['impact'];
        $recommendationsList = $validated['recommendations'] ?? [$validated['recommendation']];

        $findingNumber = 'TMP-' . date('Ymd') . '-' . rand(100, 999);

        $finding = $assignment->findings()->create([
            'finding_number' => $findingNumber,
            'title' => $validated['title'],
            'condition' => $validated['condition'],
            'criteria' => $validated['criteria'],
            'cause' => $validated['cause'],
            'effect' => $effectText,
        ]);

        $hasRecText = Schema::hasColumn('recommendations', 'recommendation_text');
        $hasRecCol = Schema::hasColumn('recommendations', 'recommendation');

        foreach ($recommendationsList as $recText) {
            $payload = [];
            if ($hasRecText) {
                $payload['recommendation_text'] = $recText;
            }
            if ($hasRecCol) {
                $payload['recommendation'] = $recText;
            }
            if (empty($payload)) {
                $payload['recommendation_text'] = $recText;
            }

            $finding->recommendations()->create($payload);
        }

        ActivityLog::record(
            'CREATE',
            'Temuan Audit',
            "Menambahkan temuan audit baru ({$findingNumber}) pada penugasan {$assignment->assignment_number}."
        );

        return back()->with('success', 'Temuan dan rekomendasi berhasil ditambahkan.');
    }

    public function storeResponse(Request $request, AuditFinding $finding)
    {
        $request->validate([
            'response' => ['required', 'string'],
        ]);

        // Cek apakah user yang login dari unit terkait sudah pernah mengirim tanggapan untuk temuan ini
        $existingResponse = FindingResponse::where('finding_id', $finding->id)
            ->where('user_id', Auth::id())
            ->first();

        if ($existingResponse) {
            return back()->with('error', 'Anda sudah mengirimkan tanggapan untuk temuan ini dan tidak dapat mengubahnya kembali.');
        }

        FindingResponse::create([
            'finding_id' => $finding->id,
            'user_id' => Auth::id(),
            'response' => $request->response,
            'status' => 'submitted',
        ]);

        return back()->with('success', 'Tanggapan berhasil dikirim.');
    }
}

