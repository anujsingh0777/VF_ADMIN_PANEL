<?php

namespace App\Models;

use MongoDB\Laravel\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $connection = 'mongodb';
    protected $collection = 'users';

    protected $fillable = [
        'phone',
        'is_logged_in',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_logged_in' => 'boolean',
    ];
}