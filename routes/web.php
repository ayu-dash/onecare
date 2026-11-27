<?php

use Illuminate\Support\Facades\Route;

Route::get('/login', function () {
    return view('login', ['title' => 'Login']);
})->name('login');

Route::get('/admin', function () {
    return view('admin.dashboard', ['title' => 'Dashboard']);
})->name('dashboard');

Route::get('/keluhan', function () {
    return view('admin.keluhan', ['title' => 'Keluhan']);
})->name('keluhan.index');

Route::get('/keluhan/{id}', function ($id) {
    return view('admin.keluhan-detail', [
        'title' => 'Detail Keluhan',
        'id' => $id
    ]);
})->name('keluhan.show');

Route::get('/tenant', function () {
    return view('admin.tenant', ['title' => 'Tenant']);
})->name('tenant.index');

Route::get('/tenant/dashboard', function () {
    return view('tenant.dashboard', ['title' => 'Dashboard Tenant']);
})->name('tenant.dashboard');

Route::get('/tenant/keluhan', function () {
    return view('tenant.keluhan', ['title' => 'Keluhan Saya']);
})->name('tenant.keluhan.index');

Route::get('/tenant/keluhan/{id}', function ($id) {
    return view('tenant.keluhan-detail', [
        'title' => 'Detail Keluhan',
        'id' => $id,
    ]);
})->name('tenant.keluhan.show');

Route::get('/tenant/{id}', function ($id) {
    return view('admin.tenant-detail', [
        'title' => 'Detail Tenant',
        'id' => $id,
    ]);
})->name('tenant.show');

Route::get('/unit', function () {
    return view('admin.unit', ['title' => 'Unit']);
})->name('unit.index');

Route::get('/teknisi', function () {
    return view('admin.teknisi', ['title' => 'Teknisi']);
})->name('teknisi.index');

Route::get('/pengaturan', function () {
    return view('admin.pengaturan', ['title' => 'Pengaturan']);
})->name('pengaturan.index');

Route::get('/profile', function () {
    $role = request('role', 'admin');
    if (! in_array($role, ['admin', 'teknisi', 'tenant'], true)) {
        $role = 'admin';
    }

    return view('profile.index', [
        'title' => 'Profil',
        'role' => $role,
    ]);
})->name('profile.index');

Route::get('/teknisi/dashboard', function () {
    return view('teknisi.dashboard', ['title' => 'Dashboard Teknisi']);
})->name('teknisi.dashboard');

Route::get('/teknisi/tugas', function () {
    return view('teknisi.tugas', ['title' => 'Tugas Saya']);
})->name('teknisi.tugas.index');

Route::get('/teknisi/tugas/{id}', function ($id) {
    return view('teknisi.tugas-detail', [
        'title' => 'Detail Tugas',
        'id' => $id,
    ]);
})->name('teknisi.tugas.show');

Route::post('/logout', function () {
    return redirect()->route('login');
})->name('logout');
