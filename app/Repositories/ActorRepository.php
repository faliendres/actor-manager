<?php

namespace App\Repositories;

use App\Models\Actor;
use App\Repositories\Contracts\ActorRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class ActorRepository implements ActorRepositoryInterface
{
    public function create(array $data): Actor
    {
        return Actor::create($data);
    }

    public function findByEmail(string $email): ?Actor
    {
        return Actor::where('email', $email)->first();
    }

    public function getAll(): Collection
    {
        return Actor::orderBy('created_at', 'desc')->get();
    }

    public function existsByEmailOrDescription(string $email, string $description): bool
    {
        return Actor::where('email', $email)
            ->orWhere('description', $description)
            ->exists();
    }
}
