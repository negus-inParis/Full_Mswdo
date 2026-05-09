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
});
