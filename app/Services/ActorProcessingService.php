<?php

namespace App\Services;

use App\Models\Actor;
use App\Services\Contracts\ActorProcessingServiceInterface;
use App\Services\Contracts\OpenAIServiceInterface;
use App\Repositories\Contracts\ActorRepositoryInterface;
use App\Exceptions\ValidationException;

class ActorProcessingService implements ActorProcessingServiceInterface
{
    public function __construct(
        private OpenAIServiceInterface $openAIService,
        private ActorRepositoryInterface $actorRepository
    ) {}

    public function processActorSubmission(string $email, string $description): Actor
    {
        // Check for duplicates
        if ($this->actorRepository->existsByEmailOrDescription($email, $description)) {
            throw new ValidationException('Email or description already exists');
        }

        // Extract actor information using OpenAI
        try {
            $extractedInfo = $this->openAIService->extractActorInfo($description);
        } catch (\App\Exceptions\OpenAIException $e) {
            // Check if it's a missing required fields error
            if (str_contains($e->getMessage(), 'Missing required fields')) {
                throw new ValidationException('Please add first name, last name, and address to your description.');
            }
            throw $e;
        }

        // Prepare data for storage
        $actorData = array_merge([
            'email' => $email,
            'description' => $description,
        ], $extractedInfo);

        // Save to database
        return $this->actorRepository->create($actorData);
    }
}
