<?php

use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\CmsController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\WorkUnitController;
use App\Http\Controllers\AuditAssignmentController;
use App\Http\Controllers\AuditFindingController;
use App\Http\Controllers\AuditReportController;
use App\Http\Controllers\AuditeeWorkspaceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContentManagementController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentRequestController;
use App\Http\Controllers\FollowUpController;
use App\Http\Controllers\MonitoringExportController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\SurveyController;
use App\Models\AuditFinding;
use App\Models\DocumentRequest;
use App\Models\Recommendation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

/*
|--------------------------------------------------------------------------
| Public Routes (Dapat Diakses Bebas Tanpa Login)
|--------------------------------------------------------------------------
*/
Route::get('/', [PublicController::class, 'index'])->name('public.home');
Route::get('/profil-spi/{slug}', [PublicController::class, 'showProfile'])->name('public.profile.show');
Route::get('/visi-misi', [PublicController::class, 'visionMission'])->name('public.vision-mission');
Route::get('/program-kerja', [PublicController::class, 'workPrograms'])->name('public.work-programs');
Route::get('/program-kerja/rencana-kerja-tahunan', [PublicController::class, 'annualWorkPlan'])->name('public.work-programs.annual');
Route::get('/program-kerja/cakupan-pengawasan', [PublicController::class, 'supervisionScope'])->name('public.work-programs.scope');
Route::get('/program-kerja/detail/{program}', [PublicController::class, 'showWorkProgram'])->name('public.work-programs.show');
Route::get('/layanan/{slug}', [PublicController::class, 'showService'])->name('public.service.show');
Route::get('/berita/{post}', [PublicController::class, 'showPost'])->name('public.post');

// Survei Persepsi Publik Kampus ITH
Route::get('/survei-kepuasan', [SurveyController::class, 'index'])->name('surveys.index');
Route::get('/survei-kepuasan/{survey}', function () {
    return redirect()->route('surveys.index');
});
Route::post('/survei-kepuasan/{survey}', [SurveyController::class, 'store'])->name('surveys.store');

