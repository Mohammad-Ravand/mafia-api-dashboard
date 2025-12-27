<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\ScenarioController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
});

Route::get('/dashboard', function () {
    return view('admin.dashboard');
})->middleware('auth')->name('dashboard');

require __DIR__.'/auth.php';

Route::resource('scenarios', ScenarioController::class)->middleware('auth')->names('scenarios');
Route::resource('roles', RoleController::class)->middleware('auth')->names('roles');
Route::resource('games', GameController::class)->middleware('auth')->names('games');

// Admin management routes - only accessible by superadmin
Route::resource('admins', AdminController::class)
    ->middleware(['auth', 'superadmin'])
    ->names('admins');
