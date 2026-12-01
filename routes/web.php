
<?php

use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\MunicipalityController as AdminMunicipalityController;
use App\Http\Controllers\Admin\OrganizationController as AdminOrganizationController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\UserAccountStatusController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\VolunteerProfileController as AdminVolunteerProfileController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\Municipality\DashboardController as MunicipalityDashboardController;
use App\Http\Controllers\Municipality\ReportController as MunicipalityReportController;
use App\Http\Controllers\Organization\ApplicationController as OrganizationApplicationController;
use App\Http\Controllers\Organization\CampaignController as OrganizationCampaignController;
use App\Http\Controllers\Organization\DashboardController as OrganizationDashboardController;
use App\Http\Controllers\Organization\MemberController as OrganizationMemberController;
use App\Http\Controllers\Organization\ProfileController as OrganizationProfileController;
use App\Http\Controllers\Organization\TaskAssignmentController as OrganizationTaskAssignmentController;
use App\Http\Controllers\Organization\VolunteerTaskController as OrganizationVolunteerTaskController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserProfileController;
use App\Http\Controllers\Volunteer\ProfileController as VolunteerProfileController;
use App\Http\Controllers\Volunteer\TaskAssignmentController as VolunteerTaskAssignmentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::view('/about', 'about')->name('about');
Route::view('/how-it-works', 'how-it-works')->name('how-it-works');

Route::post('/locale', LocaleController::class)->name('locale.update');

