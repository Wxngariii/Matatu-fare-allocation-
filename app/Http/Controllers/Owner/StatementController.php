<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Statement;
use Illuminate\View\View;

class StatementController extends Controller
{
    public function index(): View
    {
        $ids = auth()->user()->owner?->vehicles()->pluck('id') ?? collect();

        $statements = Statement::with('vehicle.sacco', 'settlements')
            ->whereIn('vehicle_id', $ids)
            ->orderByDesc('period_end')
            ->get();

        return view('owner.statements', compact('statements'));
    }
}
