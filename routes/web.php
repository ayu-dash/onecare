<?php

use App\Http\Controllers\Admin\ComplaintController as AdminComplaintController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\TechnicianController as AdminTechnicianController;
use App\Http\Controllers\Admin\TenantController as AdminTenantController;
use App\Http\Controllers\Admin\UnitController as AdminUnitController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\ProfileController;
use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->middleware('throttle:login')
        ->name('login.authenticate');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/', function (Request $request) {
        $role = Auth::user()->role ?? null;

        return match ($role) {
            'admin' => app(AdminDashboardController::class)->index(),
            'teknisi' => view('teknisi.dashboard', ['title' => 'Dashboard']),
            'tenant' => view('tenant.dashboard', ['title' => 'Dashboard']),
            default => abort(403),
        };
    })->name('dashboard');

    Route::get('/__dashboard/teknisi', fn () => redirect()->route('dashboard'))->name('teknisi.dashboard');
    Route::get('/__dashboard/tenant', fn () => redirect()->route('dashboard'))->name('tenant.dashboard');

    Route::get('/keluhan', function (Request $request) {
        $role = Auth::user()->role ?? null;

        return match ($role) {
            'admin' => app(AdminComplaintController::class)->index($request),
            'tenant' => view('tenant.keluhan', ['title' => 'Keluhan Saya']),
            default => abort(403),
        };
    })->name('keluhan.index');

    Route::get('/__keluhan/tenant', fn () => redirect()->route('keluhan.index'))->name('tenant.keluhan.index');

    Route::get('/keluhan/{complaint}', function (Request $request, string $complaint) {
        $role = Auth::user()->role ?? null;

        return match ($role) {
            'admin' => app(AdminComplaintController::class)->show(Complaint::withTrashed()->findOrFail($complaint)),
            'tenant' => view('tenant.keluhan-detail', ['title' => 'Detail Keluhan', 'id' => $complaint]),
            default => abort(403),
        };
    })->name('keluhan.show');

    Route::get('/__keluhan/tenant/{id}', fn ($id) => redirect()->route('keluhan.show', $id))->name('tenant.keluhan.show');

    Route::middleware('role:admin')->group(function () {
        Route::delete('/keluhan/{complaint}', [AdminComplaintController::class, 'destroy'])->name('keluhan.destroy');
        Route::post('/keluhan/{complaint}/assign', [AdminComplaintController::class, 'assign'])->name('keluhan.assign');
        Route::post('/keluhan/{complaint}/reject', [AdminComplaintController::class, 'reject'])->name('keluhan.reject');

        Route::get('/tenant', [AdminTenantController::class, 'index'])->name('tenant.index');
        Route::post('/tenant', [AdminTenantController::class, 'store'])->name('tenant.store');
        Route::get('/tenant/{tenant}', [AdminTenantController::class, 'show'])->name('tenant.show');
        Route::put('/tenant/{tenant}', [AdminTenantController::class, 'update'])->name('tenant.update');
        Route::delete('/tenant/{tenant}', [AdminTenantController::class, 'destroy'])->name('tenant.destroy');

        Route::get('/unit', [AdminUnitController::class, 'index'])->name('unit.index');
        Route::post('/unit', [AdminUnitController::class, 'store'])->name('unit.store');
        Route::put('/unit/{unit}', [AdminUnitController::class, 'update'])->name('unit.update');
        Route::delete('/unit/{unit}', [AdminUnitController::class, 'destroy'])->name('unit.destroy');

        Route::get('/teknisi', [AdminTechnicianController::class, 'index'])->name('teknisi.index');
        Route::post('/teknisi', [AdminTechnicianController::class, 'store'])->name('teknisi.store');
        Route::put('/teknisi/{technician}', [AdminTechnicianController::class, 'update'])->name('teknisi.update');
        Route::delete('/teknisi/{technician}', [AdminTechnicianController::class, 'destroy'])->name('teknisi.destroy');
    });

    Route::middleware('role:teknisi')->group(function () {
        Route::get('/tugas', fn () => view('teknisi.tugas', ['title' => 'Tugas Saya']))->name('teknisi.tugas.index');
        Route::get('/tugas/{id}', fn ($id) => view('teknisi.tugas-detail', ['title' => 'Detail Tugas', 'id' => $id]))->name('teknisi.tugas.show');
    });

    Route::get('/profile', function () {
        $user = Auth::user();

        return view('profile.index', [
            'title' => 'Profil',
            'user' => $user,
            'role' => $user->role,
        ]);
    })->middleware('role:admin,teknisi,tenant')->name('profile.index');

    Route::put('/profile', [ProfileController::class, 'update'])
        ->middleware('role:admin,teknisi,tenant')
        ->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])
        ->middleware('role:admin,teknisi,tenant')
        ->name('profile.password');
});
