<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Account;
use App\Models\Category;
use App\Models\Transaction;
use Carbon\Carbon;

class TransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::first();
        $accounts = Account::where('user_id', $user->id)->get();
        $categories = Category::where('user_id', $user->id)->get();
        
        for ($i = 0; $i < 5; $i++) {
            $type = rand(0,1) ? 'income' : 'expense';
            $categoriesOfType = $categories->where('type', $type);

            Transaction::create([
                'user_id' => $user->id,
                'account_id' => $accounts->random()->id,
                'category_id' => $categoriesOfType->random()->id,
                'amount' => rand(10, 100) * 1000,
                'type' => $type,
                'transaction_date' => Carbon::now()->subDays(rand(0, 365)),
                'description' => 'Sample transaction ' . $categoriesOfType->random()->name,
            ]);
        }
    }
}
