<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * Run: php artisan db:seed
     * Fresh reset: php artisan migrate:fresh --seed
     */
    public function run(): void
    {
        // ─── Buat atau ambil user demo ────────────────────────────────────
        $demo = User::withoutGlobalScopes()->updateOrCreate(
            ['email' => 'demo@fintrack.com'],
            [
                'name'     => 'Demo User',
                'password' => Hash::make('password123'),
                'currency' => 'IDR',
                'timezone' => 'Asia/Jakarta',
            ]
        );

        // Buat user ke-2 (buat testing multi-user)
        $user2 = User::withoutGlobalScopes()->updateOrCreate(
            ['email' => 'budi@fintrack.com'],
            [
                'name'     => 'Budi Santoso',
                'password' => Hash::make('password123'),
                'currency' => 'IDR',
                'timezone' => 'Asia/Jakarta',
            ]
        );

        // ─── Hapus data lama user agar tidak duplikat ─────────────────────
        foreach ([$demo, $user2] as $user) {
            $user->transactions()->withoutGlobalScopes()->delete();
            $user->budgets()->withoutGlobalScopes()->delete();
            $user->categories()->withoutGlobalScopes()->delete();
        }

        // ─── Seed kategori ────────────────────────────────────────────────
        $categorySeeder = new CategorySeeder();
        $categorySeeder->seedForUser($demo);
        $categorySeeder->seedForUser($user2);

        // ─── Seed transaksi ───────────────────────────────────────────────
        $txSeeder = new TransactionSeeder();
        $txSeeder->seedForUser($demo);
        $txSeeder->seedForUser($user2);

        // ─── Seed budget ──────────────────────────────────────────────────
        $budgetSeeder = new BudgetSeeder();
        $budgetSeeder->seedForUser($demo);
        $budgetSeeder->seedForUser($user2);

        $this->command->info('✅ Seeder selesai!');
        $this->command->table(
            ['User', 'Email', 'Password'],
            [
                ['Demo User',    'demo@fintrack.com',  'password123'],
                ['Budi Santoso', 'budi@fintrack.com',  'password123'],
            ]
        );
    }
}
