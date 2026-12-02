<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Town extends Model
{
    public function county()
    {
        return $this->belongsTo(County::class);
    }

    public function stores()
    {
        return $this->hasMany(Store::class);
    }
}
