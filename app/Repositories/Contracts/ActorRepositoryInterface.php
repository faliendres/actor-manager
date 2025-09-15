<?php

namespace App\Repositories\Contracts;

use App\Models\Actor;
use Illuminate\Database\Eloquent\Collection;

interface ActorRepositoryInterface
{
    public function create(array $data): Actor;

    public function findByEmail(string $email): ?Actor;

    public function getAll(): Collection;

    public function existsByEmailOrDescription(string $email, string $description): bool;
}
