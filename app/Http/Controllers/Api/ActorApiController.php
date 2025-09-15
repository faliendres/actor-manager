<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class ActorApiController extends Controller
{

    public function getPromptValidation(): JsonResponse
    {
        return response()->json([
            'message' => 'Please enter your first name and last name, and also provide your address.'
        ]);
    }
}
