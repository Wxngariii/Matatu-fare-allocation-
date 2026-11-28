<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CrewMember;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CrewController extends Controller
{
    public function index(): View
    {
        $saccoId = auth()->user()->sacco_id;

        $crew = CrewMember::with('vehicle', 'user')
            ->whereHas('user', fn ($q) => $q->where('sacco_id', $saccoId))
            ->orderBy('name')
            ->get();

        return view('admin.crew.index', compact('crew'));
    }

    public function create(): View
    {
        return view('admin.crew.create', ['vehicles' => $this->saccoVehicles()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'contact' => ['required', 'regex:/^(?:\+?254|0)[17]\d{8}$/'],
            'password' => ['required', 'string', 'min:8'],
            'vehicle_id' => ['required', 'integer'],
        ], [
            'contact.regex' => 'Enter a valid Kenyan phone number, for example 0712345678.',
        ]);

        // Make sure the chosen vehicle belongs to this Sacco
        $vehicle = $this->saccoVehicles()->firstWhere('id', (int) $data['vehicle_id']);
        abort_if($vehicle === null, 422, 'Choose a vehicle from your Sacco.');

        DB::transaction(function () use ($data, $vehicle) {
            $user = User::create([
                'sacco_id' => auth()->user()->sacco_id,
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => 'crew',
            ]);

            CrewMember::create([
                'user_id' => $user->id,
                'vehicle_id' => $vehicle->id,
                'name' => $data['name'],
                'contact' => $data['contact'],
            ]);
        });

        return redirect()->route('admin.crew.index')->with('status', 'Crew member registered.');
    }

    private function saccoVehicles()
    {
        return Vehicle::where('sacco_id', auth()->user()->sacco_id)
            ->orderBy('plate_number')
            ->get();
    }
}
