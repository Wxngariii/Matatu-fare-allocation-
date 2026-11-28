<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeldMessage;
use App\Models\Vehicle;
use App\Services\PaymentProcessor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HeldMessageController extends Controller
{
    public function index(): View
    {
        return view('admin.held-messages.index', [
            'messages' => HeldMessage::where('review_status', 'pending')->latest()->get(),
            'vehicles' => $this->saccoVehicles(),
        ]);
    }

    /**
     * The administrator chooses the vehicle, and the message is processed again.
     */
    public function assign(Request $request, HeldMessage $heldMessage, PaymentProcessor $processor): RedirectResponse
    {
        $data = $request->validate(['vehicle_id' => ['required', 'integer']]);

        $vehicle = $this->saccoVehicles()->firstWhere('id', (int) $data['vehicle_id']);
        abort_if($vehicle === null, 422, 'Choose a vehicle from your Sacco.');

        $result = $processor->processForVehicle($vehicle, $heldMessage->message_text);

        if ($result['status'] === 'processed') {
            $heldMessage->update([
                'review_status' => 'assigned',
                'reviewed_by' => auth()->id(),
            ]);

            return redirect()->route('admin.held.index')->with('status', $result['message']);
        }

        if ($result['status'] === 'duplicate') {
            $heldMessage->update([
                'review_status' => 'dismissed',
                'reviewed_by' => auth()->id(),
            ]);
        }

        return redirect()->route('admin.held.index')->with('warning', $result['message']);
    }

    public function dismiss(HeldMessage $heldMessage): RedirectResponse
    {
        $heldMessage->update([
            'review_status' => 'dismissed',
            'reviewed_by' => auth()->id(),
        ]);

        return redirect()->route('admin.held.index')->with('status', 'Message dismissed.');
    }

    private function saccoVehicles()
    {
        return Vehicle::where('sacco_id', auth()->user()->sacco_id)->orderBy('plate_number')->get();
    }
}
