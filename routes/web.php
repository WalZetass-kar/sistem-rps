<?php

use App\Http\Controllers\AcademicYearController;
use App\Http\Controllers\AiAssistantController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\ApiTokenController;
use App\Http\Controllers\ApprovalController;
use App\Http\Controllers\AttachmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\CampusSettingController;
use App\Http\Controllers\CplController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DigitalSignatureController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\InstallerController;
use App\Http\Controllers\KurikulumController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\MataKuliahController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\PlagiarismController;
use App\Http\Controllers\ProdiController;
use App\Http\Controllers\ReminderController;
use App\Http\Controllers\ReviewCommentController;
use App\Http\Controllers\RpsArchiveController;
use App\Http\Controllers\RpsController;
use App\Http\Controllers\RpsVerifyController;
use App\Http\Controllers\SecurityLogController;
use App\Http\Controllers\SiakadController;
use App\Http\Controllers\ThemeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VersionController;
use Illuminate\Support\Facades\Route;

// ─── Public ──────────────────────────────────────────────────────────────────
Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::get('/verify/{kode}', [RpsVerifyController::class, 'verify'])->name('rps.verify');
Route::get('/install', [InstallerController::class, 'index'])->name('installer.index');
Route::post('/install', [InstallerController::class, 'install'])->name('installer.install');
Route::get('/maintenance', [MaintenanceController::class, 'page'])->name('maintenance.page');

