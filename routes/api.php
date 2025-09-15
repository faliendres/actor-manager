<?php

use App\Http\Controllers\Api\ActorApiController;
use Illuminate\Support\Facades\Route;

Route::get('/actors/prompt-validation', [ActorApiController::class, 'getPromptValidation']);
