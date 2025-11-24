<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Transaction;
use App\Models\AuditLog;

class MultiDbSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        // Loop untuk membuat 10 data dummy sekaligus
        for ($i = 1; $i <= 10; $i++) {

            // 1. Masuk MySQL
            $user = User::create([
                'name' => "User Ke-$i",
                'email' => "user$i@test.com",
                'password' => bcrypt('12345678')
            ]);

            // 2. Masuk PostgreSQL
            Transaction::create([
                'amount' => rand(10000, 500000), // Angka random
                'details' => "Transaksi otomatis dari Seeder untuk user $i"
            ]);

            // 3. Masuk SQLite
            AuditLog::create([
                'activity' => "Seeder menjalankan input data ke-$i"
            ]);
        }
    }
}
