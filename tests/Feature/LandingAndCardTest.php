<?php

namespace Tests\Feature;

class LandingAndCardTest extends FareSystemTestCase
{
    public function test_visitors_see_the_home_page(): void
    {
        $this->get('/')->assertOk()->assertSee('Log in');
    }

    public function test_logged_in_users_are_sent_from_the_home_page_to_their_dashboard(): void
    {
        $this->actingAs($this->admin)->get('/')->assertRedirect(route('dashboard'));
    }

    public function test_the_administrator_can_open_a_payment_card_for_a_vehicle_in_their_sacco(): void
    {
        $this->actingAs($this->admin)
            ->get(route('vehicles.card', $this->vehicle))
            ->assertOk()
            ->assertSee('KAA 111A')
            ->assertSee('0722000111');
    }

    public function test_an_owner_can_open_the_card_of_their_own_vehicle(): void
    {
        $this->actingAs($this->owner->user)
            ->get(route('vehicles.card', $this->vehicle))
            ->assertOk()
            ->assertSee('KAA 111A');
    }

    public function test_an_owner_cannot_open_the_card_of_another_owners_vehicle(): void
    {
        $other = $this->makeOwner('Owner Two', 'owner2@test.com');
        $otherVehicle = $this->makeVehicle($other, 'KBB 222B', '0733000222');

        $this->actingAs($this->owner->user)
            ->get(route('vehicles.card', $otherVehicle))
            ->assertNotFound();
    }

    public function test_a_guest_cannot_open_a_payment_card(): void
    {
        $this->get(route('vehicles.card', $this->vehicle))->assertRedirect(route('login'));
    }
}
