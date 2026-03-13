<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HeroController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hero', [App\Http\Controllers\HeroController::class, 'index'])->name('hero-view');
Route::get('/hero/create', [App\Http\Controllers\CreateController::class, 'index'])->name('hero.create');
Route::post('/hero', [App\Http\Controllers\HeroController::class, 'store'])->name('hero.store');

Route::get('/hero/{id}/edit', [HeroController::class, 'edit'])->name('edit-hero');
Route::put('/hero/{id}', [HeroController::class, 'update'])->name('update-hero');
Route::delete('/hero/{id}', [HeroController::class, 'destroy'])->name('delete-hero');