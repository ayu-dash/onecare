<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;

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
    Route::get('/', function () {
        $role = Auth::user()->role ?? null;

        return match ($role) {
            'admin' => view('admin.dashboard', ['title' => 'Dashboard']),
            'teknisi' => view('teknisi.dashboard', ['title' => 'Dashboard']),
            'tenant' => view('tenant.dashboard', ['title' => 'Dashboard']),
            default => abort(403),
        };
    })->name('dashboard');

    // Alias nama route agar referensi lama tetap bekerja
    Route::get('/__dashboard/teknisi', fn () => redirect()->route('dashboard'))->name('teknisi.dashboard');
    Route::get('/__dashboard/tenant', fn () => redirect()->route('dashboard'))->name('tenant.dashboard');

    Route::get('/keluhan', function () {
        $role = Auth::user()->role ?? null;

        return match ($role) {
            'admin' => view('admin.keluhan', ['title' => 'Keluhan']),
            'tenant' => view('tenant.keluhan', ['title' => 'Keluhan Saya']),
            default => abort(403),
        };
    })->name('keluhan.index');

    Route::get('/__keluhan/tenant', fn () => redirect()->route('keluhan.index'))->name('tenant.keluhan.index');

    Route::get('/keluhan/{id}', function ($id) {
        $role = Auth::user()->role ?? null;

        return match ($role) {
            'admin' => view('admin.keluhan-detail', ['title' => 'Detail Keluhan', 'id' => $id]),
            'tenant' => view('tenant.keluhan-detail', ['title' => 'Detail Keluhan', 'id' => $id]),
            default => abort(403),
        };
    })->name('keluhan.show');

    Route::get('/__keluhan/tenant/{id}', fn ($id) => redirect()->route('keluhan.show', $id))->name('tenant.keluhan.show');

    Route::middleware('role:admin')->group(function () {
        Route::get('/tenant', fn () => view('admin.tenant', ['title' => 'Tenant']))->name('tenant.index');
        Route::get('/tenant/{id}', fn ($id) => view('admin.tenant-detail', ['title' => 'Detail Tenant', 'id' => $id]))->name('tenant.show');
        Route::get('/unit', fn () => view('admin.unit', ['title' => 'Unit']))->name('unit.index');
        Route::get('/teknisi', fn () => view('admin.teknisi', ['title' => 'Teknisi']))->name('teknisi.index');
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
});
