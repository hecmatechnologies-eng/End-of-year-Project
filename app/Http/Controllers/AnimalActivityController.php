<?php

namespace App\Http\Controllers;

use App\Actions\Animals\DeleteAnimalActivity;
use App\Actions\Animals\RecordAnimalActivity;
use App\Http\Requests\AnimalActivityRequest;
use App\Models\Animal;
use App\Models\AnimalActivity;
use Illuminate\Http\RedirectResponse;

class AnimalActivityController extends Controller
{
    public function __construct(
        private readonly RecordAnimalActivity $recordAnimalActivity,
        private readonly DeleteAnimalActivity $deleteAnimalActivity,
    ) {}

    /**
     * Record a vaccination, treatment or sale for the animal.
     */
    public function store(AnimalActivityRequest $request, Animal $animal): RedirectResponse
    {
        $this->authorize('update', $animal);

        $this->recordAnimalActivity->handle($animal, $request->validated(), $request->user());

        return back()->with('status', 'Activity recorded on the animal timeline.');
    }

    /**
     * Remove a mistakenly captured activity from the timeline.
     */
    public function destroy(Animal $animal, AnimalActivity $activity): RedirectResponse
    {
        $this->authorize('update', $animal);

        $this->deleteAnimalActivity->handle($activity);

        return back()->with('status', 'Activity removed from the animal timeline.');
    }
}
