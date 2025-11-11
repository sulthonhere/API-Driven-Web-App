<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphOne;

class Video extends Model
{
    protected $guarded = [
        'id'
    ];
    
    public function comment(): MorphOne
    {
        return $this->morphOne(Comment::class, 'commentable');
    }
}
