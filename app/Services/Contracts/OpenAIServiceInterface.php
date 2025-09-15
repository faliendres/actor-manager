<?php

namespace App\Services\Contracts;

interface OpenAIServiceInterface
{
    public function extractActorInfo(string $description): array;
}
