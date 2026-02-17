<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Installment extends Model
{
    protected $guarded = ['id'];

    public function mortgageRequest()
    {
        return $this->belongsTo(MortgageRequest::class);
    }
}
