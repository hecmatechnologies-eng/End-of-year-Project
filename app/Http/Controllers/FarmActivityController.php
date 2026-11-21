<?php

namespace App\Http\Controllers;

use App\Actions\Animals\RecordAnimalActivity;
use App\Enums\ActivityType;
use App\Enums\AnimalStatus;
use App\Http\Requests\AnimalActivityRequest;
use App\Models\AnimalActivity;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FarmActivityController extends Controller
{
    /**
     * Display a paginated, filterable global ledger of all farm livestock activities.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $selectedType = $request->query('type');
        $search = $request->query('search');
        $onlyDue = $request->boolean('due');

        $baseQuery = AnimalActivity::query()
            ->where(function (Builder $q) use ($user): void {
                // Include animal-linked activities owned by this farmer
                $q->whereHas('animal', fn (Builder $a) => $a->where('user_id', $user->id))
                  // Also include farm maintenance activities (no animal) recorded by this user
                    ->orWhere(function (Builder $m) use ($user): void {
                        $m->whereNull('animal_id')->where('user_id', $user->id);
                    });
            });

        // Stats summary for the farmer's herd
        $stats = [
            'total' => (clone $baseQuery)->count(),
            'vaccinations' => (clone $baseQuery)->where('type', ActivityType::Vaccination->value)->count(),
            'treatments' => (clone $baseQuery)->where('type', ActivityType::Treatment->value)->count(),
            'sales' => (clone $baseQuery)->where('type', ActivityType::Sale->value)->count(),
            'maintenance' => (clone $baseQuery)->where('type', ActivityType::FarmMaintenance->value)->count(),
            'upcoming_due' => (clone $baseQuery)->upcomingDue(30)->count(),
        ];

        $activities = (clone $baseQuery)
            ->with(['animal.listing.photos', 'recordedBy'])
            ->when($selectedType && ActivityType::tryFrom($selectedType), function (Builder $q) use ($selectedType) {
                $q->where('type', $selectedType);
            })
            ->when($search, function (Builder $q, string $term) {
                $q->where(function (Builder $sub) use ($term) {
                    $sub->where('disease', 'like', "%{$term}%")
                        ->orWhere('drug_administered', 'like', "%{$term}%")
                        ->orWhere('administered_by', 'like', "%{$term}%")
                        ->orWhere('batch_number', 'like', "%{$term}%")
                        ->orWhere('notes', 'like', "%{$term}%")
                        ->orWhereHas('animal', function (Builder $animalQuery) use ($term) {
                            $animalQuery->where('tag_number', 'like', "%{$term}%")
                                ->orWhere('breed', 'like', "%{$term}%")
                                ->orWhere('species', 'like', "%{$term}%");
                        });
                });
            })
            ->when($onlyDue, function (Builder $q) {
                $q->upcomingDue(30);
            })
            ->orderByDesc('occurred_on')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        // For logging directly from global ledger:
        $myAnimals = $user->animals()
            ->where('status', AnimalStatus::Alive->value)
            ->orderBy('tag_number')
            ->get(['id', 'tag_number', 'species', 'breed']);

        $activityTypes = ActivityType::cases();

        return view('activities.index', compact(
            'activities',
            'stats',
            'selectedType',
            'search',
            'onlyDue',
            'myAnimals',
            'activityTypes',
        ));
    }

    /**
     * Store a new activity record from the global activities module.
     */
    public function store(AnimalActivityRequest $request, RecordAnimalActivity $recordAnimalActivity): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validated();

        $animal = null;
        if (($validated['type'] ?? null) !== ActivityType::FarmMaintenance->value) {
            $animal = $user->animals()
                ->where('status', AnimalStatus::Alive->value)
                ->findOrFail($request->integer('animal_id'));
        }

        $recordAnimalActivity->handle($animal, $validated, $user);

        return redirect()->route('activities.index')->with('status', 'Activity successfully recorded in farm ledger.');
    }
}
