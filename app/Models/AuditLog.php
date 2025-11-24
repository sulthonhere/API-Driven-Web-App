<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    protected $connection = 'sqlite_audit';
    
    protected $table = 'logs';
    protected $fillable = ['activity'];
}
