<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Account;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $userId = Auth::id();

        $transactions = Transaction::with(['account', 'category'])
            ->where('user_id', $userId)
            ->orderBy('transaction_date', 'desc')
            ->get();

        return view('transactions.index', compact('transactions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $userId = Auth::id();

        $accounts = Account::where('user_id', $userId)->get();
        $categories = Category::where('user_id', $userId)->get();

        return view('transactions.create', compact('accounts', 'categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $userId = Auth::id();

        $validated = $request->validate([
            'transaction_date' => ['required', 'date'],
            'type'             => ['required', 'in:income,expense'],
            'account_id'       => ['required', 'exists:accounts,id'],
            'category_id'      => ['required', 'exists:categories,id'],
            'amount'           => ['required', 'integer', 'min:1'],
            'description'      => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($validated, $userId) {
            // Pastikan account milik user
            $account = Account::where('id', $validated['account_id'])
                ->where('user_id', $userId)
                ->firstOrFail();

            // Simpan transaksi
            Transaction::create([
                'user_id'          => $userId,
                'account_id'       => $validated['account_id'],
                'category_id'      => $validated['category_id'],
                'type'             => $validated['type'],
                'amount'           => $validated['amount'],
                'description'      => $validated['description'] ?? null,
                'transaction_date' => $validated['transaction_date'],
            ]);

            // Update saldo akun
            if ($validated['type'] === 'income') {
                $account->increment('balance', $validated['amount']);
            } else {
                $account->decrement('balance', $validated['amount']);
            }
        });

        return redirect()
            ->route('transactions.index')
            ->with('success', 'Transaksi berhasil ditambahkan.');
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

        $transaction = Transaction::where('id', $id)
            ->where('user_id', $userId)
            ->firstOrFail();

        $accounts = Account::where('user_id', $userId)->get();
        $categories = Category::where('user_id', $userId)->get();

        return view('transactions.edit', compact('transaction', 'accounts', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $userId = Auth::id();

        $transaction = Transaction::where('id', $id)
            ->where('user_id', $userId)
            ->firstOrFail();

        $validated = $request->validate([
            'transaction_date' => ['required', 'date'],
            'type'             => ['required', 'in:income,expense'],
            'account_id'       => ['required', 'exists:accounts,id'],
            'category_id'      => ['required', 'exists:categories,id'],
            'amount'           => ['required', 'integer', 'min:1'],
            'description'      => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($validated, $transaction, $userId) {
            $account = Account::where('id', $transaction->account_id)
                ->where('user_id', $userId)
                ->firstOrFail();

            // Rollback saldo lama
            if ($transaction->type === 'income') {
                $account->decrement('balance', $transaction->amount);
            } else {
                $account->increment('balance', $transaction->amount);
            }

            // Update transaksi
            $transaction->update($validated);

            // Apply saldo baru
            if ($validated['type'] === 'income') {
                $account->increment('balance', $validated['amount']);
            } else {
                $account->decrement('balance', $validated['amount']);
            }
        });

        return redirect()
            ->route('transactions.index')
            ->with('success', 'Transaksi berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $userId = Auth::id();

        $transaction = Transaction::where('id', $id)
            ->where('user_id', $userId)
            ->firstOrFail();

        DB::transaction(function () use ($transaction, $userId) {
            $account = Account::where('id', $transaction->account_id)
                ->where('user_id', $userId)
                ->firstOrFail();

            // Rollback saldo
            if ($transaction->type === 'income') {
                $account->decrement('balance', $transaction->amount);
            } else {
                $account->increment('balance', $transaction->amount);
            }

            $transaction->delete();
        });

        return redirect()
            ->route('transactions.index')
            ->with('success', 'Transaksi berhasil dihapus.');
    }
}
