<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Character extends Model
{
    protected $fillable = [
        'name',
        'level',
    ];

    public function scopeMine($query)
    {
        $user = Auth::user();
        $userId = $user->id;
        return $query->where('user_id', $userId);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function inventoryMovements()
    {
        return $this->hasMany(InventoryMovement::class);
    }
}
