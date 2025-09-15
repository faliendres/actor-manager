<?php

namespace App\Services\Contracts;

use App\Models\Actor;
interface ActorProcessingServiceInterface
{
    public function processActorSubmission(string $email, string $description): Actor;
}
