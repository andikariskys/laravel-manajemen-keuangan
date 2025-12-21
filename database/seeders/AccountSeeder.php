<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Account;
use App\Models\User;

class AccountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::all()->each(function ($user) {
            Account::firstOrCreate([
                'user_id' => $user->id,
                'name'    => 'Dompet Tunai',
            ], [
                'type'            => 'cash',
                'balance' => 0,
            ]);

            Account::firstOrCreate([
                'user_id' => $user->id,
                'name'    => 'Rekening Bank',
            ], [
                'type'            => 'bank',
                'balance' => 0,
            ]);
        });
    }
}
