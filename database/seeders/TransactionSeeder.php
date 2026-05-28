<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class TransactionSeeder extends Seeder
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
        // Ambil kategori user
        $cats = Category::withoutGlobalScopes()
            ->where('user_id', $user->id)
            ->get()
            ->groupBy(fn($c) => $c->type . '_' . $c->name);

        $get = fn(string $type, string $name) =>
            Category::withoutGlobalScopes()
                ->where('user_id', $user->id)
                ->where('type', $type)
                ->where('name', $name)
                ->first()?->id;

        // ID kategori
        $gaji      = $get('income', 'Gaji');
        $freelance = $get('income', 'Freelance');
        $bonus     = $get('income', 'Bonus');
        $investasi = $get('income', 'Investasi');

        $makanan   = $get('expense', 'Makanan');
        $transport = $get('expense', 'Transport');
        $belanja   = $get('expense', 'Belanja');
        $kesehatan = $get('expense', 'Kesehatan');
        $internet  = $get('expense', 'Internet');
        $hiburan   = $get('expense', 'Hiburan');
        $tagihan   = $get('expense', 'Tagihan');
        $pendidikan= $get('expense', 'Pendidikan');

        // Generate 3 bulan data (bulan lalu, 2 bulan lalu, bulan ini)
        $now = Carbon::now();

        foreach ([-2, -1, 0] as $monthOffset) {
            $baseMonth = $now->copy()->addMonths($monthOffset);
            $year  = $baseMonth->year;
            $month = $baseMonth->month;
            $daysInMonth = $baseMonth->daysInMonth;

            // =========================================
            // PEMASUKAN
            // =========================================

            // Gaji bulanan (tanggal 1) -> masuk Bank
            Transaction::withoutGlobalScopes()->create([
                'user_id'     => $user->id,
                'category_id' => $gaji,
                'type'        => 'income',
                'amount'      => 8_500_000,
                'description' => 'Gaji bulan ' . $baseMonth->translatedFormat('F Y'),
                'date'        => Carbon::create($year, $month, 1),
                'note'        => 'Transfer dari PT Maju Bersama',
                'wallet'      => 'Bank',
            ]);

            // Freelance (acak) -> masuk Bank atau E-Wallet
            if ($monthOffset !== 0 || $now->day >= 10) {
                Transaction::withoutGlobalScopes()->create([
                    'user_id'     => $user->id,
                    'category_id' => $freelance,
                    'type'        => 'income',
                    'amount'      => rand(1, 4) * 500_000,
                    'description' => 'Proyek desain website klien',
                    'date'        => Carbon::create($year, $month, rand(8, 15)),
                    'wallet'      => rand(0, 1) ? 'Bank' : 'E-Wallet',
                ]);
            }

            // Bonus (hanya bulan lalu) -> masuk Bank
            if ($monthOffset === -1) {
                Transaction::withoutGlobalScopes()->create([
                    'user_id'     => $user->id,
                    'category_id' => $bonus,
                    'type'        => 'income',
                    'amount'      => 2_000_000,
                    'description' => 'Bonus kinerja Q2',
                    'date'        => Carbon::create($year, $month, 28),
                    'note'        => 'Apresiasi dari manajemen',
                    'wallet'      => 'Bank',
                ]);
            }

            // Investasi (bulan lalu dan 2 bulan lalu) -> masuk Bank
            if ($monthOffset < 0) {
                Transaction::withoutGlobalScopes()->create([
                    'user_id'     => $user->id,
                    'category_id' => $investasi,
                    'type'        => 'income',
                    'amount'      => rand(2, 6) * 100_000,
                    'description' => 'Return reksa dana',
                    'date'        => Carbon::create($year, $month, rand(20, 28)),
                    'wallet'      => 'Bank',
                ]);
            }

            // =========================================
            // PENGELUARAN — Makanan (paling banyak)
            // =========================================
            $makananItems = [
                ['desc' => 'Makan siang di warung', 'amount' => 25_000],
                ['desc' => 'Sarapan bubur ayam', 'amount' => 15_000],
                ['desc' => 'Kopi dan snack', 'amount' => 35_000],
                ['desc' => 'Makan malam ayam goreng', 'amount' => 40_000],
                ['desc' => 'Beli cemilan minimarket', 'amount' => 28_000],
                ['desc' => 'Makan bersama keluarga', 'amount' => 150_000],
                ['desc' => 'Pesan GoFood mie ayam', 'amount' => 45_000],
                ['desc' => 'Belanja bahan masak', 'amount' => 200_000],
                ['desc' => 'Makan siang nasi padang', 'amount' => 35_000],
                ['desc' => 'Jus buah dan es teh', 'amount' => 22_000],
                ['desc' => 'Pizza delivery weekend', 'amount' => 85_000],
                ['desc' => 'Makan di restoran', 'amount' => 120_000],
            ];

            // Ambil ~10 hari acak dalam sebulan
            $days = array_unique(array_map(fn() => rand(1, $daysInMonth), range(1, 15)));
            sort($days);
            foreach (array_slice($days, 0, 10) as $i => $day) {
                $item = $makananItems[$i % count($makananItems)];
                Transaction::withoutGlobalScopes()->create([
                    'user_id'     => $user->id,
                    'category_id' => $makanan,
                    'type'        => 'expense',
                    'amount'      => $item['amount'],
                    'description' => $item['desc'],
                    'date'        => Carbon::create($year, $month, $day),
                    'wallet'      => rand(0, 3) === 0 ? 'E-Wallet' : 'Cash', // Makanan kebanyakan cash, sesekali e-wallet
                ]);
            }

            // =========================================
            // PENGELUARAN — Transport
            // =========================================
            $transportItems = [
                ['desc' => 'Grab ke kantor', 'amount' => 25_000],
                ['desc' => 'Beli bensin motor', 'amount' => 60_000],
                ['desc' => 'Parkir mall', 'amount' => 10_000],
                ['desc' => 'Gojek pulang kerja', 'amount' => 30_000],
                ['desc' => 'Bensin full tank', 'amount' => 100_000],
            ];

            $tDays = array_unique(array_map(fn() => rand(1, $daysInMonth), range(1, 8)));
            foreach (array_slice($tDays, 0, 5) as $i => $day) {
                $item = $transportItems[$i % count($transportItems)];
                Transaction::withoutGlobalScopes()->create([
                    'user_id'     => $user->id,
                    'category_id' => $transport,
                    'type'        => 'expense',
                    'amount'      => $item['amount'],
                    'description' => $item['desc'],
                    'date'        => Carbon::create($year, $month, $day),
                    'wallet'      => $item['desc'] === 'Grab ke kantor' || $item['desc'] === 'Gojek pulang kerja' ? 'E-Wallet' : 'Cash',
                ]);
            }

            // =========================================
            // PENGELUARAN — Tagihan (tanggal tetap)
            // =========================================
            Transaction::withoutGlobalScopes()->create([
                'user_id'     => $user->id,
                'category_id' => $tagihan,
                'type'        => 'expense',
                'amount'      => 350_000,
                'description' => 'Bayar listrik PLN',
                'date'        => Carbon::create($year, $month, 5),
                'note'        => 'Token listrik rumah',
                'wallet'      => 'E-Wallet',
            ]);

            Transaction::withoutGlobalScopes()->create([
                'user_id'     => $user->id,
                'category_id' => $tagihan,
                'type'        => 'expense',
                'amount'      => 150_000,
                'description' => 'Bayar air PDAM',
                'date'        => Carbon::create($year, $month, 7),
                'wallet'      => 'Bank',
            ]);

            Transaction::withoutGlobalScopes()->create([
                'user_id'     => $user->id,
                'category_id' => $internet,
                'type'        => 'expense',
                'amount'      => 299_000,
                'description' => 'Indihome internet bulanan',
                'date'        => Carbon::create($year, $month, 10),
                'wallet'      => 'Bank',
            ]);

            // =========================================
            // PENGELUARAN — Belanja
            // =========================================
            Transaction::withoutGlobalScopes()->create([
                'user_id'     => $user->id,
                'category_id' => $belanja,
                'type'        => 'expense',
                'amount'      => rand(2, 6) * 100_000,
                'description' => 'Belanja bulanan Indomaret',
                'date'        => Carbon::create($year, $month, rand(12, 16)),
                'wallet'      => 'E-Wallet',
            ]);

            if ($monthOffset !== 0 || $now->day >= 20) {
                Transaction::withoutGlobalScopes()->create([
                    'user_id'     => $user->id,
                    'category_id' => $belanja,
                    'type'        => 'expense',
                    'amount'      => rand(1, 3) * 150_000,
                    'description' => 'Beli baju di Shopee',
                    'date'        => Carbon::create($year, $month, min($daysInMonth, rand(18, 25))),
                    'wallet'      => 'E-Wallet',
                ]);
            }

            // =========================================
            // PENGELUARAN — Hiburan
            // =========================================
            Transaction::withoutGlobalScopes()->create([
                'user_id'     => $user->id,
                'category_id' => $hiburan,
                'type'        => 'expense',
                'amount'      => 59_000,
                'description' => 'Netflix subscription',
                'date'        => Carbon::create($year, $month, 3),
                'wallet'      => 'E-Wallet',
            ]);

            if (rand(0, 1)) {
                Transaction::withoutGlobalScopes()->create([
                    'user_id'     => $user->id,
                    'category_id' => $hiburan,
                    'type'        => 'expense',
                    'amount'      => rand(4, 8) * 25_000,
                    'description' => 'Nonton bioskop',
                    'date'        => Carbon::create($year, $month, rand(14, 20)),
                    'note'        => 'CGV Cinemas',
                    'wallet'      => 'E-Wallet',
                ]);
            }

            // =========================================
            // PENGELUARAN — Kesehatan (kadang-kadang)
            // =========================================
            if (rand(0, 2) > 0) {
                Transaction::withoutGlobalScopes()->create([
                    'user_id'     => $user->id,
                    'category_id' => $kesehatan,
                    'type'        => 'expense',
                    'amount'      => rand(3, 10) * 25_000,
                    'description' => 'Beli vitamin dan suplemen',
                    'date'        => Carbon::create($year, $month, rand(10, 25)),
                    'wallet'      => 'Cash',
                ]);
            }

            // =========================================
            // PENGELUARAN — Pendidikan (bulan-bulan tertentu)
            // =========================================
            if ($monthOffset === -2) {
                Transaction::withoutGlobalScopes()->create([
                    'user_id'     => $user->id,
                    'category_id' => $pendidikan,
                    'type'        => 'expense',
                    'amount'      => 500_000,
                    'description' => 'Kursus online React.js',
                    'date'        => Carbon::create($year, $month, rand(5, 15)),
                    'note'        => 'Udemy - React 18 Complete Course',
                    'wallet'      => 'Bank',
                ]);
            }
        }
    }
}
