<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Allocation;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LedgerController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate([
            'vehicle_id' => ['nullable', 'integer'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date'],
        ]);

        $vehicles = auth()->user()->owner?->vehicles()->orderBy('plate_number')->get() ?? collect();
        $ids = $vehicles->pluck('id');

        // Only this owner's own vehicles can ever be shown
        if ($request->filled('vehicle_id') && $ids->contains((int) $request->input('vehicle_id'))) {
            $ids = collect([(int) $request->input('vehicle_id')]);
        }

        $base = Transaction::whereIn('vehicle_id', $ids);

        if ($request->filled('from')) {
            $base->whereDate('transaction_time', '>=', $request->input('from'));
        }

        if ($request->filled('to')) {
            $base->whereDate('transaction_time', '<=', $request->input('to'));
        }

        $transactions = (clone $base)
            ->with('vehicle', 'allocations')
            ->orderByDesc('transaction_time')
            ->take(200)
            ->get();

        $partyTotal = fn (string $party) => Allocation::where('party', $party)
            ->whereIn('transaction_id', (clone $base)->select('id'))
            ->sum('amount');

        return view('owner.ledger', [
            'vehicles' => $vehicles,
            'transactions' => $transactions,
            'paymentCount' => (clone $base)->count(),
            'total' => (clone $base)->sum('amount'),
            'ownerTotal' => $partyTotal('owner'),
            'saccoTotal' => $partyTotal('sacco'),
        ]);
    }
}