// ─── Auth ─────────────────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/rpsl09iN', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/rpsl09iN', [AuthController::class, 'login']);
    Route::get('/forgot-password', [\App\Http\Controllers\ForgotPasswordController::class, 'showForm'])->name('password.request');
    Route::post('/forgot-password', [\App\Http\Controllers\ForgotPasswordController::class, 'sendReset'])->name('password.email');
    Route::get('/reset-password/{token}', [\App\Http\Controllers\ForgotPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [\App\Http\Controllers\ForgotPasswordController::class, 'reset'])->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/change-password', [AuthController::class, 'showChangePassword'])->name('change-password');
    Route::post('/change-password', [AuthController::class, 'changePassword']);

    // ─── Dashboard ────────────────────────────────────────────────────────────
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ─── RPS ─────────────────────────────────────────────────────────────────
    Route::resource('rps', RpsController::class)->parameters(['rps' => 'rps']);
    Route::post('/rps/{rps}/submit', [RpsController::class, 'submit'])->name('rps.submit');
    Route::post('/rps/{rps}/review', [RpsController::class, 'review'])->name('rps.review')
        ->middleware('role:super_admin,admin_prodi');
    Route::post('/rps/{rps}/autosave', [RpsController::class, 'autosave'])->name('rps.autosave');
    Route::post('/rps/{rps}/duplicate', [RpsController::class, 'duplicate'])->name('rps.duplicate');

    // ─── Export ───────────────────────────────────────────────────────────────
    Route::get('/export/rps/{rps}/pdf', [ExportController::class, 'pdfRps'])->name('export.rps.pdf');
    Route::get('/export/rps/{rps}/word', [ExportController::class, 'wordRps'])->name('export.rps.word');
    Route::get('/export/rps/excel', [ExportController::class, 'excelRps'])->name('export.rps.excel')
        ->middleware('role:super_admin,admin_prodi');

    // ─── Digital Signature ────────────────────────────────────────────────────
    Route::get('/signature', [DigitalSignatureController::class, 'index'])->name('signature.index');
    Route::post('/signature', [DigitalSignatureController::class, 'store'])->name('signature.store');
    Route::delete('/signature', [DigitalSignatureController::class, 'destroy'])->name('signature.destroy');

    // ─── Notifications (all roles) ───────────────────────────────────────────
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::patch('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');
    Route::delete('/notifications/{notification}', [NotificationController::class, 'destroy'])->name('notifications.destroy');

    // ─── Attachments (all roles) ─────────────────────────────────────────────
    Route::get('/rps/{rps}/attachments', [AttachmentController::class, 'index'])->name('attachments.index');
    Route::post('/rps/{rps}/attachments', [AttachmentController::class, 'store'])->name('attachments.store');
    Route::get('/attachments/{attachment}/download', [AttachmentController::class, 'download'])->name('attachments.download');
    Route::delete('/attachments/{attachment}', [AttachmentController::class, 'destroy'])->name('attachments.destroy');

    // ─── Versions (all roles) ────────────────────────────────────────────────
    Route::get('/rps/{rps}/versions', [VersionController::class, 'index'])->name('versions.index');
    Route::post('/rps/{rps}/versions', [VersionController::class, 'store'])->name('versions.store');
    Route::post('/versions/{version}/restore', [VersionController::class, 'restore'])->name('versions.restore');

    // ─── AI Assistant (all roles) ────────────────────────────────────────────
    Route::get('/rps/{rps}/ai-assistant', [AiAssistantController::class, 'index'])->name('ai-assistant.index');
    Route::post('/rps/{rps}/ai-assistant', [AiAssistantController::class, 'generate'])->name('ai-assistant.generate');

    // ─── Approval History (all roles) ────────────────────────────────────────
    Route::get('/rps/{rps}/approval-history', [ApprovalController::class, 'history'])->name('approval.history');
    Route::post('/rps/{rps}/approve', [ApprovalController::class, 'approve'])->name('approval.approve')
        ->middleware('role:super_admin,admin_prodi');

    // ─── Admin Prodi + Super Admin ────────────────────────────────────────────
    Route::middleware('role:super_admin,admin_prodi')->group(function () {
        Route::resource('dosen', DosenController::class)->except('show');
        Route::resource('mahasiswa', MahasiswaController::class)->except('show');
        Route::resource('mata-kuliah', MataKuliahController::class)->except('show');
        Route::resource('kurikulum', KurikulumController::class)->except('show');

        // CPL/CPMK/SubCPMK
        Route::get('/cpl', [CplController::class, 'cplIndex'])->name('cpl.index');
        Route::post('/cpl', [CplController::class, 'cplStore'])->name('cpl.store');
        Route::put('/cpl/{cpl}', [CplController::class, 'cplUpdate'])->name('cpl.update');
        Route::delete('/cpl/{cpl}', [CplController::class, 'cplDestroy'])->name('cpl.destroy');

        Route::get('/cpmk', [CplController::class, 'cpmkIndex'])->name('cpmk.index');
        Route::post('/cpmk', [CplController::class, 'cpmkStore'])->name('cpmk.store');
        Route::delete('/cpmk/{cpmk}', [CplController::class, 'cpmkDestroy'])->name('cpmk.destroy');

        Route::post('/sub-cpmk', [CplController::class, 'subCpmkStore'])->name('sub-cpmk.store');
        Route::delete('/sub-cpmk/{subCpmk}', [CplController::class, 'subCpmkDestroy'])->name('sub-cpmk.destroy');

        // Import
        Route::get('/import', [ImportController::class, 'index'])->name('import.index');
        Route::post('/import/mahasiswa', [ImportController::class, 'importMahasiswa'])->name('import.mahasiswa');
        Route::post('/import/dosen', [ImportController::class, 'importDosen'])->name('import.dosen');
        Route::post('/import/mata-kuliah', [ImportController::class, 'importMataKuliah'])->name('import.mata-kuliah');
        Route::get('/import/template/{type}', [ImportController::class, 'downloadTemplate'])->name('import.template');
    });

    // ─── AJAX ─────────────────────────────────────────────────────────────────
    Route::get('/ajax/cpmk', [CplController::class, 'getCpmkByMk'])->name('ajax.cpmk');
    Route::get('/ajax/cpl', [CplController::class, 'getCplByProdi'])->name('ajax.cpl');
    Route::get('/ajax/notifications/count', fn() => response()->json(['count' => \App\Models\NotificationRps::where('user_id', auth()->id())->where('is_read', false)->count()]))->name('ajax.notifications.count');

    // ─── Super Admin only ─────────────────────────────────────────────────────
    Route::middleware('role:super_admin')->group(function () {
        Route::resource('prodi', ProdiController::class)->except('show');
        Route::resource('users', UserController::class)->except('show');

        // Permissions
        Route::get('/permissions', [PermissionController::class, 'index'])->name('permissions.index');
        Route::post('/permissions', [PermissionController::class, 'update'])->name('permissions.update');

        // Campus Settings
        Route::get('/settings/campus', [CampusSettingController::class, 'index'])->name('settings.campus');
        Route::put('/settings/campus', [CampusSettingController::class, 'update'])->name('settings.campus.update');

        // Backup
        Route::get('/backup', [BackupController::class, 'index'])->name('backup.index');
        Route::post('/backup', [BackupController::class, 'create'])->name('backup.create');
        Route::get('/backup/{backup}/download', [BackupController::class, 'download'])->name('backup.download');
        Route::delete('/backup/{backup}', [BackupController::class, 'destroy'])->name('backup.destroy');

        // Tahun Akademik
        Route::get('/academic-year', [AcademicYearController::class, 'index'])->name('academic-year.index');
        Route::post('/academic-year', [AcademicYearController::class, 'store'])->name('academic-year.store');
        Route::patch('/academic-year/{academicYear}/set-aktif', [AcademicYearController::class, 'setAktif'])->name('academic-year.set-aktif');
        Route::delete('/academic-year/{academicYear}', [AcademicYearController::class, 'destroy'])->name('academic-year.destroy');

        // Approval Steps
        Route::get('/approval/steps', [ApprovalController::class, 'steps'])->name('approval.steps');
        Route::post('/approval/steps', [ApprovalController::class, 'storeStep'])->name('approval.steps.store');
        Route::delete('/approval/steps/{step}', [ApprovalController::class, 'destroyStep'])->name('approval.steps.destroy');

        // Analytics
        Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics.index');

        // Security Logs
        Route::get('/security-logs', [SecurityLogController::class, 'index'])->name('security-logs.index');

        // Activity Timeline
        Route::get('/activity-timeline', [SecurityLogController::class, 'timeline'])->name('activity-timeline.index');

        // Maintenance
        Route::get('/maintenance/settings', [MaintenanceController::class, 'index'])->name('maintenance.settings');
        Route::put('/maintenance/settings', [MaintenanceController::class, 'update'])->name('maintenance.settings.update');

        // Announcements
        Route::get('/announcements', [AnnouncementController::class, 'index'])->name('announcements.index');
        Route::get('/announcements/create', [AnnouncementController::class, 'create'])->name('announcements.create');
        Route::post('/announcements', [AnnouncementController::class, 'store'])->name('announcements.store');
        Route::delete('/announcements/{announcement}', [AnnouncementController::class, 'destroy'])->name('announcements.destroy');
        Route::patch('/announcements/{announcement}/pin', [AnnouncementController::class, 'pin'])->name('announcements.pin');

        // Theme
        Route::get('/theme', [ThemeController::class, 'index'])->name('theme.index');
        Route::put('/theme', [ThemeController::class, 'update'])->name('theme.update');
        Route::post('/theme/reset', [ThemeController::class, 'reset'])->name('theme.reset');

        // SIAKAD
        Route::get('/siakad', [SiakadController::class, 'index'])->name('siakad.index');
        Route::post('/siakad/settings', [SiakadController::class, 'storeSetting'])->name('siakad.settings.store');
        Route::post('/siakad/sync/{setting}', [SiakadController::class, 'sync'])->name('siakad.sync');
        Route::delete('/siakad/settings/{setting}', [SiakadController::class, 'destroySetting'])->name('siakad.settings.destroy');

        // API Tokens
        Route::get('/api-tokens', [ApiTokenController::class, 'index'])->name('api-tokens.index');
        Route::post('/api-tokens', [ApiTokenController::class, 'store'])->name('api-tokens.store');
        Route::delete('/api-tokens/{apiToken}', [ApiTokenController::class, 'destroy'])->name('api-tokens.destroy');

        // Reminders
        Route::get('/reminders', [ReminderController::class, 'index'])->name('reminders.index');
        Route::post('/reminders', [ReminderController::class, 'store'])->name('reminders.store');
        Route::delete('/reminders/{reminder}', [ReminderController::class, 'destroy'])->name('reminders.destroy');

        // Plagiarism Checker
        Route::get('/plagiarism', [PlagiarismController::class, 'index'])->name('plagiarism.index');
        Route::post('/plagiarism/check', [PlagiarismController::class, 'check'])->name('plagiarism.check');
    });

    // ─── Archive (admin_prodi + super_admin) ──────────────────────────────────
    Route::middleware('role:super_admin,admin_prodi')->group(function () {
        Route::get('/rps-arsip', [RpsArchiveController::class, 'index'])->name('rps.archive');
        Route::post('/rps/{rps}/archive', [RpsArchiveController::class, 'archive'])->name('rps.archive.do');
        Route::post('/rps/{rps}/restore', [RpsArchiveController::class, 'restore'])->name('rps.restore');
    });

    // ─── Review Comments ──────────────────────────────────────────────────────
    Route::post('/rps/{rps}/comments', [ReviewCommentController::class, 'store'])->name('rps.comments.store')
        ->middleware('role:super_admin,admin_prodi');
    Route::patch('/comments/{comment}/resolve', [ReviewCommentController::class, 'resolve'])->name('rps.comments.resolve')
        ->middleware('role:super_admin,admin_prodi');
    Route::delete('/comments/{comment}', [ReviewCommentController::class, 'destroy'])->name('rps.comments.destroy');
});