Route::get('/raportet', [ReportController::class, 'index'])->name('reports.index');
Route::get('/raporto', [ReportController::class, 'create'])->name('reports.create');
Route::post('/raportet', [ReportController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('reports.store');
Route::get('/raportet/{report}', [ReportController::class, 'show'])
    ->whereNumber('report')
    ->name('reports.show');

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('register.store');

    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->middleware('throttle:login')
        ->name('login.store');

    Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])
        ->name('password.request');
    Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('password.email');

    Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])
        ->name('password.reset');
    Route::post('/reset-password', [NewPasswordController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('password.update');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/email/verify', [EmailVerificationController::class, 'notice'])
        ->name('verification.notice');
    Route::post('/email/verify', [EmailVerificationController::class, 'verifyCode'])
        ->middleware('throttle:6,1')
        ->name('verification.code.verify');
    Route::get('/email/verify/{id}/{hash}', [EmailVerificationController::class, 'verify'])
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');
    Route::post('/email/verification-notification', [EmailVerificationController::class, 'resend'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

    Route::get('/profile', [UserProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [UserProfileController::class, 'update'])
        ->middleware('throttle:6,1')
        ->name('profile.update');
    Route::patch('/profile/password', [UserProfileController::class, 'updatePassword'])
        ->name('profile.password.update');
    Route::put('/profile/notifications', [UserProfileController::class, 'updateNotifications'])
        ->name('profile.notifications.update');
});

Route::get('/dashboard', DashboardController::class)
    ->middleware(['auth', 'active', 'verified'])
    ->name('dashboard');

Route::middleware(['auth', 'active', 'verified', 'role:super_admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', AdminDashboardController::class)->name('dashboard');
        Route::get('/municipalities', [AdminMunicipalityController::class, 'index'])->name('municipalities.index');
        Route::post('/municipalities', [AdminMunicipalityController::class, 'store'])->name('municipalities.store');
        Route::get('/organizations', [AdminOrganizationController::class, 'index'])->name('organizations.index');
        Route::get('/organizations/{organization}', [AdminOrganizationController::class, 'show'])->name('organizations.show');
        Route::patch('/organizations/{organization}/status', [AdminOrganizationController::class, 'updateStatus'])
            ->name('organizations.status.update');
        Route::get('/volunteers', [AdminVolunteerProfileController::class, 'index'])->name('volunteers.index');
        Route::get('/volunteers/{volunteerProfile}', [AdminVolunteerProfileController::class, 'show'])->name('volunteers.show');
        Route::patch('/volunteers/{volunteerProfile}/status', [AdminVolunteerProfileController::class, 'updateStatus'])
            ->name('volunteers.status.update');

        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::get('/users/{user}', [AdminUserController::class, 'show'])->name('users.show');
        Route::patch('/users/{user}/role', [AdminUserController::class, 'updateRole'])->name('users.role.update');
        Route::patch('/users/{user}/suspend', [UserAccountStatusController::class, 'suspend'])->name('users.suspend');
        Route::patch('/users/{user}/reactivate', [UserAccountStatusController::class, 'reactivate'])->name('users.reactivate');

        Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');
        Route::patch('/reports/{report}', [AdminReportController::class, 'update'])
            ->whereNumber('report')
            ->name('reports.update');

        Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');
    });

Route::middleware(['auth', 'active', 'verified'])
    ->prefix('organizations')
    ->name('organizations.')
    ->scopeBindings()
    ->group(function () {
        Route::get('/', [OrganizationApplicationController::class, 'index'])->name('index');
        Route::get('/apply', [OrganizationApplicationController::class, 'create'])->name('apply');
        Route::post('/', [OrganizationApplicationController::class, 'store'])
            ->middleware('throttle:6,1')
            ->name('store');

        Route::get('/{organization}/dashboard', [OrganizationDashboardController::class, 'show'])->name('dashboard');
        Route::get('/{organization}/profile/edit', [OrganizationProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/{organization}/profile', [OrganizationProfileController::class, 'update'])->name('profile.update');
        Route::get('/{organization}/members', [OrganizationMemberController::class, 'index'])->name('members.index');
        Route::post('/{organization}/members', [OrganizationMemberController::class, 'store'])->name('members.store');
        Route::patch('/{organization}/members/{membership}', [OrganizationMemberController::class, 'update'])
            ->name('members.update');
        Route::get('/{organization}/campaigns', [OrganizationCampaignController::class, 'index'])->name('campaigns.index');
        Route::get('/{organization}/campaigns/create', [OrganizationCampaignController::class, 'create'])->name('campaigns.create');
        Route::post('/{organization}/campaigns', [OrganizationCampaignController::class, 'store'])->name('campaigns.store');
        Route::get('/{organization}/campaigns/{campaign}', [OrganizationCampaignController::class, 'show'])
            ->name('campaigns.show');
        Route::post('/{organization}/campaigns/{campaign}/tasks', [OrganizationVolunteerTaskController::class, 'store'])
            ->name('campaigns.tasks.store');
        Route::get('/{organization}/campaigns/{campaign}/tasks/{task}', [OrganizationVolunteerTaskController::class, 'show'])
            ->name('campaigns.tasks.show');
        Route::patch('/{organization}/campaigns/{campaign}/tasks/{task}/status', [OrganizationVolunteerTaskController::class, 'updateStatus'])
            ->name('campaigns.tasks.status.update');
        Route::post('/{organization}/campaigns/{campaign}/tasks/{task}/assignments', [OrganizationTaskAssignmentController::class, 'store'])
            ->name('campaigns.tasks.assignments.store');
        Route::patch('/{organization}/campaigns/{campaign}/tasks/{task}/assignments/{assignment}/hours', [OrganizationTaskAssignmentController::class, 'reviewHours'])
            ->name('campaigns.tasks.assignments.hours.review');
    });

Route::middleware(['auth', 'active', 'verified'])
    ->prefix('volunteer')
    ->name('volunteer.')
    ->group(function () {
        Route::get('/profile', [VolunteerProfileController::class, 'edit'])->name('profile');
        Route::post('/profile', [VolunteerProfileController::class, 'store'])
            ->middleware('throttle:6,1')
            ->name('profile.store');
        Route::put('/profile', [VolunteerProfileController::class, 'update'])->name('profile.update');
        Route::get('/assignments', [VolunteerTaskAssignmentController::class, 'index'])->name('assignments.index');
        Route::patch('/assignments/{assignment}/response', [VolunteerTaskAssignmentController::class, 'respond'])
            ->whereNumber('assignment')
            ->name('assignments.response');
        Route::post('/assignments/{assignment}/hours', [VolunteerTaskAssignmentController::class, 'submitHours'])
            ->whereNumber('assignment')
            ->name('assignments.hours');
    });

Route::middleware(['auth', 'active', 'verified', 'role:municipality_admin'])
    ->prefix('municipality')
    ->name('municipality.')
    ->group(function () {
        Route::get('/', MunicipalityDashboardController::class)->name('dashboard');
        Route::patch('/reports/{report}/status', [MunicipalityReportController::class, 'updateStatus'])
            ->whereNumber('report')
            ->name('reports.status.update');
    });
