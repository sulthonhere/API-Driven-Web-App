<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // KITA PAKAI KONEKSI KHUSUS DI SINI
        Schema::connection('sqlite_audit')->create('logs', function (Blueprint $table) {
            // SQLite otomatis menganggap id sebagai INTEGER PRIMARY KEY AUTOINCREMENT
            $table->id(); 
            
            // Kolom data
            $table->text('activity'); // Menggunakan text agar muat banyak
            
            // Created_at & Updated_at
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('sqlite_audit')->dropIfExists('logs');
    }
};
