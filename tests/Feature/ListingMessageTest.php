<?php

namespace Tests\Feature;

use App\Models\Animal;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ListingMessageTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_farmer_can_comment_on_another_farmers_active_listing(): void
    {
        $seller = User::factory()->create();
        $buyer = User::factory()->create();
        $listing = Listing::factory()
            ->for(Animal::factory()->for($seller, 'owner'))
            ->create();

        $response = $this->actingAs($buyer)->post(route('listings.messages.store', $listing), [
            'body' => 'Good morning, can I visit the farm this week?',
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('messages', [
            'listing_id' => $listing->id,
            'sender_id' => $buyer->id,
            'body' => 'Good morning, can I visit the farm this week?',
            'read_at' => null,
        ]);
    }

    public function test_a_farmer_cannot_comment_on_their_own_listing(): void
    {
        $seller = User::factory()->create();
        $listing = Listing::factory()
            ->for(Animal::factory()->for($seller, 'owner'))
            ->create();

        $this->actingAs($seller)
            ->post(route('listings.messages.store', $listing), [
                'body' => 'Can I buy my own animal?',
            ])
            ->assertForbidden();

        $this->assertDatabaseCount('messages', 0);
    }

    public function test_comments_are_closed_when_the_owner_turns_messages_off(): void
    {
        $seller = User::factory()->create();
        $buyer = User::factory()->create();
        $listing = Listing::factory()
            ->withoutMessages()
            ->for(Animal::factory()->for($seller, 'owner'))
            ->create();

        $this->actingAs($buyer)
            ->post(route('listings.messages.store', $listing), [
                'body' => 'Is this animal available?',
            ])
            ->assertForbidden();

        $this->assertDatabaseCount('messages', 0);
    }

    public function test_comments_are_closed_on_a_sold_listing(): void
    {
        $seller = User::factory()->create();
        $buyer = User::factory()->create();
        $listing = Listing::factory()
            ->sold()
            ->for(Animal::factory()->for($seller, 'owner'))
            ->create();

        $this->actingAs($buyer)
            ->post(route('listings.messages.store', $listing), [
                'body' => 'Is this animal still available?',
            ])
            ->assertForbidden();

        $this->assertDatabaseCount('messages', 0);
    }

    public function test_a_comment_body_is_required(): void
    {
        $seller = User::factory()->create();
        $buyer = User::factory()->create();
        $listing = Listing::factory()
            ->for(Animal::factory()->for($seller, 'owner'))
            ->create();

        $response = $this->actingAs($buyer)
            ->from(route('listings.show', $listing))
            ->post(route('listings.messages.store', $listing), [
                'body' => '',
            ]);

        $response->assertRedirect(route('listings.show', $listing));
        $response->assertSessionHasErrors('body');
        $this->assertDatabaseCount('messages', 0);
    }
}
