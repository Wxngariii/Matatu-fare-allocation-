<?php

namespace Tests\Feature;

use App\Models\CrewMember;
use App\Models\FeeRule;
use App\Models\Owner;
use App\Models\Sacco;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

/**
 * Shared set-up for the feature tests: one Sacco, an administrator,
 * an owner and one vehicle, built fresh in an empty test database.
 */
abstract class FareSystemTestCase extends TestCase
{
    use RefreshDatabase;

    protected Sacco $sacco;
    protected User $admin;
    protected Owner $owner;
    protected Vehicle $vehicle;

    protected function setUp(): void
    {
        parent::setUp();

        $this->sacco = Sacco::create(['name' => 'Test Sacco', 'settlement_interval' => 'weekly']);

        $this->admin = User::create([
            'sacco_id' => $this->sacco->id,
            'name' => 'Test Admin',
            'email' => 'admin@test.com',
            'password' => 'password123',
            'role' => 'admin',
        ]);

        $this->owner = $this->makeOwner('Owner One', 'owner1@test.com');
        $this->vehicle = $this->makeVehicle($this->owner, 'KAA 111A', '0722000111');
    }

    protected function makeOwner(string $name, string $email): Owner
    {
        $user = User::create([
            'sacco_id' => $this->sacco->id,
            'name' => $name,
            'email' => $email,
            'password' => 'password123',
            'role' => 'owner',
        ]);

        return Owner::create(['user_id' => $user->id, 'name' => $name, 'contact' => '0712345678']);
    }

    protected function makeVehicle(Owner $owner, string $plate, string $pochi): Vehicle
    {
        return Vehicle::create([
            'sacco_id' => $this->sacco->id,
            'owner_id' => $owner->id,
            'plate_number' => $plate,
            'pochi_number' => $pochi,
        ]);
    }

    protected function makeCrew(Vehicle $vehicle, string $email): User
    {
        $user = User::create([
            'sacco_id' => $this->sacco->id,
            'name' => 'Crew Member',
            'email' => $email,
            'password' => 'password123',
            'role' => 'crew',
        ]);

        CrewMember::create([
            'user_id' => $user->id,
            'vehicle_id' => $vehicle->id,
            'name' => 'Crew Member',
            'contact' => '0700000000',
        ]);

        return $user;
    }

    protected function giveRule(string $type, float $value, ?Vehicle $vehicle = null): FeeRule
    {
        return FeeRule::create([
            'sacco_id' => $this->sacco->id,
            'vehicle_id' => $vehicle?->id,
            'rule_type' => $type,
            'value' => $value,
            'effective_from' => Carbon::today()->subDay()->toDateString(),
        ]);
    }

    protected function message(string $code, float $amount = 50.0, ?Carbon $time = null): string
    {
        $time ??= Carbon::today()->setTime(9, 0);

        return sprintf(
            '%s Confirmed. You have received Ksh%s from SAMPLE PASSENGER on %s at %s. New business balance is Ksh0.00.',
            $code,
            number_format($amount, 2),
            $time->format('d/m/y'),
            $time->format('g:i A')
        );
    }
}
