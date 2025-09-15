<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\ActorRepository;
use App\Repositories\Contracts\ActorRepositoryInterface;
use App\Services\OpenAIService;
use App\Services\Contracts\OpenAIServiceInterface;
use App\Services\ActorProcessingService;
use App\Services\Contracts\ActorProcessingServiceInterface;

class ActorServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // Repository bindings
        $this->app->bind(ActorRepositoryInterface::class, ActorRepository::class);

        // Service bindings
        $this->app->bind(OpenAIServiceInterface::class, OpenAIService::class);
        $this->app->bind(ActorProcessingServiceInterface::class, ActorProcessingService::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
