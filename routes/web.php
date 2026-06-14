<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TandartsController;
use App\Http\Controllers\MondhygienistController;
use App\Http\Controllers\AssistentController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\PraktijkmanagementController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('welcome'))->name('welcome');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', fn () => view('dashboard'))
        ->middleware('verified')
        ->name('dashboard');

    Route::get('/tandarts', [TandartsController::class, 'index'])
        ->middleware('role:tandarts,praktijkmanagement')
        ->name('tandarts.index');

    Route::get('/patient', [PatientController::class, 'index'])
        ->middleware('role:patient,praktijkmanagement')
        ->name('patient.index');

    Route::get('/mondhygienist', [MondhygienistController::class, 'index'])
        ->middleware('role:mondhygienist,praktijkmanagement')
        ->name('mondhygienist.index');

    Route::get('/assistent', [AssistentController::class, 'index'])
        ->middleware('role:assistent,praktijkmanagement')
        ->name('assistent.index');

    Route::get('/praktijkmanagement', [PraktijkmanagementController::class, 'index'])
        ->middleware('role:praktijkmanagement')
        ->name('praktijkmanagement.index');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
