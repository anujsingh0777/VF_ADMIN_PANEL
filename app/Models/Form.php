<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Form extends Model
{
    protected $fillable = ['title','is_active','schema','category'];

}
