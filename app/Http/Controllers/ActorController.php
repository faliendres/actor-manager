<?php

namespace App\Http\Controllers;

use App\Http\Requests\ActorSubmissionRequest;
use App\Services\Contracts\ActorProcessingServiceInterface;
use App\Repositories\Contracts\ActorRepositoryInterface;
use App\Exceptions\ValidationException;
use App\Exceptions\OpenAIException;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ActorController extends Controller
{
    public function __construct(
        private ActorProcessingServiceInterface $actorProcessingService,
        private ActorRepositoryInterface $actorRepository
    ) {}

    public function create(): View
    {
        return view('actors.create');
    }

    public function store(ActorSubmissionRequest $request): RedirectResponse
    {
        try {
            $this->actorProcessingService->processActorSubmission(
                $request->validated('email'),
                $request->validated('description')
            );

            return redirect()->route('actors.index')
                ->with('success', 'Actor information submitted successfully!');

        } catch (ValidationException $e) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['description' => $e->getMessage()]);

        } catch (OpenAIException $e) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['description' => 'Failed to process actor information. Please try again.']);

        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['general' => 'An unexpected error occurred. Please try again.']);
        }
    }

    public function index(): View
    {
        $actors = $this->actorRepository->getAll();
        return view('actors.index', compact('actors'));
    }
}
