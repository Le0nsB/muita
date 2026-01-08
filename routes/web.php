<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BrokerController;
use App\Http\Controllers\AnalystController;
use App\Http\Controllers\InspectorController;

use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
    Route::post('/admin', [AdminController::class, 'store'])->name('admin.store');
    Route::get('/admin/edit/{id}', [AdminController::class, 'edit'])->name('admin.edit');
    Route::put('/admin/{id}', [AdminController::class, 'update'])->name('admin.update');
    Route::delete('/admin/{id}', [AdminController::class, 'destroy'])->name('admin.delete');
    Route::get('/admin/audit-logs', [AdminController::class, 'auditLogs'])->name('admin.audit');
});

Route::middleware(['auth', 'role:broker'])->group(function () {
    Route::get('/broker', [BrokerController::class, 'index'])->name('broker.index');
    Route::get('/broker/cases', [BrokerController::class, 'index'])->name('broker.cases');
    Route::post('/broker/document', [BrokerController::class, 'store'])->name('broker.document.store');
});

Route::middleware(['auth', 'role:analyst'])->group(function () {
    Route::get('/analyst/cases', [AnalystController::class, 'index'])->name('analyst.cases');
    Route::post('/analyst/risk/all', [AnalystController::class, 'runAllRisk'])->name('analyst.risk.all');
    Route::post('/analyst/risk/{id}', [AnalystController::class, 'runRisk'])->name('analyst.risk');
    Route::post('/analyst/inspection/{id}', [AnalystController::class, 'createInspection'])->name('analyst.inspection.create');
    Route::post('/analyst/fix-orphaned', [AnalystController::class, 'fixOrphanedCases'])->name('analyst.fix.orphaned');
});

Route::middleware(['auth', 'role:inspector'])->group(function () {
    Route::get('/inspector', [InspectorController::class, 'index']);
    Route::get('/inspector/case/{case}', [InspectorController::class, 'show']);
    Route::post('/inspector/decision/{id}', [InspectorController::class, 'decision']);
});

require __DIR__.'/auth.php';
