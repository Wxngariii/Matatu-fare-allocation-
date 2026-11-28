<?php

namespace App\Http\Controllers;

use App\Models\Allocation;
use App\Models\CrewMember;
use App\Models\HeldMessage;
use App\Models\Owner;
use App\Models\Settlement;
use App\Models\Statement;
use App\Models\Transaction;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Show the right dashboard for the logged-in user's role.
     */
    public function index(Request $request): View
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            return $this->adminDashboard($user);
        }

        if ($user->isOwner()) {
            return $this->ownerDashboard($user);
        }

        return $this->crewDashboard($request, $user);
    }

    private function adminDashboard($user): View
    {
        $saccoId = $user->sacco_id;
        $vehicleIds = Vehicle::where('sacco_id', $saccoId)->pluck('id');
        $today = Carbon::today()->toDateString();

        $statements = Statement::with('vehicle.sacco', 'settlements')->whereIn('vehicle_id', $vehicleIds)->get();

        return view('admin.dashboard', [
            'sacco' => $user->sacco,
            'vehicleCount' => $vehicleIds->count(),
            'ownerCount' => Owner::whereHas('user', fn ($q) => $q->where('sacco_id', $saccoId))->count(),
            'crewCount' => CrewMember::whereHas('user', fn ($q) => $q->where('sacco_id', $saccoId))->count(),
            'heldCount' => HeldMessage::where('review_status', 'pending')->count(),
            'todayCollected' => Transaction::whereIn('vehicle_id', $vehicleIds)->whereDate('transaction_time', $today)->sum('amount'),
            'todayFees' => Allocation::where('party', 'sacco')
                ->whereHas('transaction', fn ($q) => $q->whereIn('vehicle_id', $vehicleIds)->whereDate('transaction_time', $today))
                ->sum('amount'),
            'outstanding' => $statements->sum(fn ($s) => $s->balanceCents()) / 100,
            'overdueCount' => $statements->filter(fn ($s) => $s->displayStatus() === 'overdue')->count(),
            'pendingSettlements' => Settlement::where('status', 'pending')
                ->whereHas('statement', fn ($q) => $q->whereIn('vehicle_id', $vehicleIds))
                ->count(),
        ]);
    }

    private function ownerDashboard($user): View
    {
        $vehicles = $user->owner ? $user->owner->vehicles()->orderBy('plate_number')->get() : collect();
        $ids = $vehicles->pluck('id');
        $today = Carbon::today()->toDateString();

        $todayBase = Transaction::whereIn('vehicle_id', $ids)->whereDate('transaction_time', $today);

        $todayParty = fn (string $party) => Allocation::where('party', $party)
            ->whereIn('transaction_id', (clone $todayBase)->select('id'))
            ->sum('amount');

        $statements = Statement::with('vehicle.sacco', 'settlements')->whereIn('vehicle_id', $ids)->get();

        return view('owner.dashboard', [
            'vehicles' => $vehicles,
            'todayCount' => (clone $todayBase)->count(),
            'todayTotal' => (clone $todayBase)->sum('amount'),
            'todayOwner' => $todayParty('owner'),
            'todaySacco' => $todayParty('sacco'),
            'outstanding' => $statements->sum(fn ($s) => $s->balanceCents()) / 100,
            'overdueCount' => $statements->filter(fn ($s) => $s->displayStatus() === 'overdue')->count(),
            'recent' => Transaction::with('vehicle', 'allocations')
                ->whereIn('vehicle_id', $ids)
                ->orderByDesc('transaction_time')
                ->take(10)
                ->get(),
        ]);
    }

    private function crewDashboard(Request $request, $user): View
    {
        $request->validate(['date' => ['nullable', 'date']]);

        $vehicle = $user->crewMember?->vehicle;
        $date = $request->filled('date') ? Carbon::parse($request->input('date')) : Carbon::today();

        $transactions = $vehicle
            ? Transaction::where('vehicle_id', $vehicle->id)
                ->whereDate('transaction_time', $date->toDateString())
                ->orderByDesc('transaction_time')
                ->get()
            : collect();

        return view('crew.dashboard', [
            'vehicle' => $vehicle,
            'date' => $date,
            'transactions' => $transactions,
            'total' => $transactions->sum('amount'),
        ]);
    }
}
