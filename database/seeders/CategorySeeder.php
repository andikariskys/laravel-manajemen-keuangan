<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $incomeCategories = [
            'Gaji',
            'Bonus',
            'Usaha',
            'Lain-lain',
        ];

        $expenseCategories = [
            'Makan',
            'Transportasi',
            'Tagihan',
            'Belanja',
            'Hiburan',
            'Kesehatan',
        ];

        User::all()->each(function ($user) use ($incomeCategories, $expenseCategories) {
            foreach ($incomeCategories as $categoryName) {
                Category::create([
                    'user_id' => $user->id,
                    'name' => $categoryName,
                    'type' => 'income',
                ]);
            }

            foreach ($expenseCategories as $categoryName) {
                Category::create([
                    'user_id' => $user->id,
                    'name' => $categoryName,
                    'type' => 'expense',
                ]);
            }
        });
    }
}
