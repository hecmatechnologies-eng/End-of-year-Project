<?php

namespace App\Http\Controllers;

use App\Actions\Listings\CreateListing;
use App\Actions\Listings\DeleteListing;
use App\Actions\Listings\MarkMessagesRead;
use App\Actions\Listings\UpdateListing;
use App\Enums\Species;
use App\Http\Requests\ListingRequest;
use App\Models\Listing;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ListingController extends Controller
{
    public function __construct(
        private readonly CreateListing $createListing,
        private readonly UpdateListing $updateListing,
        private readonly DeleteListing $deleteListing,
        private readonly MarkMessagesRead $markMessagesRead,
    ) {}

    /**
     * Browse active livestock listings from farmers across the district.
     */
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Listing::class);

        $search = trim((string) $request->input('search'));
        $species = Species::tryFrom((string) $request->input('species'));
        $district = trim((string) $request->input('district'));

        $listings = Listing::query()
            ->active()
            ->with(['animal.owner', 'photos'])
            ->withCount('messages')
            ->when($search !== '', function ($query) use ($search): void {
                $query->whereHas('animal', function ($query) use ($search): void {
                    $query->where(function ($query) use ($search): void {
                        $query->where('name', 'like', "%{$search}%")
                            ->orWhere('tag_number', 'like', "%{$search}%")
                            ->orWhere('breed', 'like', "%{$search}%")
                            ->orWhereHas('owner', fn ($query) => $query->where('farm_name', 'like', "%{$search}%"));
                    });
                });
            })
            ->when($species !== null, fn ($query) => $query->whereHas(
                'animal',
                fn ($query) => $query->where('species', $species->value),
            ))
            ->when($district !== '', fn ($query) => $query->whereHas(
                'animal.owner',
                fn ($query) => $query->where('district', $district),
            ))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('listings.index', [
            'listings' => $listings,
            'speciesOptions' => Species::cases(),
            'districts' => config('tulime.districts'),
        ]);
    }

    public function create(Request $request): View
    {
        $this->authorize('create', Listing::class);

        $animals = $request->user()
            ->animals()
            ->alive()
            ->whereDoesntHave('listing')
            ->orderBy('tag_number')
            ->get();

        return view('listings.create', [
            'animals' => $animals,
            'selectedAnimalId' => (int) $request->input('animal'),
        ]);
    }

    public function store(ListingRequest $request): RedirectResponse
    {
        $this->authorize('create', Listing::class);

        $listing = $this->createListing->handle($request->user(), $request->validated());

        return redirect()
            ->route('listings.show', $listing)
            ->with('status', 'Animal listed in the marketplace.');
    }

    public function show(Request $request, Listing $listing): View
    {
        $this->authorize('view', $listing);

        $listing->load(['animal.owner', 'photos', 'messages.sender']);

        $user = $request->user();
        $isOwner = $user !== null && $user->id === $listing->animal->user_id;
        $unreadMessageIds = collect();

        if ($isOwner) {
            $unreadMessageIds = $listing->messages
                ->filter(fn ($message) => $message->isUnread() && $message->sender_id !== $user->id)
                ->pluck('id');

            $this->markMessagesRead->handle($listing, $user);
        }

        return view('listings.show', [
            'listing' => $listing,
            'isOwner' => $isOwner,
            'canMessage' => $user !== null && $user->can('message', $listing),
            'unreadMessageIds' => $unreadMessageIds,
        ]);
    }

    public function edit(Listing $listing): View
    {
        $this->authorize('update', $listing);

        $listing->load(['animal', 'photos']);

        return view('listings.edit', [
            'listing' => $listing,
        ]);
    }

    public function update(ListingRequest $request, Listing $listing): RedirectResponse
    {
        $this->authorize('update', $listing);

        $this->updateListing->handle($listing, $request->validated());

        return redirect()
            ->route('listings.show', $listing)
            ->with('status', 'Listing updated.');
    }

    public function destroy(Listing $listing): RedirectResponse
    {
        $this->authorize('delete', $listing);

        $this->deleteListing->handle($listing);

        return redirect()
            ->route('listings.index')
            ->with('status', 'Listing removed. The animal record is still on your farm.');
    }
}
