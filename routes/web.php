<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ContractorController;

// -------------------- Projects Routes --------------------
// Create + Store
Route::get('/projects/create', [ProjectController::class, 'create'])->name('projects.create');
Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');

// Edit + Update
Route::get('/projects/{project}/edit', [ProjectController::class, 'edit'])->name('projects.edit');
Route::put('/projects/{project}', [ProjectController::class, 'update'])->name('projects.update');

// Delete
Route::delete('/projects/{project}', [ProjectController::class, 'destroy'])->name('projects.destroy');

// Index + Show
Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('projects.show');


// -------------------- Contractors Routes --------------------
// Create + Store
Route::get('/contractors/create', [ContractorController::class, 'create'])->name('contractors.create');
Route::post('/contractors', [ContractorController::class, 'store'])->name('contractors.store');

// Edit + Update
Route::get('/contractors/{contractor}/edit', [ContractorController::class, 'edit'])->name('contractors.edit');
Route::put('/contractors/{contractor}', [ContractorController::class, 'update'])->name('contractors.update');

// Delete
Route::delete('/contractors/{contractor}', [ContractorController::class, 'destroy'])->name('contractors.destroy');

// Index + Show
Route::get('/contractors', [ContractorController::class, 'index'])->name('contractors.index');
Route::get('/contractors/{contractor}', [ContractorController::class, 'show'])->name('contractors.show');
