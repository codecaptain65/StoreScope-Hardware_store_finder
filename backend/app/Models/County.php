<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class County extends Model
{
    public function towns()
    {
        return $this->hasMany(Town::class);
    }
}
