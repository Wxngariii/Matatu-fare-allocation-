<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use Illuminate\View\View;

class VehicleCardController extends Controller
{
    /**
     * Show a printable payment card for a vehicle. Each user can only open the cards
     * they are allowed to see: the administrator for the Sacco's vehicles, the owner
     * for their own vehicles and the crew for the vehicle they work on.
     */
    public function show(Vehicle $vehicle): View
    {
        $user = auth()->user();

        $allowed = match (true) {
            $user->isAdmin() => $vehicle->sacco_id === $user->sacco_id,
            $user->isOwner() => $user->owner !== null && $vehicle->owner_id === $user->owner->id,
            default => $user->crewMember !== null && $user->crewMember->vehicle_id === $vehicle->id,
        };

        abort_unless($allowed, 404);

        $vehicle->load('sacco', 'owner');

        return view('vehicles.card', [
            'vehicle' => $vehicle,
            'payload' => "Pochi la Biashara: {$vehicle->pochi_number}\nVehicle: {$vehicle->plate_number}",
        ]);
    }
}
