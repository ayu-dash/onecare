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
        $user = $request->user();

        if (! $user->can('dashboard.view')) {
            return redirect()->route('profile.index');
        }

        return match ($user->role ?? null) {
            'admin' => app(AdminDashboardController::class)->index(),
            'teknisi' => app(TeknisiDashboardController::class)->index($request),
            'tenant' => app(TenantDashboardController::class)->index($request),
            default => $user->can('complaints.view') || $user->can('tenants.view') || $user->can('units.view')
                ? app(AdminDashboardController::class)->index()
                : ($user->can('tasks.view')
                    ? app(TeknisiDashboardController::class)->index($request)
                    : ($user->can('complaints.view-own')
                        ? app(TenantDashboardController::class)->index($request)
                        : redirect()->route('profile.index'))),
        };
    })->name('dashboard');

    Route::get('/__dashboard/teknisi', fn () => redirect()->route('dashboard'))->name('teknisi.dashboard');
    Route::get('/__dashboard/tenant', fn () => redirect()->route('dashboard'))->name('tenant.dashboard');

    Route::get('/keluhan', function (Request $request) {
        $user = $request->user();

        if ($user->can('complaints.view')) {
            return app(AdminComplaintController::class)->index($request);
        }

        if ($user->can('complaints.view-own')) {
            return app(TenantComplaintController::class)->index($request);
        }

        if ($user->can('complaints.create')) {
            return redirect()->route('keluhan.create');
        }

        if ($user->can('complaints.update') || $user->can('complaints.delete')) {
            return app(AdminComplaintController::class)->index($request);
        }

        abort(403);
    })->name('keluhan.index');

    Route::get('/__keluhan/tenant', fn () => redirect()->route('keluhan.index'))->name('tenant.keluhan.index');

    Route::get('/keluhan/buat', [AdminComplaintController::class, 'create'])
        ->middleware('can:complaints.create')
        ->name('keluhan.create');

    Route::get('/keluhan/{complaint}', function (Request $request, string $complaint) {
        $user = $request->user();

        if ($user->can('complaints.view') || $user->can('complaints.update') || $user->can('complaints.delete')) {
            return app(AdminComplaintController::class)->show(Complaint::withTrashed()->findOrFail($complaint));
        }

        if ($user->can('complaints.view-own')) {
            return app(TenantComplaintController::class)->show($request, Complaint::findOrFail($complaint));
        }

        abort(403);
    })->name('keluhan.show');

    Route::get('/__keluhan/tenant/{id}', fn ($id) => redirect()->route('keluhan.show', $id))->name('tenant.keluhan.show');

    Route::post('/keluhan', function (Request $request) {
        $user = $request->user();

        if (! $user->can('complaints.create')) {
            abort(403);
        }

        if ($user->role === 'tenant') {
            return app()->call([app(TenantComplaintController::class), 'store']);
        }

        return app()->call([app(AdminComplaintController::class), 'store']);
    })->name('keluhan.store');

    Route::put('/keluhan/{complaint}', [TenantComplaintController::class, 'update'])
        ->middleware('can:complaints.view-own')
        ->name('tenant.keluhan.update');

    Route::delete('/keluhan/{complaint}', function (Request $request, string $complaint) {
        $user = $request->user();

        if ($user->can('complaints.delete')) {
            return app(AdminComplaintController::class)->destroy(Complaint::withTrashed()->findOrFail($complaint));
        }

        if ($user->can('complaints.view-own')) {
            return app(TenantComplaintController::class)->destroy($request, Complaint::findOrFail($complaint));
        }

        abort(403);
    })->name('keluhan.destroy');

    Route::post('/keluhan/{complaint}/cancel', function (Request $request, string $complaint) {
        $user = $request->user();

        if ($user->can('complaints.update')) {
            return app(AdminComplaintController::class)->cancel($request, Complaint::findOrFail($complaint));
        }

        if ($user->can('complaints.view-own')) {
            return app(TenantComplaintController::class)->cancel($request, Complaint::findOrFail($complaint));
        }

        abort(403);
    })->name('keluhan.cancel');

    Route::middleware('can:complaints.update')->group(function () {
        Route::post('/keluhan/{complaint}/assign', [AdminComplaintController::class, 'assign'])->name('keluhan.assign');
        Route::post('/keluhan/{complaint}/reject', [AdminComplaintController::class, 'reject'])->name('keluhan.reject');
    });

    Route::get('/tenant', [AdminTenantController::class, 'index'])->name('tenant.index');
    Route::get('/tenant/{tenant}', [AdminTenantController::class, 'show'])->name('tenant.show');
    Route::post('/tenant', [AdminTenantController::class, 'store'])->middleware('can:tenants.create')->name('tenant.store');
    Route::put('/tenant/{tenant}', [AdminTenantController::class, 'update'])->middleware('can:tenants.update')->name('tenant.update');
    Route::delete('/tenant/{tenant}', [AdminTenantController::class, 'destroy'])->middleware('can:tenants.delete')->name('tenant.destroy');

    Route::get('/unit', [AdminUnitController::class, 'index'])->name('unit.index');
    Route::post('/unit', [AdminUnitController::class, 'store'])->middleware('can:units.create')->name('unit.store');
    Route::put('/unit/{unit}', [AdminUnitController::class, 'update'])->middleware('can:units.update')->name('unit.update');
    Route::delete('/unit/{unit}', [AdminUnitController::class, 'destroy'])->middleware('can:units.delete')->name('unit.destroy');

    Route::get('/teknisi', [AdminTechnicianController::class, 'index'])->name('teknisi.index');
    Route::post('/teknisi', [AdminTechnicianController::class, 'store'])->middleware('can:technicians.create')->name('teknisi.store');
    Route::put('/teknisi/{technician}', [AdminTechnicianController::class, 'update'])->middleware('can:technicians.update')->name('teknisi.update');
    Route::delete('/teknisi/{technician}', [AdminTechnicianController::class, 'destroy'])->middleware('can:technicians.delete')->name('teknisi.destroy');

    Route::get('/rbac', [RbacController::class, 'index'])->name('rbac.index');
    Route::put('/rbac/{role}', [RbacController::class, 'update'])->middleware('can:rbac.update')->name('rbac.update');

    Route::middleware('can:tasks.view')->group(function () {
        Route::get('/tugas', [TeknisiTaskController::class, 'index'])->name('teknisi.tugas.index');
        Route::get('/tugas/{complaint}', [TeknisiTaskController::class, 'show'])->name('teknisi.tugas.show');
    });
    Route::put('/tugas/{complaint}/status', [TeknisiTaskController::class, 'updateStatus'])
        ->middleware('can:tasks.update-status')
        ->name('teknisi.tugas.status');

    Route::get('/profile', function () {
        $user = Auth::user();

        return view('profile.index', [
            'title' => 'Profil',
            'user' => $user,
            'role' => $user->role,
        ]);
    })->name('profile.index');

    Route::put('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])
        ->name('profile.password');

    Route::get('/notifications', [NotificationController::class, 'index'])
        ->name('notifications.index');
    Route::get('/notifications/{id}/read', [NotificationController::class, 'read'])
        ->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'readAll'])
        ->name('notifications.readAll');
});
