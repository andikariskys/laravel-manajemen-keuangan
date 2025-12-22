<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Account;
use Illuminate\Support\Facades\Auth;

class AccountController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $userId = Auth::id();
        $accounts = Account::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('accounts.index', compact('accounts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('accounts.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'    => ['required', 'string', 'max:100'],
            'type'    => ['required', 'in:bank,cash,ewallet,other'],
            'balance' => ['nullable', 'integer', 'min:0'],
        ]);

        $userId = Auth::id();

        Account::create([
            'user_id' => $userId,
            'name'    => $validated['name'],
            'type'    => $validated['type'],
            'balance' => $validated['balance'] ?? 0,
        ]);

        return redirect()
            ->route('accounts.index')
            ->with('success', 'Sumber keuangan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $userId = Auth::id();
        $account = Account::where('id', $id)
            ->where('user_id', $userId)
            ->firstOrFail();

        return view('accounts.edit', compact('account'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $userId = Auth::id();
        $account = Account::where('id', $id)
            ->where('user_id', $userId)
            ->firstOrFail();
        $validated = $request->validate([
            'name'    => ['required', 'string', 'max:100'],
            'type'    => ['required', 'in:bank,cash,ewallet,other'],
            'balance' => ['nullable', 'integer', 'min:0'],
        ]);
        $account->update([
            'name'    => $validated['name'],
            'type'    => $validated['type'],
            'balance' => $validated['balance'] ?? 0,
        ]);
        return redirect()
            ->route('accounts.index')
            ->with('success', 'Sumber keuangan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $userId = Auth::id();
        $account = Account::where('id', $id)
            ->where('user_id', $userId)
            ->firstOrFail();
        $account->delete();
        return redirect()
            ->route('accounts.index')
            ->with('success', 'Sumber keuangan berhasil dihapus.');
    }
}
