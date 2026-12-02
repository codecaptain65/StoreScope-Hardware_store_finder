<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
//deleted $fillable author_name

class Review extends Model
{
    protected $fillable = ['store_id', 'user_id', 'reviewer_name', 'rating', 'comment', 'status', 'reviewed_at'];

    protected $casts = [
        'reviewed_at' => 'datetime',
    ];

    public function store()
    {
        return $this->belongsTo(Store::class);
    }
}