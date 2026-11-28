<?php

namespace App\Http\Controllers;

use App\Models\CrewMember;
use App\Models\HeldMessage;
use App\Models\Owner;
use App\Models\Vehicle;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Show the right dashboard for the logged-in user's role.
     */
    public function index(): View
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            $saccoId = $user->sacco_id;

            return view('admin.dashboard', [
                'sacco' => $user->sacco,
                'vehicleCount' => Vehicle::where('sacco_id', $saccoId)->count(),
                'ownerCount' => Owner::whereHas('user', fn ($q) => $q->where('sacco_id', $saccoId))->count(),
                'crewCount' => CrewMember::whereHas('user', fn ($q) => $q->where('sacco_id', $saccoId))->count(),
                'heldCount' => HeldMessage::where('review_status', 'pending')->count(),
            ]);
        }

        if ($user->isOwner()) {
            $vehicles = $user->owner ? $user->owner->vehicles()->get() : collect();

            return view('owner.dashboard', ['vehicles' => $vehicles]);
        }

        return view('crew.dashboard', ['vehicle' => $user->crewMember?->vehicle]);
    }
}
