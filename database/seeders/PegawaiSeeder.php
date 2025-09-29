<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PegawaiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('pegawai')->insert([
            ['id_peg' => 1, 'nama' => 'Arlina Harun', 'email' => 'arlina.harun@example.com', 'id_div' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id_peg' => 2, 'nama' => 'Angga Putra', 'email' => 'angga.putra@example.com', 'id_div' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['id_peg' => 3, 'nama' => 'Ranum Sari', 'email' => 'ranum.sari@example.com', 'id_div' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['id_peg' => 4, 'nama' => 'Rianti Hasna', 'email' => 'rianti.hasna@example.com', 'id_div' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id_peg' => 5, 'nama' => 'Putri Renita', 'email' => 'putri.renita@example.com', 'id_div' => 4, 'created_at' => now(), 'updated_at' => now()],
            ['id_peg' => 6, 'nama' => 'Dian Sastro', 'email' => 'dian.sastro@example.com', 'id_div' => 5, 'created_at' => now(), 'updated_at' => now()],
            ['id_peg' => 7, 'nama' => 'Erlina Dewi', 'email' => 'erlina.dewi@example.com', 'id_div' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['id_peg' => 8, 'nama' => 'Rian Darma', 'email' => 'rian.darma@example.com', 'id_div' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['id_peg' => 9, 'nama' => 'Panji Kelana', 'email' => 'panji.kelana@example.com', 'id_div' => 4, 'created_at' => now(), 'updated_at' => now()],
            ['id_peg' => 10, 'nama' => 'Rendy Arlan', 'email' => 'rendy.arlan@example.com', 'id_div' => 5, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
