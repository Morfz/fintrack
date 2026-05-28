<?php

namespace Database\Seeders;

use App\Models\Budget;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class BudgetSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        foreach ($users as $user) {
            $this->seedForUser($user);
        }
    }

    public function seedForUser(User $user): void
    {
        $now = Carbon::now();

        // Budget untuk bulan ini dan bulan lalu
        foreach ([0, -1] as $monthOffset) {
            $targetMonth = $now->copy()->addMonths($monthOffset);
            $month = $targetMonth->month;
            $year  = $targetMonth->year;

            // Ambil kategori expense user
            $expenseCategories = Category::withoutGlobalScopes()
                ->where('user_id', $user->id)
                ->where('type', 'expense')
                ->get()
                ->keyBy('name');

            $budgets = [
                'Makanan'    => 1_500_000,
                'Transport'  => 500_000,
                'Belanja'    => 800_000,
                'Tagihan'    => 600_000,
                'Internet'   => 350_000,
                'Hiburan'    => 300_000,
                'Kesehatan'  => 400_000,
                'Pendidikan' => 500_000,
            ];

            foreach ($budgets as $catName => $amount) {
                $category = $expenseCategories->get($catName);
                if (!$category) continue;

                Budget::withoutGlobalScopes()->updateOrCreate(
                    [
                        'user_id'     => $user->id,
                        'category_id' => $category->id,
                        'month'       => $month,
                        'year'        => $year,
                    ],
                    ['amount' => $amount]
                );
            }
        }
    }
}
