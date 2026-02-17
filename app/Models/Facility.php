<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Facility extends Model
{
    protected $guarded = ['id'];

    public function houses()
    {
        return $this->belongsToMany(House::class, 'house_facilities');
    }
}
