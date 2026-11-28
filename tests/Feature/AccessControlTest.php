<?php

namespace Tests\Feature;

use App\Models\Statement;
use App\Services\PaymentProcessor;

class AccessControlTest extends FareSystemTestCase
{
    private array $adminPages = [
        '/admin/owners', '/admin/vehicles', '/admin/crew', '/admin/fee-rules', '/admin/payments/simulate',
        '/admin/held-messages', '/admin/ledger', '/admin/statements', '/admin/settlements', '/admin/sacco',
    ];

    public function test_guests_are_sent_to_the_login_page(): void
    {
        $this->get('/dashboard')->assertRedirect(route('login'));
    }

    public function test_a_user_can_log_in_with_the_right_password(): void
    {
        $this->post('/login', ['email' => 'admin@test.com', 'password' => 'password123'])
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($this->admin);
    }

    public function test_a_wrong_password_is_refused(): void
    {
        $this->post('/login', ['email' => 'admin@test.com', 'password' => 'wrong-password'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_each_role_sees_its_own_dashboard(): void
    {
        $crew = $this->makeCrew($this->vehicle, 'crew1@test.com');

        $this->actingAs($this->admin)->get('/dashboard')->assertOk()->assertSee('Sacco administrator dashboard');
        $this->actingAs($this->owner->user)->get('/dashboard')->assertOk()->assertSee('My dashboard');
        $this->actingAs($crew)->get('/dashboard')->assertOk()->assertSee('My vehicle');
    }

    public function test_an_owner_cannot_open_administrator_pages(): void
    {
        foreach ($this->adminPages as $page) {
            $this->actingAs($this->owner->user)->get($page)->assertForbidden();
        }
    }

    public function test_crew_cannot_open_administrator_or_owner_pages(): void
    {
        $crew = $this->makeCrew($this->vehicle, 'crew1@test.com');

        foreach (array_merge($this->adminPages, ['/owner/ledger', '/owner/statements']) as $page) {
            $this->actingAs($crew)->get($page)->assertForbidden();
        }
    }

    public function test_an_administrator_cannot_open_owner_pages(): void
    {
        $this->actingAs($this->admin)->get('/owner/ledger')->assertForbidden();
        $this->actingAs($this->admin)->get('/owner/statements')->assertForbidden();
    }

    public function test_an_owner_only_sees_their_own_vehicles_in_the_ledger(): void
    {
        $otherOwner = $this->makeOwner('Owner Two', 'owner2@test.com');
        $otherVehicle = $this->makeVehicle($otherOwner, 'KBB 222B', '0733000222');

        $this->giveRule('per_passenger', 10);
        $processor = app(PaymentProcessor::class);
        $processor->process('0722000111', $this->message('ABCDE12345'));
        $processor->process('0733000222', $this->message('FGHIJ67890'));

        $this->actingAs($this->owner->user)->get('/owner/ledger')
            ->assertOk()
            ->assertSee('KAA 111A')
            ->assertDontSee('KBB 222B');

        // Asking for another owner's vehicle in the address does not reveal it
        $this->actingAs($this->owner->user)->get('/owner/ledger?vehicle_id=' . $otherVehicle->id)
            ->assertOk()
            ->assertDontSee('KBB 222B');
    }

    public function test_an_owner_cannot_settle_another_owners_statement(): void
    {
        $otherOwner = $this->makeOwner('Owner Two', 'owner2@test.com');
        $otherVehicle = $this->makeVehicle($otherOwner, 'KBB 222B', '0733000222');

        $statement = Statement::create([
            'vehicle_id' => $otherVehicle->id,
            'period_start' => now()->subDays(6)->toDateString(),
            'period_end' => now()->toDateString(),
            'total_owed' => '30.00',
            'status' => 'unpaid',
        ]);

        $this->actingAs($this->owner->user)
            ->post(route('owner.settlements.store', $statement), ['amount' => 30, 'mpesa_code' => 'ABCDE12345'])
            ->assertNotFound();
    }
}
