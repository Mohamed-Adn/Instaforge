<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Post extends Model
{

    protected $connection = 'mongodb';
    protected $table = 'posts';

    protected $fillable = [
        'caption',
        'image_url',
        'image_path',
        'user_id',
    ];

    public function user()
    {
        return $this->belongsTo(related: User::class);
    }

    public function likes()
    {
        return $this->hasMany(related: Like::class);
    }

    public function comments()
    {
        return $this->hasMany(related: Comments::class);
    }
}
