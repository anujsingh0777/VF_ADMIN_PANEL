<?php

namespace App\Models;

use MongoDB\Laravel\Auth\User as Authenticatable;

class AdminUser extends Authenticatable
{
    protected $connection = 'mongodb';
    protected $collection = 'admin_users';
    protected $guarded = [];
    // protected $fillable = [
    //     'name',
    //     'email',
    //     'password',
    //     'is_active'
    // ];

    protected $casts = [
        'is_active' => 'boolean'
    ];
}