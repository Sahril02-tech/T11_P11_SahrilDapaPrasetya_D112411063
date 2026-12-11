<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    protected $fillable = [
        'user_id', 'post_id', 'comment'
    ];

    // Relasi: Comment ditulis oleh 1 User
    public function user()
    {
        return $this->belongsTo('App\Models\User');
    }

    // Relasi: Comment berada pada 1 Post
    public function post()
    {
        return $this->belongsTo('App\Models\Post');
    }
}