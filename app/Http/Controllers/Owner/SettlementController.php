<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Settlement;
use App\Models\Statement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SettlementController extends Controller
{
    /**
     * The owner reports a payment of the Sacco's fee. The Sacco administrator then confirms it.
     */
    public function store(Request $request, Statement $statement): RedirectResponse
    {
        $owner = auth()->user()->owner;
        abort_if($owner === null, 403);

        $statement->load('vehicle', 'settlements');

        // An owner can only settle the statements of their own vehicles
        abort_unless($statement->vehicle->owner_id === $owner->id, 404);

        $request->merge(['mpesa_code' => strtoupper(trim((string) $request->input('mpesa_code')))]);

        $data = $request->validate([
            'amount' => ['required', 'numeric', 'gt:0'],
            'mpesa_code' => ['required', 'regex:/^[A-Z0-9]{10}$/', 'unique:settlements,mpesa_code'],
        ], [
            'mpesa_code.regex' => 'The M-Pesa code must be 10 letters and digits.',
            'mpesa_code.unique' => 'This M-Pesa code has already been used for a settlement.',
        ]);

        $amountCents = (int) round(((float) $data['amount']) * 100);
        $availableCents = $statement->balanceCents() - $statement->pendingCents();

        if ($amountCents > $availableCents) {
            return back()->withErrors([
                'amount' => 'The amount is more than what is still owed (KES ' . number_format($availableCents / 100, 2) . ').',
            ]);
        }

        Settlement::create([
            'statement_id' => $statement->id,
            'amount' => number_format($amountCents / 100, 2, '.', ''),
            'mpesa_code' => $data['mpesa_code'],
            'status' => 'pending',
            'recorded_by' => auth()->id(),
        ]);

        return redirect()->route('owner.statements')->with('status', 'Settlement recorded. It will show as paid once the Sacco confirms it.');
    }
}
