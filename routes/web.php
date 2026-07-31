<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FacedController;
use App\Http\Controllers\AicsController;
use App\Http\Controllers\SeniorController;
use App\Http\Controllers\SoloParentController;
use App\Http\Controllers\EccdController;
use App\Http\Controllers\PwdController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\MapController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\ProgramBeneficiaryController;
use App\Http\Controllers\BeneficiaryWorkspaceController;
use App\Http\Controllers\EnrollmentStrategyController;

// Auth
Route::get('/', fn() => redirect()->route('login'));
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // FACED
    Route::get('/faced', [FacedController::class, 'index'])->name('faced.index');
    Route::get('/faced/create', [FacedController::class, 'create'])->name('faced.create');
    Route::post('/faced', [FacedController::class, 'store'])->name('faced.store');
    Route::get('/faced/{id}', [FacedController::class, 'show'])->name('faced.show');
    Route::get('/faced/{id}/edit', [FacedController::class, 'edit'])->name('faced.edit');
    Route::put('/faced/{id}', [FacedController::class, 'update'])->name('faced.update');
    Route::delete('/faced/{id}', [FacedController::class, 'destroy'])->name('faced.destroy');

    // AICS
    Route::get('/aics/logbook', [AicsController::class, 'logbook'])->name('aics.logbook');
    Route::get('/aics', [AicsController::class, 'index'])->name('aics.index');
    Route::get('/aics/create', [AicsController::class, 'create'])->name('aics.create');
    Route::post('/aics', [AicsController::class, 'store'])->name('aics.store');
    Route::get('/aics/{id}/new-application', [AicsController::class, 'createExisting'])->name('aics.createExisting');
    Route::post('/aics/{id}/store-existing', [AicsController::class, 'storeExisting'])->name('aics.storeExisting');
    Route::get('/aics/{id}', [AicsController::class, 'show'])->name('aics.show');
    Route::get('/aics/{id}/process', [AicsController::class, 'process'])->name('aics.process');
    Route::get('/aics/{id}/view-form', [AicsController::class, 'viewForm'])->name('aics.viewForm');
    Route::get('/aics/{id}/edit', [AicsController::class, 'edit'])->name('aics.edit');
    Route::put('/aics/{id}/status', [AicsController::class, 'updateStatus'])->name('aics.updateStatus');
    Route::put('/aics/{id}', [AicsController::class, 'update'])->name('aics.update');
    Route::put('/aics/{id}/fix-amount', [AicsController::class, 'fixAmount'])->name('aics.fixAmount');
    Route::delete('/aics/{id}', [AicsController::class, 'destroy'])->name('aics.destroy');

    // Senior
    Route::get('/senior/search', [SeniorController::class, 'searchApi'])->name('senior.searchApi');
    Route::get('/senior/trash', [SeniorController::class, 'trash'])->name('senior.trash');
    Route::get('/senior/trash/{id}', [SeniorController::class, 'trashShow'])->name('senior.trashShow');
    Route::get('/senior', [SeniorController::class, 'index'])->name('senior.index');
    Route::get('/senior/create', [SeniorController::class, 'create'])->name('senior.create');
    Route::post('/senior', [SeniorController::class, 'store'])->name('senior.store');
    Route::get('/senior/{id}', [SeniorController::class, 'show'])->name('senior.show');
    Route::get('/senior/{id}/edit', [SeniorController::class, 'edit'])->name('senior.edit');
    Route::put('/senior/{id}', [SeniorController::class, 'update'])->name('senior.update');
    Route::put('/senior/{id}/restore', [SeniorController::class, 'restore'])->name('senior.restore');
    Route::delete('/senior/{id}', [SeniorController::class, 'destroy'])->name('senior.destroy');
    Route::post('/senior/{id}/renew', [SeniorController::class, 'renew'])->name('senior.renew');

    // Solo Parent
    Route::get('/solo-parent', [SoloParentController::class, 'index'])->name('solo-parent.index');
    Route::get('/solo-parent/create', [SoloParentController::class, 'create'])->name('solo-parent.create');
    Route::post('/solo-parent', [SoloParentController::class, 'store'])->name('solo-parent.store');
    Route::get('/solo-parent/{id}', [SoloParentController::class, 'show'])->name('solo-parent.show');
    Route::get('/solo-parent/{id}/edit', [SoloParentController::class, 'edit'])->name('solo-parent.edit');
    Route::put('/solo-parent/{id}', [SoloParentController::class, 'update'])->name('solo-parent.update');
    Route::delete('/solo-parent/{id}', [SoloParentController::class, 'destroy'])->name('solo-parent.destroy');

    // ECCD
    Route::get('/eccd', [EccdController::class, 'index'])->name('eccd.index');
    Route::get('/eccd/create', [EccdController::class, 'create'])->name('eccd.create');
    Route::post('/eccd', [EccdController::class, 'store'])->name('eccd.store');
    Route::get('/eccd/{id}', [EccdController::class, 'show'])->name('eccd.show');
    Route::get('/eccd/{id}/edit', [EccdController::class, 'edit'])->name('eccd.edit');
    Route::put('/eccd/{id}', [EccdController::class, 'update'])->name('eccd.update');
    Route::delete('/eccd/{id}', [EccdController::class, 'destroy'])->name('eccd.destroy');

    // PWD
    Route::get('/pwd', [PwdController::class, 'index'])->name('pwd.index');
    Route::get('/pwd/create', [PwdController::class, 'create'])->name('pwd.create');
    Route::post('/pwd', [PwdController::class, 'store'])->name('pwd.store');
    Route::get('/pwd/{id}', [PwdController::class, 'show'])->name('pwd.show');
    Route::get('/pwd/{id}/edit', [PwdController::class, 'edit'])->name('pwd.edit');
    Route::put('/pwd/{id}', [PwdController::class, 'update'])->name('pwd.update');
    Route::delete('/pwd/{id}', [PwdController::class, 'destroy'])->name('pwd.destroy');

    // Users (Admin)
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
    Route::put('/users/{id}/reactivate', [UserController::class, 'reactivate'])->name('users.reactivate');
    Route::get('/users/{id}/activity-logs', [UserController::class, 'activityLogs'])->name('users.activityLogs');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');
    Route::delete('/users/{id}/delete', [UserController::class, 'forceDelete'])->name('users.delete');

    // Interactive Map & Evacuation Sites
    Route::get('/map', [MapController::class, 'index'])->name('map.index');
    Route::get('/map/search', [MapController::class, 'search'])->name('map.search');
    Route::post('/map/evacuation-sites', [MapController::class, 'storeEvacuationSite'])->name('map.evacuation.store');
    Route::put('/map/evacuation-sites/{id}', [MapController::class, 'updateEvacuationSite'])->name('map.evacuation.update');
    Route::get('/map/barangay/{name}', [MapController::class, 'barangayInfo'])->name('map.barangay');
    Route::get('/map/family/{id}', [MapController::class, 'familyInfo'])->name('map.family');
    Route::delete('/map/evacuation-sites/{id}', [MapController::class, 'destroyEvacuationSite'])->name('map.evacuation.destroy');

    // Programs & Events
    Route::prefix('programs')->name('programs.')->group(function () {
        Route::get('/',                [ProgramController::class, 'index'])->name('index');
        Route::get('/create',          [ProgramController::class, 'create'])->name('create');
        Route::post('/',               [ProgramController::class, 'store'])->name('store');
        Route::get('/{program}',       [ProgramController::class, 'show'])->name('show');
        Route::get('/{program}/edit',  [ProgramController::class, 'edit'])->name('edit');
        Route::put('/{program}',       [ProgramController::class, 'update'])->name('update');
        Route::delete('/{program}',    [ProgramController::class, 'destroy'])->name('destroy');

        // Beneficiary management
        Route::get('/{program}/beneficiaries/search',  [ProgramBeneficiaryController::class, 'search'])->name('beneficiaries.search');
        Route::post('/{program}/beneficiaries',        [ProgramBeneficiaryController::class, 'store'])->name('beneficiaries.store');
        Route::put('/{program}/beneficiaries/{beneficiary}/claim', [ProgramBeneficiaryController::class, 'processClaim'])->name('beneficiaries.claim');
        Route::delete('/{program}/beneficiaries/{beneficiary}',    [ProgramBeneficiaryController::class, 'destroy'])->name('beneficiaries.destroy');
        Route::get('/{program}/beneficiaries/export',  [ProgramBeneficiaryController::class, 'export'])->name('beneficiaries.export');

        // Beneficiary Selection Workspace
        Route::get('/{program}/workspace',                    [BeneficiaryWorkspaceController::class, 'index'])->name('workspace');
        Route::get('/{program}/workspace/barangays',          [BeneficiaryWorkspaceController::class, 'barangays'])->name('workspace.barangays');
        Route::get('/{program}/workspace/search',             [BeneficiaryWorkspaceController::class, 'search'])->name('workspace.search');
        Route::get('/{program}/workspace/family/{family}',    [BeneficiaryWorkspaceController::class, 'familyMembers'])->name('workspace.family');
        Route::post('/{program}/workspace/enroll',            [BeneficiaryWorkspaceController::class, 'bulkEnroll'])->name('workspace.enroll');

        // Enrollment Strategy Engine
        Route::get('/{program}/workspace/strategies',                         [EnrollmentStrategyController::class, 'strategies'])->name('workspace.strategies');
        Route::post('/{program}/workspace/draft',                            [EnrollmentStrategyController::class, 'createDraft'])->name('workspace.draft.create');
        Route::put('/{program}/workspace/draft/{draft}',                     [EnrollmentStrategyController::class, 'updateDraft'])->name('workspace.draft.update');
        Route::post('/{program}/workspace/draft/{draft}/exempt',             [EnrollmentStrategyController::class, 'addExemption'])->name('workspace.draft.exempt');
        Route::delete('/{program}/workspace/draft/{draft}/exempt',           [EnrollmentStrategyController::class, 'removeExemption'])->name('workspace.draft.unexempt');
        Route::get('/{program}/workspace/draft/{draft}/preview',             [EnrollmentStrategyController::class, 'previewDraft'])->name('workspace.draft.preview');
        Route::post('/{program}/workspace/draft/{draft}/commit',             [EnrollmentStrategyController::class, 'commitDraft'])->name('workspace.draft.commit');
        Route::delete('/{program}/workspace/draft/{draft}',                  [EnrollmentStrategyController::class, 'cancelDraft'])->name('workspace.draft.cancel');
    });
});
