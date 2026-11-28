<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Statement;
use App\Services\StatementGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class StatementController extends Controller
{
    public function index(): View
    {
        $sacco = auth()->user()->sacco;

        $statements = Statement::with('vehicle.owner', 'vehicle.sacco', 'settlements')
            ->whereHas('vehicle', fn ($q) => $q->where('sacco_id', $sacco->id))
            ->orderByDesc('period_end')
            ->get();

        // Suggested period, based on how often the Sacco settles
        $end = Carbon::today();
        $start = match ($sacco->settlement_interval) {
            'daily' => $end->copy(),
            'monthly' => $end->copy()->startOfMonth(),
            default => $end->copy()->subDays(6),
        };

        return view('admin.statements.index', [
            'statements' => $statements,
            'defaultStart' => $start->toDateString(),
            'defaultEnd' => $end->toDateString(),
            'interval' => $sacco->settlement_interval,
        ]);
    }

    public function generate(Request $request, StatementGenerator $generator): RedirectResponse
    {
        $data = $request->validate([
            'period_start' => ['required', 'date'],
            'period_end' => ['required', 'date', 'after_or_equal:period_start'],
        ]);

        $result = $generator->generate(
            auth()->user()->sacco,
            Carbon::parse($data['period_start']),
            Carbon::parse($data['period_end'])
        );

        $message = "{$result['created']} statement(s) created";
        if ($result['skipped'] > 0) {
            $message .= ", {$result['skipped']} vehicle(s) skipped because they already have a statement for this period";
        }

        return redirect()->route('admin.statements.index')->with(
            $result['created'] > 0 ? 'status' : 'warning',
            $result['created'] > 0 ? $message . '.' : $message . '. No new statements were needed for this period.'
        );
    }
}
