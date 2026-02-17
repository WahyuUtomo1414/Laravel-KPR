<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    protected $guarded = ['id'];

    public function houses()
    {
        return $this->hasMany(House::class);
    }
}
