<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FeeRule;
use App\Models\Vehicle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FeeRuleController extends Controller
{
    public function index(): View
    {
        $rules = FeeRule::with('vehicle')
            ->where('sacco_id', auth()->user()->sacco_id)
            ->orderByDesc('effective_from')
            ->get();

        return view('admin.fee-rules.index', compact('rules'));
    }

    public function create(): View
    {
        return view('admin.fee-rules.create', ['vehicles' => $this->saccoVehicles()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'rule_type' => ['required', 'in:per_passenger,percentage,daily_target'],
            'value' => ['required', 'numeric', 'gt:0', 'max:99999999'],
            'vehicle_id' => ['nullable', 'integer'],
            'effective_from' => ['required', 'date'],
            'effective_to' => ['nullable', 'date', 'after_or_equal:effective_from'],
        ]);

        if ($data['rule_type'] === 'percentage' && $data['value'] > 100) {
            return back()->withInput()->withErrors(['value' => 'A percentage cannot be more than 100.']);
        }

        $vehicleId = null;

        if (! empty($data['vehicle_id'])) {
            $vehicle = $this->saccoVehicles()->firstWhere('id', (int) $data['vehicle_id']);
            abort_if($vehicle === null, 422, 'Choose a vehicle from your Sacco.');
            $vehicleId = $vehicle->id;
        }

        FeeRule::create([
            'sacco_id' => auth()->user()->sacco_id,
            'vehicle_id' => $vehicleId,
            'rule_type' => $data['rule_type'],
            'value' => $data['value'],
            'effective_from' => $data['effective_from'],
            'effective_to' => $data['effective_to'] ?? null,
        ]);

        return redirect()->route('admin.fee-rules.index')->with('status', 'Fee rule saved.');
    }

    private function saccoVehicles()
    {
        return Vehicle::where('sacco_id', auth()->user()->sacco_id)->orderBy('plate_number')->get();
    }
}
