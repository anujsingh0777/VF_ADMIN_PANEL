<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class FriendCategory extends Model
{
    protected $connection = 'mongodb';
    protected $fillable = ['name','unique_id','is_active','icon'];
}