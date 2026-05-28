<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public static array $defaultCategories = [
        'income' => [
            ['name' => 'Gaji',       'icon' => '💼', 'color' => '#10b981'],
            ['name' => 'Freelance',  'icon' => '💻', 'color' => '#06b6d4'],
            ['name' => 'Investasi',  'icon' => '📈', 'color' => '#8b5cf6'],
            ['name' => 'Bonus',      'icon' => '🎁', 'color' => '#f59e0b'],
            ['name' => 'Lainnya',    'icon' => '💰', 'color' => '#6366f1'],
        ],
        'expense' => [
            ['name' => 'Makanan',    'icon' => '🍽️', 'color' => '#ef4444'],
            ['name' => 'Transport',  'icon' => '🚗', 'color' => '#f97316'],
            ['name' => 'Belanja',    'icon' => '🛒', 'color' => '#ec4899'],
            ['name' => 'Kesehatan',  'icon' => '🏥', 'color' => '#14b8a6'],
            ['name' => 'Pendidikan', 'icon' => '📚', 'color' => '#3b82f6'],
            ['name' => 'Internet',   'icon' => '📡', 'color' => '#8b5cf6'],
            ['name' => 'Hiburan',    'icon' => '🎬', 'color' => '#f59e0b'],
            ['name' => 'Tagihan',    'icon' => '📄', 'color' => '#6b7280'],
            ['name' => 'Lainnya',    'icon' => '💸', 'color' => '#ef4444'],
        ],
    ];

    public function seedForUser(User $user): void
    {
        foreach (self::$defaultCategories as $type => $categories) {
            foreach ($categories as $cat) {
                Category::withoutGlobalScopes()->create([
                    'user_id'    => $user->id,
                    'name'       => $cat['name'],
                    'type'       => $type,
                    'icon'       => $cat['icon'],
                    'color'      => $cat['color'],
                    'is_default' => true,
                ]);
            }
        }
    }

    public function run(): void
    {
        User::all()->each(fn($user) => $this->seedForUser($user));
    }
}
