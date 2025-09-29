<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("
            CREATE OR REPLACE VIEW view_divisi_pegawai AS
            SELECT
                p.id_peg,
                p.nama,
                p.email,
                d.id_div,
                d.nama_div,
                d.anggaran
            FROM
                pegawai AS p
            INNER JOIN
                divisi AS d ON p.id_div = d.id_div
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("DROP VIEW IF EXISTS view_divisi_pegawai");
    }
};
