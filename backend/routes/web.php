<?php

use App\Http\Controllers\Web\ApplicationController;
use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\InvitationController;
use App\Http\Controllers\Web\ProfileController;
use App\Http\Controllers\Web\ProjectController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class);

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/beranda', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profil', [ProfileController::class, 'show'])->name('profile.show');
    Route::patch('/profil', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('/profil/edit/skill', [ProfileController::class, 'editSkills'])->name('profile.skills.edit');
    Route::put('/profil/skill', [ProfileController::class, 'updateSkills'])->name('profile.skills.update');

    Route::get('/profil/edit/minat', [ProfileController::class, 'editInterests'])->name('profile.interests.edit');
    Route::put('/profil/minat', [ProfileController::class, 'updateInterests'])->name('profile.interests.update');

    Route::get('/profil/edit/pengalaman', [ProfileController::class, 'editExperiences'])->name('profile.experiences.edit');
    Route::put('/profil/pengalaman', [ProfileController::class, 'updateExperiences'])->name('profile.experiences.update');

    Route::get('/profil/edit/portofolio', [ProfileController::class, 'editPortfolios'])->name('profile.portfolios.edit');
    Route::put('/profil/portofolio', [ProfileController::class, 'updatePortfolios'])->name('profile.portfolios.update');

    Route::get('/proyek', [ProjectController::class, 'index'])->name('projects.index');
    Route::get('/proyek/buat', [ProjectController::class, 'create'])->name('projects.create');
    Route::post('/proyek', [ProjectController::class, 'store'])->name('projects.store');
    Route::get('/proyek/{project:slug}', [ProjectController::class, 'show'])->name('projects.show');
    Route::post('/proyek/{project:slug}/favorit', [ProjectController::class, 'toggleFavorite'])->name('projects.favorite');
    Route::get('/favorit', [ProjectController::class, 'favorites'])->name('projects.favorites');
    Route::get('/proyek/{project:slug}/kelola', [ProjectController::class, 'manage'])->name('projects.manage');
    Route::get('/proyek/{project:slug}/edit', [ProjectController::class, 'edit'])->name('projects.edit');
    Route::patch('/proyek/{project:slug}', [ProjectController::class, 'update'])->name('projects.update');
    Route::delete('/proyek/{project:slug}', [ProjectController::class, 'destroy'])->name('projects.destroy');

    Route::get('/lamaran', [ApplicationController::class, 'index'])->name('applications.index');
    Route::post('/proyek/{project:slug}/lamar', [ApplicationController::class, 'store'])->name('applications.store');
    Route::post('/lamaran/{application}/batalkan', [ApplicationController::class, 'withdraw'])->name('applications.withdraw');
    Route::post('/lamaran/{application}/terima', [ApplicationController::class, 'accept'])->name('applications.accept');
    Route::post('/lamaran/{application}/tolak', [ApplicationController::class, 'reject'])->name('applications.reject');

    Route::get('/undangan', [InvitationController::class, 'index'])->name('invitations.index');
    Route::post('/proyek/{project:slug}/undang', [InvitationController::class, 'store'])->name('invitations.store');
    Route::post('/undangan/{invitation}/terima', [InvitationController::class, 'accept'])->name('invitations.accept');
    Route::post('/undangan/{invitation}/tolak', [InvitationController::class, 'decline'])->name('invitations.decline');
});

Route::get('/u/{user:username}', [ProfileController::class, 'public'])->name('profile.public');
