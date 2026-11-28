<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SaccoController extends Controller
{
    public function edit(): View
    {
        return view('admin.sacco.edit', ['sacco' => auth()->user()->sacco]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'settlement_interval' => ['required', 'in:daily,weekly,monthly'],
        ]);

        auth()->user()->sacco->update($data);

        return redirect()->route('admin.sacco.edit')->with('status', 'Sacco settings saved.');
    }
}
