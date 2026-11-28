<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Owner;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OwnerController extends Controller
{
    public function index(): View
    {
        $saccoId = auth()->user()->sacco_id;

        $owners = Owner::with('user')
            ->withCount('vehicles')
            ->whereHas('user', fn ($q) => $q->where('sacco_id', $saccoId))
            ->orderBy('name')
            ->get();

        return view('admin.owners.index', compact('owners'));
    }

    public function create(): View
    {
        return view('admin.owners.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'contact' => ['required', 'regex:/^(?:\+?254|0)[17]\d{8}$/'],
            'password' => ['required', 'string', 'min:8'],
        ], [
            'contact.regex' => 'Enter a valid Kenyan phone number, for example 0712345678.',
        ]);

        // The owner gets a login account (role: owner) and an owner record
        DB::transaction(function () use ($data) {
            $user = User::create([
                'sacco_id' => auth()->user()->sacco_id,
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => 'owner',
            ]);

            Owner::create([
                'user_id' => $user->id,
                'name' => $data['name'],
                'contact' => $data['contact'],
            ]);
        });

        return redirect()->route('admin.owners.index')->with('status', 'Owner registered.');
    }
}
