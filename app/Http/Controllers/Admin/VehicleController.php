<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Owner;
use App\Models\Vehicle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VehicleController extends Controller
{
    public function index(): View
    {
        $vehicles = Vehicle::with('owner')
            ->where('sacco_id', auth()->user()->sacco_id)
            ->latest()
            ->get();

        return view('admin.vehicles.index', compact('vehicles'));
    }

    public function create(): View
    {
        return view('admin.vehicles.create', ['owners' => $this->saccoOwners()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'plate_number' => ['required', 'string', 'max:20', 'unique:vehicles,plate_number'],
            'pochi_number' => ['required', 'regex:/^(?:\+?254|0)[17]\d{8}$/', 'unique:vehicles,pochi_number'],
            'owner_id' => ['required', 'integer'],
        ], [
            'pochi_number.regex' => 'Enter a valid Kenyan phone number, for example 0712345678.',
            'pochi_number.unique' => 'This Pochi la Biashara number is already registered to another vehicle.',
        ]);

        // Make sure the chosen owner belongs to this Sacco
        $owner = $this->saccoOwners()->firstWhere('id', (int) $data['owner_id']);
        abort_if($owner === null, 422, 'Choose an owner from your Sacco.');

        Vehicle::create([
            'sacco_id' => auth()->user()->sacco_id,
            'owner_id' => $owner->id,
            'plate_number' => strtoupper($data['plate_number']),
            'pochi_number' => $data['pochi_number'],
        ]);

        return redirect()->route('admin.vehicles.index')->with('status', 'Vehicle registered.');
    }

    private function saccoOwners()
    {
        $saccoId = auth()->user()->sacco_id;

        return Owner::whereHas('user', fn ($q) => $q->where('sacco_id', $saccoId))
            ->orderBy('name')
            ->get();
    }
}
