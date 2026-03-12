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
        'greeting_message',
        'title',
        'status',
        'serial_no',
    'is_active',
    
    ];
    // Relationship
    public function category()
    {
        return $this->belongsTo(FriendCategory::class, 'category_id', '_id');
    }
}