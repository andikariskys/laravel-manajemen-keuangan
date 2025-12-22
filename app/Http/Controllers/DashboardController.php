<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Account;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    function index()
    {
        $userId = Auth::id();

        // Total pemasukan bulan ini
        $totalIncome = Transaction::where('user_id', $userId)
            ->where('type', 'income')
            ->sum('amount');

        // Total pengeluaran bulan ini
        $totalExpense = Transaction::where('user_id', $userId)
            ->where('type', 'expense')
            ->sum('amount');

        // Total saldo semua sumber keuangan
        $totalBalance = Account::where('user_id', $userId)
            ->sum('balance');

        // Transaksi terakhir (limit 5)
        $latestTransactions = Transaction::with(['category', 'account'])
            ->where('user_id', $userId)
            ->orderBy('transaction_date', 'desc')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'totalIncome',
            'totalExpense',
            'totalBalance',
            'latestTransactions'
        ));
    }
}
