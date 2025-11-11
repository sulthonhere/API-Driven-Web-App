<?php

namespace App\Models;

use Illuminate\Database\QueryException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphOne;

class Article extends Model
{
    // protected $table = 'pegawai';
    protected $primaryKey = 'id';

    protected $guarded = [
        'id'
    ];

    public function comment(): MorphOne
    {
        return $this->morphOne(Comment::class, 'commentable');
    }

    protected static function boot()
    {
        parent::boot();

        // 1. Dengarkan event 'deleting' (SEBELUM dihapus)
        static::deleting(function ($article) {
            
            // 2. Cek apakah ada komentar terkait
            if ($article->comment()->exists()) {
                
                // 3. Jika ada, gagalkan proses penghapusan
                // Kamu bisa melempar Exception (lebih disarankan)
                // throw new \Exception("Tidak dapat menghapus article karena masih memiliki komentar.");

                // Atau, cukup kembalikan false untuk menghentikannya
                return false; 
            }
        });
    }
}
