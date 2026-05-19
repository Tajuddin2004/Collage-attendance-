<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\AuthViewController;

// Login
Route::get('/', fn() => view('login'))->name('home');
Route::get('/login', fn() => view('login'))->name('login');
Route::get('/register', fn() => view('student.signup'))->name('register');
Route::get('/signup', fn() => view('student.signup'));

// Student Pages
Route::get('/student/dashboard', fn() => view('student.dashboard'))->name('student.dashboard');
Route::get('/student/scan-qr', fn() => view('student.dashboard'));
Route::get('/student/notifications', fn() => view('student.dashboard'));
Route::get('/student/profile', fn() => view('student.dashboard'));

// Faculty Pages
Route::get('/faculty/dashboard', fn() => view('faculty.dashboard'))->name('faculty.dashboard');
Route::get('/faculty/sessions', fn() => view('faculty.dashboard'));
Route::get('/faculty/sessions/create', fn() => view('faculty.dashboard'));
Route::get('/faculty/reports', fn() => view('faculty.dashboard'));

// Admin Pages
Route::get('/admin/dashboard', fn() => view('admin.dashboard'))->name('admin.dashboard');
Route::get('/admin/users', fn() => view('admin.dashboard'));
Route::get('/admin/departments', fn() => view('admin.dashboard'));
Route::get('/admin/classes', fn() => view('admin.dashboard'));
Route::get('/admin/routers', fn() => view('admin.dashboard'));
Route::get('/admin/analytics', fn() => view('admin.dashboard'));
Route::get('/admin/logs', fn() => view('admin.dashboard'));

// Debug route
Route::get('/test-models', function () {
    $dept = App\Models\Department::first();
    $admin = App\Models\User::where('role', 'admin')->first();
    return response()->json([
        'models_working' => true,
        'departments' => App\Models\Department::count(),
        'users' => App\Models\User::count(),
        'admin' => $admin ? ['name' => $admin->full_name, 'role' => $admin->role] : null,
    ]);
});
