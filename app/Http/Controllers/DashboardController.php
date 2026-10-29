<?php

namespace App\Http\Controllers;

use App\Enums\AnimalStatus;
use App\Enums\ListingStatus;
use App\Models\AnimalActivity;
use App\Models\Listing;
use App\Models\Message;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Show the farmer's herd overview and recent marketplace activity.
     */
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        $stats = [
            'animals' => $user->animals()->count(),
            'alive' => $user->animals()->where('status', AnimalStatus::Alive->value)->count(),
            'listings' => Listing::query()
                ->where('status', ListingStatus::Active->value)
                ->whereHas('animal', fn (Builder $query) => $query->where('user_id', $user->id))
                ->count(),
            'activities' => AnimalActivity::query()
                ->whereHas('animal', fn (Builder $query) => $query->where('user_id', $user->id))
                ->count(),
            'unread_messages' => $user->unreadMessagesCount(),
        ];

        $recentAnimals = $user->animals()
            ->with('listing.photos')
            ->withCount('activities')
            ->latest()
            ->take(4)
            ->get();

        $recentActivities = AnimalActivity::query()
            ->whereHas('animal', fn (Builder $query) => $query->where('user_id', $user->id))
            ->with('animal')
            ->orderByDesc('occurred_on')
            ->orderByDesc('id')
            ->take(6)
            ->get();

        $unreadMessages = Message::query()
            ->whereNull('read_at')
            ->whereHas('listing.animal', fn (Builder $query) => $query->where('user_id', $user->id))
            ->with(['listing.animal', 'sender'])
            ->latest()
            ->take(4)
            ->get();

        $activeListings = Listing::query()
            ->where('status', ListingStatus::Active->value)
            ->whereHas('animal', fn (Builder $query) => $query->where('user_id', $user->id))
            ->with(['animal', 'photos'])
            ->withCount('messages')
            ->latest()
            ->take(3)
            ->get();

        return view('dashboard', compact(
            'stats',
            'recentAnimals',
            'recentActivities',
            'unreadMessages',
            'activeListings',
        ));
    }
}
