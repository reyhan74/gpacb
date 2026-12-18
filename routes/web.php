<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\CandidateAdminController;
use App\Http\Controllers\CandidateTopicAdminController;
use App\Http\Controllers\CandidatePortalController;
use App\Http\Controllers\CandidateRegistrationController;
use App\Http\Controllers\ContentController;
use App\Http\Controllers\FeaturedActivityController;
use App\Http\Controllers\KtaCustomizerController;
use App\Http\Controllers\ManagementController;
use App\Http\Controllers\MemberAdminController;
use App\Http\Controllers\MemberPortalController;
use App\Http\Controllers\OnboardingController;
use App\Http\Controllers\PublicSiteController;
use App\Http\Controllers\RoleManagementController;
use App\Http\Controllers\SiteSettingsController;
use App\Http\Controllers\WebLogController;
use App\Http\Controllers\TwibbonController;
use App\Http\Controllers\TwibbonCampaignAdminController;
use Illuminate\Support\Facades\Route;

// --- HALAMAN PUBLIK & CEK NIA ---
Route::get('/', [PublicSiteController::class, 'home'])->name('home');
Route::get('/cek-nia', [PublicSiteController::class, 'checkNia'])->name('public.check-nia');
Route::get('/pendaftaran-calon-anggota', [CandidateRegistrationController::class, 'create'])->name('public.candidates.create');
Route::post('/pendaftaran-calon-anggota', [CandidateRegistrationController::class, 'store'])->name('public.candidates.store');
Route::get('/pendaftaran-calon-anggota/status', [CandidateRegistrationController::class, 'status'])->name('public.candidates.status');
Route::get('/form-nia', [CandidateRegistrationController::class, 'niaForm'])->name('public.candidates.nia-form');
Route::post('/form-nia', [CandidateRegistrationController::class, 'storeDirectNia'])->name('public.candidates.nia-store');
Route::patch('/form-nia', [CandidateRegistrationController::class, 'updateNia'])->name('public.candidates.nia-update');
Route::get('/app-logo', [SiteSettingsController::class, 'logo'])->name('app.logo');
Route::get('/kegiatan', [PublicSiteController::class, 'articles'])->name('public.articles');
Route::get('/kegiatan/{slug}', [PublicSiteController::class, 'showArticle'])->name('public.article.show');
Route::get('/twibbon', [TwibbonController::class, 'index'])->name('twibbon.index');
Route::post('/twibbon/{twibbon:slug}/access', [TwibbonController::class, 'access'])->middleware('throttle:10,1')->name('twibbon.access');
Route::post('/twibbon/{twibbon:slug}/compose', [TwibbonController::class, 'compose'])->middleware('throttle:10,1')->name('twibbon.compose');
Route::get('/twibbon/{twibbon:slug}/gallery', [TwibbonController::class, 'gallery'])->name('twibbon.gallery');
Route::get('/twibbon/{twibbon:slug}/download/{submission}', [TwibbonController::class, 'download'])->name('twibbon.download');
Route::get('/twibbon/{twibbon:slug}', [TwibbonController::class, 'show'])->name('twibbon.show');
Route::post('/twibbon/{twibbon:slug}/support', [TwibbonController::class, 'support'])->middleware('throttle:20,1')->name('twibbon.support');

// --- AUTENTIKASI ---
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->name('login.store');
});