/*
|--------------------------------------------------------------------------
| Guest Routes (Hanya Untuk Pengguna yang Belum Login)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

// Logout (Wajib Login)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

/*
|--------------------------------------------------------------------------
| Authenticated Core System (Wajib Login)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // Preview Inline PDF di Tab Baru
    Route::get('/berkas/lihat', function (Request $request) {
        $path = (string) $request->query('path', '');
        $path = ltrim(str_replace('\\', '/', $path), '/');

        if ($path === '' || str_contains($path, '..')) {
            abort(404);
        }

        $allowedPrefixes = [
            'document_submissions/',
            'documents/',
            'follow_up_evidences/',
            'followups/',
        ];

        $isAllowed = false;
        foreach ($allowedPrefixes as $prefix) {
            if (str_starts_with($path, $prefix)) {
                $isAllowed = true;
                break;
            }
        }

        if (!$isAllowed || !Storage::disk('public')->exists($path)) {
            abort(404);
        }

        $fullPath = Storage::disk('public')->path($path);
        $fileName = basename($path);
        $mimeType = mime_content_type($fullPath) ?: 'application/octet-stream';

        if (strtolower(pathinfo($fileName, PATHINFO_EXTENSION)) === 'pdf' || $mimeType === 'application/pdf') {
            return response()->file($fullPath, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="' . addslashes($fileName) . '"',
            ]);
        }

        return redirect(Storage::url($path));
    })->name('files.preview');

    // ==========================================
    // 1. DASHBOARD & MASTER DATA ADMIN
    // ==========================================
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');

        // Master Data
        Route::resource('units', WorkUnitController::class)->except(['create', 'edit', 'show']);
        Route::resource('users', UserController::class)->only(['index', 'store', 'update', 'destroy']);

        // CMS Publik
        Route::get('/cms', [CmsController::class, 'index'])->name('cms.index');
        Route::get('/cms/posts', function () {
            return redirect()->route('admin.cms.index');
        });
        Route::post('/cms/posts', [CmsController::class, 'storePost'])->name('cms.posts.store');
        Route::put('/cms/posts/{post}', [CmsController::class, 'updatePost'])->name('cms.posts.update');
        Route::delete('/cms/posts/{post}', [CmsController::class, 'destroyPost'])->name('cms.posts.destroy');
    });

    // ==========================================
    // 2. DASHBOARD PERAN LAIN & RUANG KERJA AUDITEE
    // ==========================================
    Route::middleware('role:auditor')->prefix('auditor')->name('auditor.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'auditor'])->name('dashboard');
    });

    Route::middleware('role:auditee')->prefix('auditee')->name('auditee.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'auditee'])->name('dashboard');

        // 3 Menu Terpisah Khusus Ruang Kerja Auditee
        Route::get('/ruang-kerja/dokumen', [AuditeeWorkspaceController::class, 'documents'])->name('documents');
        Route::get('/ruang-kerja/temuan', [AuditeeWorkspaceController::class, 'findings'])->name('findings');
        Route::get('/ruang-kerja/tindak-lanjut', [AuditeeWorkspaceController::class, 'followups'])->name('followups');
    });

    // ==========================================
    // 3. SIKLUS PENGAWASAN INTERNAL (AUDIT LIFECYCLE)
    // ==========================================

    // A. Penugasan Audit
    Route::get('/assignments', [AuditAssignmentController::class, 'index'])->name('assignments.index');
    Route::get('/assignments/{assignment}', [AuditAssignmentController::class, 'show'])->name('assignments.show');

    Route::middleware('role:admin,auditor')->group(function () {
        Route::get('/assignment/create', [AuditAssignmentController::class, 'create'])->name('assignments.create');
        Route::post('/assignment', [AuditAssignmentController::class, 'store'])->name('assignments.store');
    });

    // B. Dokumen Pemeriksaan
    Route::get('/assignments/{assignment}/documents', [DocumentRequestController::class, 'index'])->name('assignments.documents');

    Route::middleware('role:admin,auditor')->group(function () {
        Route::post('/assignments/{assignment}/documents', [DocumentRequestController::class, 'storeRequest'])->name('documents.store');
        Route::post('/submissions/{submission}/verify', [DocumentRequestController::class, 'verifySubmission'])->name('submissions.verify');
    });

    Route::middleware('role:auditee,admin')->group(function () {
        Route::post('/documents/{documentRequest}/submit', [DocumentRequestController::class, 'uploadSubmission'])->name('documents.submit');

        // Rute pengaman GET untuk mencegah MethodNotAllowed / ReflectionException saat validasi unggahan gagal
        Route::get('/documents/{documentRequest}/submit', function (DocumentRequest $documentRequest) {
            return redirect()->route('assignments.show', $documentRequest->assignment_id);
        });
    });

    // C. Kertas Kerja Temuan & Rekomendasi
    Route::get('/assignments/{assignment}/findings', [AuditAssignmentController::class, 'show'])->name('assignments.findings');

    Route::middleware('role:admin,auditor')->group(function () {
        Route::post('/assignments/{assignment}/findings', [AuditFindingController::class, 'store'])->name('findings.store');
    });

    Route::middleware('role:auditee,admin')->group(function () {
        Route::post('/findings/{finding}/response', [AuditFindingController::class, 'storeResponse'])->name('findings.response');

        // Rute pengaman GET yang aman (tidak akan loop)
        Route::get('/findings/{finding}/response', function (AuditFinding $finding) {
            return redirect()->route('assignments.show', $finding->assignment_id);
        });
    });

    // D. Laporan Hasil Pengawasan (LHP) & Persetujuan
    Route::get('/assignments/{assignment}/report', [AuditReportController::class, 'show'])->name('assignments.report');
    Route::get('/assignments/{assignment}/report/pdf', [AuditReportController::class, 'downloadPdf'])->name('reports.pdf');

    Route::middleware('role:admin,auditor')->group(function () {
        Route::post('/assignments/{assignment}/report', [AuditReportController::class, 'storeOrUpdate'])->name('reports.store');
        Route::post('/reports/{report}/submit', [AuditReportController::class, 'submitForApproval'])->name('reports.submit');
    });

    // E. Pemantauan Tindak Lanjut Rekomendasi (Follow-Up)
    Route::get('/assignments/{assignment}/followups', [FollowUpController::class, 'index'])->name('assignments.followups');

    Route::middleware('role:auditee,admin')->group(function () {
        Route::post('/recommendations/{recommendation}/followup', [FollowUpController::class, 'storeSubmission'])->name('followups.store');

        // Rute pengaman GET agar tidak MethodNotAllowed saat refresh/kembali dari URL followup
        Route::get('/recommendations/{recommendation}/followup', function (Recommendation $recommendation) {
            if (Auth::user()?->role === 'auditee') {
                return redirect()->route('auditee.followups');
            }

            $assignmentId = $recommendation->finding?->assignment_id;
            return $assignmentId
                ? redirect()->route('assignments.show', $assignmentId)
                : redirect()->route('assignments.index');
        });
    });

    Route::middleware('role:auditor,admin')->group(function () {
        Route::post('/followups/{submission}/verify', [FollowUpController::class, 'verifySubmission'])->name('followups.verify');
    });

    Route::middleware('role:admin,auditor')->group(function () {
        Route::get('/lhp', [AuditReportController::class, 'index'])->name('reports.index');
    });

    // ==========================================
    // 4. KELOLA PROFIL & KONTEN (ADMIN, AUDITOR)
    // ==========================================
    Route::middleware('role:admin,auditor')->prefix('portal-konten')->name('content.')->group(function () {
        Route::get('/', [ContentManagementController::class, 'index'])->name('index');
        Route::put('/profile', [ContentManagementController::class, 'updateProfile'])->name('profile.update');

        Route::post('/programs', [ContentManagementController::class, 'storeProgram'])->name('programs.store');
        Route::put('/programs/{program}', [ContentManagementController::class, 'updateProgram'])->name('programs.update');
        Route::delete('/programs/{program}', [ContentManagementController::class, 'destroyProgram'])->name('programs.destroy');

        Route::post('/layanan', [ContentManagementController::class, 'storeServiceMenu'])->name('services.store');
        Route::put('/layanan/{serviceMenu}', [ContentManagementController::class, 'updateServiceMenu'])->name('services.update');
        Route::delete('/layanan/{serviceMenu}', [ContentManagementController::class, 'destroyServiceMenu'])->name('services.destroy');

        Route::post('/layanan/{serviceMenu}/items', [ContentManagementController::class, 'storeServiceMenuItem'])->name('service-items.store');
        Route::put('/layanan-items/{item}', [ContentManagementController::class, 'updateServiceMenuItem'])->name('service-items.update');
        Route::delete('/layanan-items/{item}', [ContentManagementController::class, 'destroyServiceMenuItem'])->name('service-items.destroy');

        Route::post('/profil-menu', [ContentManagementController::class, 'storeProfileMenu'])->name('profile-menus.store');
        Route::put('/profil-menu/{profileMenu}', [ContentManagementController::class, 'updateProfileMenu'])->name('profile-menus.update');
        Route::delete('/profil-menu/{profileMenu}', [ContentManagementController::class, 'destroyProfileMenu'])->name('profile-menus.destroy');

        Route::post('/profil-menu/{profileMenu}/items', [ContentManagementController::class, 'storeProfileMenuItem'])->name('profile-menu-items.store');
        Route::put('/profil-menu-items/{item}', [ContentManagementController::class, 'updateProfileMenuItem'])->name('profile-menu-items.update');
        Route::delete('/profil-menu-items/{item}', [ContentManagementController::class, 'destroyProfileMenuItem'])->name('profile-menu-items.destroy');
    });

    Route::middleware('role:admin,auditor')->group(function () {
        Route::get('/monitoring/rekapitulasi', [MonitoringExportController::class, 'index'])->name('monitoring.index');
        Route::get('/monitoring/export-csv', [MonitoringExportController::class, 'exportCsv'])->name('monitoring.export');
        Route::get('/hasil-survei', [SurveyController::class, 'results'])->name('surveys.results');
        Route::get('/hasil-survei/export-excel', [SurveyController::class, 'exportExcel'])->name('surveys.export');
    });

    Route::middleware('role:admin')->group(function () {
        Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('logs.index');
    });

    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profil/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    Route::get('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.readAll');
});
