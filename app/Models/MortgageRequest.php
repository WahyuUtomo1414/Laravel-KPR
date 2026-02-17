<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MortgageRequest extends Model
{
    protected $guarded = ['id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function house()
    {
        return $this->belongsTo(House::class);
    }

    public function interest()
    {
        return $this->belongsTo(Interest::class);
    }

    public function installments()
    {
        return $this->hasMany(Installment::class);
    }
}
