<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LandingPageController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// 1. Updated the Landing Page route to use the Controller
// This ensures that $featuredPets is sent to the view correctly
Route::get('/', [LandingPageController::class, 'index'])->name('home');

// 2. Dashboard Route (Standard Breeze Dashboard)
use App\Http\Controllers\DashboardController;

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// 3. Authenticated Profile Routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

use App\Http\Controllers\PetController;

// Existing routes...

Route::middleware(['auth'])->group(function () {
    // Add these lines to define the missing routes
    Route::post('/pets', [PetController::class, 'store'])->name('pets.store');
    Route::delete('/pets/{pet}', [PetController::class, 'destroy'])->name('pets.destroy');
});

use App\Http\Controllers\AdminController;

Route::middleware(['auth'])->group(function () {
    Route::get('/admin-dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::post('/admin/add-moderator', [AdminController::class, 'addModerator'])->name('admin.addModerator');
    Route::patch('/admin/remove-moderator/{id}', [AdminController::class, 'removeModerator'])->name('admin.removeModerator');
    Route::delete('/admin/delete-pet/{id}', [AdminController::class, 'destroyPet'])->name('admin.destroyPet');
});
use App\Http\Controllers\AdoptionController;


Route::middleware(['auth'])->group(function () {
    // This MUST match the route name used in the Blade form
    Route::post('/adopt/{pet}', [AdoptionController::class, 'store'])->name('adopt.pet');
});
// Testing Jira connection
// 4. Authentication Routes (Login, Register, etc.)
require __DIR__.'/auth.php';
