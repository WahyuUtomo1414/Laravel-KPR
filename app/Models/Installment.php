<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Installment extends Model
{
    use HasFactory, Notifiable;

    protected $table = 'installments';
    protected $guarded = ['id'];

    public function mortgageRequest()
    {
        return $this->belongsTo(MortgageRequest::class);
    }
}
