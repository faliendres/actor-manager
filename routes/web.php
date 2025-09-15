<?php

use App\Http\Controllers\ActorController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('actors.create');
});

Route::name('actors.')->group(function () {
    Route::get('/actors/create', [ActorController::class, 'create'])->name('create');
    Route::post('/actors', [ActorController::class, 'store'])->name('store');
    Route::get('/actors', [ActorController::class, 'index'])->name('index');
});
