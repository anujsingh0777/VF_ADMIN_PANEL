<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Chat extends Model
{
    protected $connection = 'mongodb';
    protected $fillable = [
        'user_id',
        'character_id',
        'messages'
    ];
}
