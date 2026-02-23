<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class FriendCharacter extends Model
{
    protected $connection = 'mongodb';

    protected $fillable = [
        'name',
        'avatar',
        'category_id',
        'system_prompt',
        'greeting'
    ];
}