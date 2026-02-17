<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Interest extends Model
{
    protected $guarded = ['id'];

    public function house()
    {
        return $this->belongsTo(House::class);
    }

    public function bank()
    {
        return $this->belongsTo(Bank::class);
    }
}
