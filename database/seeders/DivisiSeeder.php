<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DivisiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('divisi')->insert([
            ['id_div' => 1, 'nama_div' => 'IT', 'anggaran' => 1000000, 'created_at' => now(), 'updated_at' => now()],
            ['id_div' => 2, 'nama_div' => 'HR', 'anggaran' => 500000, 'created_at' => now(), 'updated_at' => now()],
            ['id_div' => 3, 'nama_div' => 'Finance', 'anggaran' => 1450000, 'created_at' => now(), 'updated_at' => now()],
            ['id_div' => 4, 'nama_div' => 'Marketing', 'anggaran' => 650000, 'created_at' => now(), 'updated_at' => now()],
            ['id_div' => 5, 'nama_div' => 'Sales', 'anggaran' => 900000, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
