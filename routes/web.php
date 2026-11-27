<?php

use App\Http\Controllers\Admin\ComplaintController as AdminComplaintController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\RbacController;
use App\Http\Controllers\Admin\TechnicianController as AdminTechnicianController;
use App\Http\Controllers\Admin\TenantController as AdminTenantController;
use App\Http\Controllers\Admin\UnitController as AdminUnitController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Teknisi\DashboardController as TeknisiDashboardController;
use App\Http\Controllers\Teknisi\TaskController as TeknisiTaskController;
use App\Http\Controllers\Tenant\ComplaintController as TenantComplaintController;
use App\Http\Controllers\Tenant\DashboardController as TenantDashboardController;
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
            'teknisi' => app(TeknisiDashboardController::class)->index($request),
            'tenant' => app(TenantDashboardController::class)->index($request),
            default => abort(403),
        };
    })->name('dashboard');

    Route::get('/__dashboard/teknisi', fn () => redirect()->route('dashboard'))->name('teknisi.dashboard');
    Route::get('/__dashboard/tenant', fn () => redirect()->route('dashboard'))->name('tenant.dashboard');

    Route::get('/keluhan', function (Request $request) {
        $user = $request->user();
        $role = $user->role ?? null;

        return match ($role) {
            'admin' => $user->can('complaints.manage')
                ? app(AdminComplaintController::class)->index($request)
                : abort(403),
            'tenant' => $user->can('complaints.view-own')
                ? app(TenantComplaintController::class)->index($request)
                : abort(403),
            default => abort(403),
        };
    })->name('keluhan.index');

    Route::get('/__keluhan/tenant', fn () => redirect()->route('keluhan.index'))->name('tenant.keluhan.index');

    Route::get('/keluhan/{complaint}', function (Request $request, string $complaint) {
        $user = $request->user();
        $role = $user->role ?? null;

        return match ($role) {
            'admin' => $user->can('complaints.manage')
                ? app(AdminComplaintController::class)->show(Complaint::withTrashed()->findOrFail($complaint))
                : abort(403),
            'tenant' => $user->can('complaints.view-own')
                ? app(TenantComplaintController::class)->show($request, Complaint::findOrFail($complaint))
                : abort(403),
            default => abort(403),
        };
    })->name('keluhan.show');

    Route::get('/__keluhan/tenant/{id}', fn ($id) => redirect()->route('keluhan.show', $id))->name('tenant.keluhan.show');

    Route::post('/keluhan', function (Request $request) {
        $user = $request->user();
        $role = $user->role ?? null;

        return match ($role) {
            'admin' => $user->can('complaints.create')
                ? app()->call([app(AdminComplaintController::class), 'store'])
                : abort(403),
            'tenant' => $user->can('complaints.create')
                ? app()->call([app(TenantComplaintController::class), 'store'])
                : abort(403),
            default => abort(403),
        };
    })->name('keluhan.store');

    Route::middleware('role:tenant')->group(function () {
        Route::put('/keluhan/{complaint}', [TenantComplaintController::class, 'update'])
            ->middleware('can:complaints.view-own')
            ->name('tenant.keluhan.update');
    });

    Route::delete('/keluhan/{complaint}', function (Request $request, string $complaint) {
        $user = $request->user();
        $role = $user->role ?? null;

        return match ($role) {
            'admin' => $user->can('complaints.manage')
                ? app(AdminComplaintController::class)->destroy(Complaint::withTrashed()->findOrFail($complaint))
                : abort(403),
            'tenant' => $user->can('complaints.view-own')
                ? app(TenantComplaintController::class)->destroy($request, Complaint::findOrFail($complaint))
                : abort(403),
            default => abort(403),
        };
    })->name('keluhan.destroy');

    Route::post('/keluhan/{complaint}/cancel', function (Request $request, string $complaint) {
        $user = $request->user();
        $role = $user->role ?? null;

        return match ($role) {
            'admin' => $user->can('complaints.manage')
                ? app(AdminComplaintController::class)->cancel($request, Complaint::findOrFail($complaint))
                : abort(403),
            'tenant' => $user->can('complaints.view-own')
                ? app(TenantComplaintController::class)->cancel($request, Complaint::findOrFail($complaint))
                : abort(403),
            default => abort(403),
        };
    })->name('keluhan.cancel');

    Route::middleware('role:admin')->group(function () {
        Route::middleware('can:complaints.manage')->group(function () {
            Route::post('/keluhan/{complaint}/assign', [AdminComplaintController::class, 'assign'])->name('keluhan.assign');
            Route::post('/keluhan/{complaint}/reject', [AdminComplaintController::class, 'reject'])->name('keluhan.reject');
        });

        Route::middleware('can:tenants.manage')->group(function () {
            Route::get('/tenant', [AdminTenantController::class, 'index'])->name('tenant.index');
            Route::post('/tenant', [AdminTenantController::class, 'store'])->name('tenant.store');
            Route::get('/tenant/{tenant}', [AdminTenantController::class, 'show'])->name('tenant.show');
            Route::put('/tenant/{tenant}', [AdminTenantController::class, 'update'])->name('tenant.update');
            Route::delete('/tenant/{tenant}', [AdminTenantController::class, 'destroy'])->name('tenant.destroy');
        });

        Route::middleware('can:units.manage')->group(function () {
            Route::get('/unit', [AdminUnitController::class, 'index'])->name('unit.index');
            Route::post('/unit', [AdminUnitController::class, 'store'])->name('unit.store');
            Route::put('/unit/{unit}', [AdminUnitController::class, 'update'])->name('unit.update');
            Route::delete('/unit/{unit}', [AdminUnitController::class, 'destroy'])->name('unit.destroy');
        });

        Route::middleware('can:technicians.manage')->group(function () {
            Route::get('/teknisi', [AdminTechnicianController::class, 'index'])->name('teknisi.index');
            Route::post('/teknisi', [AdminTechnicianController::class, 'store'])->name('teknisi.store');
            Route::put('/teknisi/{technician}', [AdminTechnicianController::class, 'update'])->name('teknisi.update');
            Route::delete('/teknisi/{technician}', [AdminTechnicianController::class, 'destroy'])->name('teknisi.destroy');
        });

        Route::middleware('can:rbac.manage')->group(function () {
            Route::get('/rbac', [RbacController::class, 'index'])->name('rbac.index');
            Route::put('/rbac/{role}', [RbacController::class, 'update'])->name('rbac.update');
        });
    });

    Route::middleware('role:teknisi')->group(function () {
        Route::middleware('can:tasks.view')->group(function () {
            Route::get('/tugas', [TeknisiTaskController::class, 'index'])->name('teknisi.tugas.index');
            Route::get('/tugas/{complaint}', [TeknisiTaskController::class, 'show'])->name('teknisi.tugas.show');
        });
        Route::put('/tugas/{complaint}/status', [TeknisiTaskController::class, 'updateStatus'])
            ->middleware('can:tasks.update-status')
            ->name('teknisi.tugas.status');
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

    Route::get('/notifications', [NotificationController::class, 'index'])
        ->name('notifications.index');
    Route::get('/notifications/{id}/read', [NotificationController::class, 'read'])
        ->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'readAll'])
        ->name('notifications.readAll');
});
