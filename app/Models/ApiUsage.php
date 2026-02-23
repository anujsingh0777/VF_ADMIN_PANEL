<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class ApiUsage  extends Model
{
    protected $connection = 'mongodb';
    protected $fillable = [
        'openai_key',
        'hf_key',
        'model',
        'temperature'
    ]; 
}


