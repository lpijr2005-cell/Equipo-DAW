<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Player extends Model
{
    protected $fillable = [
        'name',
        'twitter',
        'instagram',
        'twitch',
        'photo',
        'visible',
        'posicion',
        'titular'
    ];

    public function scopeVisible($query)
    {
        return $query->where('visible', 1);
    }
}
