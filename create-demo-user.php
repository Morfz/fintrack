<?php
// Script to create demo user
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Database\Seeders\CategorySeeder;

$u = User::create([
    'name'     => 'Demo User',
    'email'    => 'demo@fintrack.com',
    'password' => Hash::make('password123'),
    'currency' => 'IDR',
    'timezone' => 'Asia/Jakarta',
]);

(new CategorySeeder())->seedForUser($u);

echo "User created: " . $u->email . "\n";
echo "Categories seeded!\n";
