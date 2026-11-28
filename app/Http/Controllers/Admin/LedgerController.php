<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Allocation;
use App\Models\Transaction;
use Illuminate\View\View;

class LedgerController extends Controller
{
    public function index(): View
    {
        $saccoId = auth()->user()->sacco_id;

        $transactions = Transaction::with('vehicle', 'allocations')
            ->whereHas('vehicle', fn ($q) => $q->where('sacco_id', $saccoId))
            ->orderByDesc('transaction_time')
            ->take(100)
            ->get();

        $totalFor = fn (string $party) => Allocation::where('party', $party)
            ->whereHas('transaction.vehicle', fn ($q) => $q->where('sacco_id', $saccoId))
            ->sum('amount');

        return view('admin.ledger.index', [
            'transactions' => $transactions,
            'paymentCount' => Transaction::whereHas('vehicle', fn ($q) => $q->where('sacco_id', $saccoId))->count(),
            'ownerTotal' => $totalFor('owner'),
            'saccoTotal' => $totalFor('sacco'),
        ]);
    }
}
