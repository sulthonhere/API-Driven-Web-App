<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pegawai extends Model
{
    protected $table = 'pegawai';
    protected $primaryKey = 'id_peg';

    protected $fillable = [
        'nama',
        'email',
        'id_div',
    ];
}
