<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Comment extends Model
{
    protected $onnection = 'mongodb';
    protected $table = 'comments';

    protected $fillable = [
        'comment',
        'user_id',
        'post_id',
    ];

    public function user()
    {
        return $this->belongsTo(related: User::class);
    }

    public function post()
    {
        return $this->belongsTo(related: Post::class);
    }
}