// --- AREA LOGIN (AUTH) ---
Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
    Route::post('/onboarding/next', [OnboardingController::class, 'next'])->name('onboarding.next');

    // Portal Khusus Calon Anggota
    Route::prefix('candidate')->name('candidate.')->middleware('role:calon')->group(function (): void {
        Route::get('/dashboard', [CandidatePortalController::class, 'dashboard'])->name('dashboard');
        Route::get('/nia-form', [CandidatePortalController::class, 'niaForm'])->name('nia-form');
        Route::patch('/nia-data', [CandidatePortalController::class, 'updateNiaData'])->name('nia-data');
        Route::get('/profile', [CandidatePortalController::class, 'profile'])->name('profile');
        Route::put('/profile', [CandidatePortalController::class, 'updateProfile'])->name('profile.update');
        Route::get('/weekly-log', [CandidatePortalController::class, 'weeklyLog'])->name('weekly-log');
        Route::post('/weekly-log', [CandidatePortalController::class, 'storeLog'])->name('weekly-log.store');
        Route::get('/agenda', [CandidatePortalController::class, 'agenda'])->name('agenda');
    });

    // Rute bersama untuk ganti password (semua role yang login)
    Route::get('/change-password', [MemberPortalController::class, 'changePasswordForm'])->name('member.password.change');
    Route::post('/change-password', [MemberPortalController::class, 'updatePassword'])->name('member.password.update');
    Route::get('/member/change-password', [MemberPortalController::class, 'changePasswordForm']);
    Route::post('/member/change-password', [MemberPortalController::class, 'updatePassword']);

    // Portal Mandiri Anggota
    Route::prefix('member')->name('member.')->middleware('role:anggota,pembina,pelatih')->group(function (): void {
        Route::get('/dashboard', [MemberPortalController::class, 'dashboard'])->name('dashboard');
        Route::get('/kta', [MemberPortalController::class, 'previewKta'])->name('kta.preview');
        Route::get('/kta-download', [MemberPortalController::class, 'downloadKta'])->name('kta.download');
        Route::get('/profile', [MemberPortalController::class, 'editProfile'])->name('profile');
        Route::put('/profile', [MemberPortalController::class, 'updateProfile'])->name('profile.update');
        Route::get('/contents', [ContentController::class, 'memberIndex'])->name('contents.index');
        Route::get('/contents/create', [ContentController::class, 'memberCreate'])->name('contents.create');
        Route::post('/contents', [ContentController::class, 'memberStore'])->name('contents.store');
    });

    // Panel Pengurus & Superadmin
    Route::prefix('manage')->name('manage.')->middleware('role:superadmin,admin,editor,pembina,pelatih,documentation')->group(function (): void {
        Route::get('/', [ManagementController::class, 'index'])->name('dashboard');

        // Calon Anggota: daftar -> pematerian -> Diklat Ruang -> Diklat SAR -> NIA
        Route::get('/candidates', [CandidateAdminController::class, 'index'])->middleware('permission:candidates.view')->name('candidates.index');
        Route::get('/candidates/{candidate}', [CandidateAdminController::class, 'show'])->name('candidates.show');
        Route::patch('/candidates/{candidate}/stage', [CandidateAdminController::class, 'stage'])->name('candidates.stage');
        Route::post('/candidates/{candidate}/send-data-notification', [CandidateAdminController::class, 'sendDataNotification'])->middleware('role:superadmin,admin')->name('candidates.send-data-notification');
        Route::patch('/candidates/{candidate}/reject', [CandidateAdminController::class, 'reject'])->name('candidates.reject');
        Route::patch('/candidates/{candidate}/issue-nia', [CandidateAdminController::class, 'issueNia'])->name('candidates.issue-nia');
        Route::patch('/candidates/{candidate}/nia-selection', [CandidateAdminController::class, 'niaSelection'])->middleware('role:superadmin,admin,documentation')->name('candidates.nia-selection');
        Route::post('/candidates/nia-selection', [CandidateAdminController::class, 'bulkNiaSelection'])->middleware('role:superadmin,admin,documentation')->name('candidates.nia-selection.bulk');
        Route::post('/candidates/nia-issue', [CandidateAdminController::class, 'bulkIssueNia'])->middleware('role:superadmin')->name('candidates.nia-issue.bulk');
        Route::patch('/candidates/{candidate}/approve-nia', [CandidateAdminController::class, 'approveNia'])->middleware('role:superadmin')->name('candidates.approve-nia');
        Route::patch('/candidates/{candidate}/cancel-nia', [CandidateAdminController::class, 'cancelNia'])->middleware('role:superadmin')->name('candidates.cancel-nia');
        Route::delete('/candidates/{candidate}', [CandidateAdminController::class, 'destroy'])->middleware('role:superadmin')->name('candidates.destroy');
        Route::get('/candidates/{candidate}/nia-form', [CandidateAdminController::class, 'niaForm'])->name('candidates.nia-form');
        Route::patch('/candidates/{candidate}/nia-data', [CandidateAdminController::class, 'updateNiaData'])->name('candidates.nia-data');
        Route::get('/candidate-topics', [CandidateTopicAdminController::class, 'index'])->name('candidate-topics.index');
        Route::post('/candidate-topics', [CandidateTopicAdminController::class, 'store'])->name('candidate-topics.store');
        Route::delete('/candidate-topics/{topic}', [CandidateTopicAdminController::class, 'destroy'])->name('candidate-topics.destroy');

        // Manajemen Anggota & NIA
        Route::get('/members', [MemberAdminController::class, 'index'])->middleware('permission:members.view')->name('members.index');
        Route::get('/members/create', [MemberAdminController::class, 'create'])->name('members.create');
        Route::post('/members', [MemberAdminController::class, 'store'])->name('members.store');
        Route::get('/members/export-csv', [MemberAdminController::class, 'exportCsv'])->name('members.export-csv');
        Route::get('/members/export-photos', [MemberAdminController::class, 'exportPhotos'])->name('members.export-photos');
        Route::get('/members/{member}/edit', [MemberAdminController::class, 'edit'])->name('members.edit');
        Route::put('/members/{member}', [MemberAdminController::class, 'update'])->name('members.update');
        Route::delete('/members/{member}', [MemberAdminController::class, 'destroy'])->name('members.destroy');
        Route::post('/members/import-csv', [MemberAdminController::class, 'importCsv'])->name('members.import-csv');
        Route::get('/members/import-template', [MemberAdminController::class, 'downloadImportTemplate'])->name('members.import-template');
        Route::get('/members/{member}/kta', [MemberAdminController::class, 'previewKta'])->name('members.kta');
        Route::get('/members/{member}/kta-download', [MemberAdminController::class, 'downloadKta'])->name('members.kta.download');

        // CMS Konten Kegiatan & Artikel
        Route::get('/contents', [ContentController::class, 'index'])->name('contents.index');
        Route::get('/contents/create', [ContentController::class, 'create'])->name('contents.create');
        Route::post('/contents', [ContentController::class, 'store'])->name('contents.store');
        Route::get('/contents/{content}/edit', [ContentController::class, 'edit'])->name('contents.edit');
        Route::put('/contents/{content}', [ContentController::class, 'update'])->name('contents.update');
        Route::delete('/contents/{content}', [ContentController::class, 'destroy'])->name('contents.destroy');

        // Kegiatan unggulan halaman utama
        Route::resource('featured-activities', FeaturedActivityController::class)->except(['show'])->parameters(['featured-activities' => 'featuredActivity']);

        Route::prefix('twibbon')->middleware('role:superadmin')->name('twibbon.')->group(function (): void {
            Route::get('/', [TwibbonCampaignAdminController::class, 'index'])->name('index');
            Route::get('/create', [TwibbonCampaignAdminController::class, 'create'])->name('create');
            Route::post('/', [TwibbonCampaignAdminController::class, 'store'])->name('store');
            Route::get('/{twibbon}/edit', [TwibbonCampaignAdminController::class, 'edit'])->name('edit');
            Route::put('/{twibbon}', [TwibbonCampaignAdminController::class, 'update'])->name('update');
            Route::delete('/{twibbon}', [TwibbonCampaignAdminController::class, 'destroy'])->name('destroy');
            Route::patch('/{twibbon}/toggle', [TwibbonCampaignAdminController::class, 'toggle'])->name('toggle');
            Route::get('/{twibbon}/submissions', [TwibbonCampaignAdminController::class, 'submissions'])->name('submissions');
            Route::patch('/{twibbon}/submissions/{submission}', [TwibbonCampaignAdminController::class, 'moderate'])->name('moderate');
            Route::get('/{twibbon}/analytics', [TwibbonCampaignAdminController::class, 'analytics'])->name('analytics');
        });

        // Pengaturan Sistem & Superadmin
        Route::get('/web-logs', [WebLogController::class, 'index'])->middleware('role:superadmin')->name('web-logs.index');
        Route::get('/users', [ManagementController::class, 'users'])->middleware('role:superadmin,admin')->name('users');
        Route::put('/users/{user}/roles', [ManagementController::class, 'updateUserRoles'])->middleware('role:superadmin')->name('users.roles.update');
        Route::get('/roles', [RoleManagementController::class, 'index'])->middleware('role:superadmin')->name('roles.index');
        Route::post('/roles', [RoleManagementController::class, 'store'])->middleware('role:superadmin')->name('roles.store');
        Route::put('/roles/{role}', [RoleManagementController::class, 'update'])->middleware('role:superadmin')->name('roles.update');
        Route::patch('/roles/{role}/toggle', [RoleManagementController::class, 'toggle'])->middleware('role:superadmin')->name('roles.toggle');
        Route::delete('/roles/{role}', [RoleManagementController::class, 'destroy'])->middleware('role:superadmin')->name('roles.destroy');
        Route::get('/documentation-admin', [ManagementController::class, 'documentationAdmin'])->name('documentation-admin');
        Route::post('/documentation-admin', [ManagementController::class, 'updateDocumentationAdmin'])->name('documentation-admin.update');
        Route::patch('/contents/{content}/approve', [ContentController::class, 'approve'])->name('contents.approve');
        Route::get('/settings', [SiteSettingsController::class, 'edit'])->middleware('role:superadmin,admin')->name('settings.edit');
        Route::put('/settings', [SiteSettingsController::class, 'update'])->middleware('role:superadmin,admin')->name('settings.update');
        Route::post('/settings/test-email', [SiteSettingsController::class, 'testEmail'])->middleware('role:superadmin')->name('settings.test-email');
        Route::post('/settings/test-whatsapp', [SiteSettingsController::class, 'testWhatsapp'])->middleware('role:superadmin')->name('settings.test-whatsapp');
        Route::get('/kta-customizer', [KtaCustomizerController::class, 'index'])->name('kta-customizer.index');
        Route::put('/kta-customizer', [KtaCustomizerController::class, 'update'])->name('kta-customizer.update');
        Route::post('/kta-customizer/reset', [KtaCustomizerController::class, 'reset'])->name('kta-customizer.reset');
        Route::get('/backups', [BackupController::class, 'index'])->middleware('role:superadmin')->name('backups.index');
        Route::post('/backups/export', [BackupController::class, 'export'])->middleware('role:superadmin')->name('backups.export');
        Route::post('/backups/import', [BackupController::class, 'import'])->middleware('role:superadmin')->name('backups.import');
        Route::get('/backups/{filename}', [BackupController::class, 'download'])->where('filename', '[A-Za-z0-9._-]+')->middleware('role:superadmin')->name('backups.download');
    });
});
