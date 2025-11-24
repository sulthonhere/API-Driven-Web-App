<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $connection = 'pgsql_laporan'; 
    
    protected $table = 'transactions';
    protected $fillable = ['amount', 'details'];
}
