<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\GroupController as AdminGroup;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Controllers\Admin\MentorController;
use App\Http\Controllers\Admin\ProgramController;
use App\Http\Controllers\Admin\RegistrationController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReleaseController;
use App\Http\Controllers\Mentee\DashboardController as MenteeDashboard;
use App\Http\Controllers\Mentee\GroupController as MenteeGroup;
use App\Http\Controllers\Mentor\DashboardController as MentorDashboard;
use App\Http\Controllers\Mentor\GroupController as MentorGroup;
use App\Http\Controllers\Mentor\SessionController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);

    Route::get('/register', [RegisterController::class, 'show'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);
});

Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profil/foto', [ProfileController::class, 'removePhoto'])->name('profile.photo.remove');
    Route::get('/releases', [ReleaseController::class, 'index'])->name('releases.index');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');

    Route::get('/programs', [ProgramController::class, 'index'])->name('programs.index');
    Route::post('/programs', [ProgramController::class, 'store'])->name('programs.store');
    Route::put('/programs/{program}', [ProgramController::class, 'update'])->name('programs.update');
    Route::patch('/programs/{program}/toggle', [ProgramController::class, 'toggle'])->name('programs.toggle');
    Route::delete('/programs/{program}', [ProgramController::class, 'destroy'])->name('programs.destroy');

    Route::get('/groups', [AdminGroup::class, 'index'])->name('groups.index');
    Route::post('/groups', [AdminGroup::class, 'store'])->name('groups.store');
    Route::get('/groups/template-csv', [AdminGroup::class, 'templateCsv'])->name('groups.template');
    Route::get('/groups/{group}', [AdminGroup::class, 'show'])->name('groups.show');
    Route::put('/groups/{group}', [AdminGroup::class, 'update'])->name('groups.update');
    Route::delete('/groups/{group}', [AdminGroup::class, 'destroy'])->name('groups.destroy');
    Route::post('/groups/{group}/members', [AdminGroup::class, 'addMember'])->name('groups.members.add');
    Route::post('/groups/{group}/members/attach', [AdminGroup::class, 'attachExisting'])->name('groups.members.attach');
    Route::delete('/groups/{group}/members/{mentee}', [AdminGroup::class, 'removeMember'])->name('groups.members.remove');
    Route::post('/groups/{group}/import', [AdminGroup::class, 'importCsv'])->name('groups.import');

    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export', [ReportController::class, 'export'])->name('reports.export');

    Route::get('/mentors', [MentorController::class, 'index'])->name('mentors.index');
    Route::post('/mentors', [MentorController::class, 'store'])->name('mentors.store');
    Route::get('/mentors/{mentor}', [MentorController::class, 'show'])->name('mentors.show');
    Route::put('/mentors/{mentor}', [MentorController::class, 'update'])->name('mentors.update');
    Route::post('/mentors/{mentor}/reset-password', [MentorController::class, 'resetPassword'])->name('mentors.reset');
    Route::delete('/mentors/{mentor}', [MentorController::class, 'destroy'])->name('mentors.destroy');

    Route::get('/members', [MemberController::class, 'index'])->name('members.index');
    Route::get('/members/{user}', [MemberController::class, 'show'])->name('members.show');
    Route::put('/members/{user}', [MemberController::class, 'update'])->name('members.update');
    Route::post('/members/{user}/reset-password', [MemberController::class, 'resetPassword'])->name('members.reset');
    Route::delete('/members/{user}', [MemberController::class, 'destroy'])->name('members.destroy');

    Route::get('/registrations', [RegistrationController::class, 'index'])->name('registrations.index');
    Route::post('/registrations/{user}/approve', [RegistrationController::class, 'approve'])->name('registrations.approve');
    Route::post('/registrations/{user}/reject', [RegistrationController::class, 'reject'])->name('registrations.reject');
    Route::delete('/registrations/{user}', [RegistrationController::class, 'destroy'])->name('registrations.destroy');
});

Route::middleware(['auth', 'role:mentor'])->prefix('mentor')->name('mentor.')->group(function () {
    Route::get('/dashboard', [MentorDashboard::class, 'index'])->name('dashboard');

    Route::get('/groups/{group}', [MentorGroup::class, 'show'])->name('groups.show');
    Route::post('/groups/{group}/members', [MentorGroup::class, 'addMember'])->name('groups.members.add');
    Route::delete('/groups/{group}/members/{mentee}', [MentorGroup::class, 'removeMember'])->name('groups.members.remove');

    Route::post('/groups/{group}/sessions', [SessionController::class, 'open'])->name('sessions.open');
    Route::get('/sessions/{session}', [SessionController::class, 'show'])->name('sessions.show');
    Route::get('/sessions/{session}/token', [SessionController::class, 'token'])->name('sessions.token');
    Route::get('/sessions/{session}/qr', [SessionController::class, 'qrImage'])->name('sessions.qr');
    Route::patch('/sessions/{session}/attendances/{attendance}', [SessionController::class, 'updateAttendance'])->name('sessions.attendance.update');
    Route::post('/sessions/{session}/attendances/{attendance}/decide', [SessionController::class, 'decide'])->name('sessions.attendance.decide');
    Route::post('/sessions/{session}/close', [SessionController::class, 'close'])->name('sessions.close');
    Route::get('/sessions/{session}/summary', [SessionController::class, 'summary'])->name('sessions.summary');
});

Route::middleware(['auth', 'role:mentee'])->prefix('mentee')->name('mentee.')->group(function () {
    Route::get('/dashboard', [MenteeDashboard::class, 'index'])->name('dashboard');
    Route::post('/join', [MenteeGroup::class, 'join'])->name('groups.join');
    Route::get('/groups/{group}', [MenteeGroup::class, 'show'])->name('groups.show');
    Route::post('/groups/{group}/leave', [MenteeGroup::class, 'leave'])->name('groups.leave');

    Route::get('/scan', [MenteeGroup::class, 'scan'])->name('scan');
    Route::post('/scan', [MenteeGroup::class, 'checkIn'])->name('scan.checkin');
    Route::post('/sessions/{session}/permission', [MenteeGroup::class, 'requestPermission'])->name('permission');

    Route::get('/history', [MenteeDashboard::class, 'history'])->name('history');
});
