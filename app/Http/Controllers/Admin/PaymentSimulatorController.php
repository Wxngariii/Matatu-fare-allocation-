<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use App\Services\PaymentProcessor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * Stands in for the real M-Pesa message feed. The project uses simulated
 * messages, so this page lets the administrator send them by hand.
 */
class PaymentSimulatorController extends Controller
{
    public function create(): View
    {
        return view('admin.payments.simulate', ['vehicles' => $this->saccoVehicles()]);
    }

    /**
     * Send one pasted message through the system.
     */
    public function store(Request $request, PaymentProcessor $processor): RedirectResponse
    {
        $data = $request->validate([
            'pochi_number' => ['required', 'string', 'max:20'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        $result = $processor->process($data['pochi_number'], $data['message']);

        return redirect()
            ->route('admin.payments.create')
            ->with($result['status'] === 'processed' ? 'status' : 'warning', $result['message']);
    }

    /**
     * Create several sample messages for one vehicle and process each of them.
     */
    public function generate(Request $request, PaymentProcessor $processor): RedirectResponse
    {
        $data = $request->validate([
            'vehicle_id' => ['required', 'integer'],
            'count' => ['required', 'integer', 'min:1', 'max:50'],
            'amount' => ['required', 'numeric', 'min:1', 'max:100000'],
        ]);

        $vehicle = $this->saccoVehicles()->firstWhere('id', (int) $data['vehicle_id']);
        abort_if($vehicle === null, 422, 'Choose a vehicle from your Sacco.');

        $counts = ['processed' => 0, 'held' => 0, 'duplicate' => 0];

        for ($i = 0; $i < (int) $data['count']; $i++) {
            $time = Carbon::today()->setTime(random_int(5, 21), random_int(0, 59));

            $message = sprintf(
                '%s Confirmed. You have received Ksh%s from SAMPLE PASSENGER on %s at %s. New business balance is Ksh0.00.',
                $this->fakeCode(),
                number_format((float) $data['amount'], 2),
                $time->format('d/m/y'),
                $time->format('g:i A')
            );

            $result = $processor->process($vehicle->pochi_number, $message);
            $counts[$result['status']]++;
        }

        return redirect()
            ->route('admin.payments.create')
            ->with(
                $counts['held'] > 0 ? 'warning' : 'status',
                "Sample payments sent for {$vehicle->plate_number}: {$counts['processed']} recorded, "
                . "{$counts['held']} held, {$counts['duplicate']} rejected as duplicates."
            );
    }

    private function fakeCode(): string
    {
        do {
            $code = strtoupper(Str::random(10));
        } while (! preg_match('/\d/', $code) || ! preg_match('/[A-Z]/', $code));

        return $code;
    }

    private function saccoVehicles()
    {
        return Vehicle::where('sacco_id', auth()->user()->sacco_id)->orderBy('plate_number')->get();
    }
}
