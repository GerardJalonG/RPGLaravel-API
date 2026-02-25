<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class MongoLog extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'logs';

    public $timestamps = false;

    protected $fillable = ['action','user_id','metadata','created_at'];

    protected $casts = [
        'metadata' => 'array',
        'created_at' => 'datetime',
    ];
}