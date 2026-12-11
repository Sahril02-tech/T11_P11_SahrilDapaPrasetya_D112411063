<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $fillable = [
        'user_id', 'bio', 'phone', 'address'
    ];

    // Relasi One-to-One: Profile dimiliki oleh 1 User
    public function user()
    {
        return $this->belongsTo('App\Models\User');
    }
}