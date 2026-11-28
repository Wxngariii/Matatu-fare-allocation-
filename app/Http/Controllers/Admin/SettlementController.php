<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Settlement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SettlementController extends Controller
{
    public function index(): View
    {
        $saccoId = auth()->user()->sacco_id;

        $inThisSacco = fn ($q) => $q->whereHas('statement.vehicle', fn ($v) => $v->where('sacco_id', $saccoId));

        $pending = Settlement::with('statement.vehicle', 'recorder')
            ->where('status', 'pending')
            ->where($inThisSacco)
            ->latest()
            ->get();

        $history = Settlement::with('statement.vehicle', 'recorder', 'confirmer')
            ->whereIn('status', ['confirmed', 'rejected'])
            ->where($inThisSacco)
            ->latest()
            ->take(20)
            ->get();

        return view('admin.settlements.index', compact('pending', 'history'));
    }

    public function confirm(Settlement $settlement): RedirectResponse
    {
        $this->authorizeSettlement($settlement);

        DB::transaction(function () use ($settlement) {
            $settlement->update([
                'status' => 'confirmed',
                'confirmed_by' => auth()->id(),
            ]);

            // Once confirmed payments cover the whole amount, the statement is paid
            $statement = $settlement->statement->load('settlements');

            if ($statement->balanceCents() <= 0) {
                $statement->update(['status' => 'paid']);
            }
        });

        return redirect()->route('admin.settlements.index')->with('status', 'Settlement confirmed.');
    }

    public function reject(Settlement $settlement): RedirectResponse
    {
        $this->authorizeSettlement($settlement);

        $settlement->update([
            'status' => 'rejected',
            'confirmed_by' => auth()->id(),
        ]);

        return redirect()->route('admin.settlements.index')->with('status', 'Settlement rejected.');
    }

    /**
     * The settlement must belong to this Sacco and still be waiting for a decision.
     */
    private function authorizeSettlement(Settlement $settlement): void
    {
        $settlement->loadMissing('statement.vehicle');

        abort_unless($settlement->statement->vehicle->sacco_id === auth()->user()->sacco_id, 404);
        abort_unless($settlement->status === 'pending', 422, 'This settlement has already been dealt with.');
    }
}
