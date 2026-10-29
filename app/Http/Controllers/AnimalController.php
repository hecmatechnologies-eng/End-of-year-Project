<?php

namespace App\Http\Controllers;

use App\Actions\Animals\DeleteAnimal;
use App\Actions\Animals\UpdateAnimal;
use App\Enums\ActivityType;
use App\Enums\AnimalSex;
use App\Enums\AnimalStatus;
use App\Enums\Species;
use App\Http\Requests\AnimalRequest;
use App\Models\Animal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnimalController extends Controller
{
    public function __construct(
        private readonly UpdateAnimal $updateAnimal,
        private readonly DeleteAnimal $deleteAnimal,
    ) {}

    /**
     * List the farmer's own animals.
     */
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Animal::class);

        $search = trim((string) $request->input('search'));
        $species = Species::tryFrom((string) $request->input('species'));
        $status = AnimalStatus::tryFrom((string) $request->input('status'));

        $animals = $request->user()
            ->animals()
            ->with('listing.photos')
            ->withCount('activities')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('tag_number', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%")
                        ->orWhere('breed', 'like', "%{$search}%");
                });
            })
            ->when($species !== null, fn ($query) => $query->where('species', $species->value))
            ->when($status !== null, fn ($query) => $query->where('status', $status->value))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('animals.index', [
            'animals' => $animals,
            'speciesOptions' => Species::cases(),
            'statusOptions' => AnimalStatus::cases(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Animal::class);

        return view('animals.create', $this->formOptions());
    }

    public function store(AnimalRequest $request): RedirectResponse
    {
        $this->authorize('create', Animal::class);

        $animal = $request->user()->animals()->create($request->validated());

        return redirect()
            ->route('animals.show', $animal)
            ->with('status', 'Animal record created.');
    }

    public function show(Animal $animal): View
    {
        $this->authorize('view', $animal);

        $animal->load('listing.photos');
        $animal->listing?->loadCount('messages');

        $activities = $animal->activities()
            ->with('recordedBy')
            ->orderByDesc('occurred_on')
            ->orderByDesc('id')
            ->get();

        return view('animals.show', [
            'animal' => $animal,
            'activities' => $activities,
            'activityTypes' => ActivityType::cases(),
        ]);
    }

    public function edit(Animal $animal): View
    {
        $this->authorize('update', $animal);

        return view('animals.edit', $this->formOptions($animal));
    }

    public function update(AnimalRequest $request, Animal $animal): RedirectResponse
    {
        $this->authorize('update', $animal);

        $this->updateAnimal->handle($animal, $request->validated());

        return redirect()
            ->route('animals.show', $animal)
            ->with('status', 'Animal record updated.');
    }

    public function destroy(Animal $animal): RedirectResponse
    {
        $this->authorize('delete', $animal);

        $this->deleteAnimal->handle($animal);

        return redirect()
            ->route('animals.index')
            ->with('status', 'Animal record and its history were deleted.');
    }

    /**
     * @return array{animal: Animal|null, speciesOptions: array<int, Species>, sexOptions: array<int, AnimalSex>, statusOptions: array<int, AnimalStatus>}
     */
    private function formOptions(?Animal $animal = null): array
    {
        return [
            'animal' => $animal,
            'speciesOptions' => Species::cases(),
            'sexOptions' => AnimalSex::cases(),
            'statusOptions' => AnimalStatus::cases(),
        ];
    }
}
