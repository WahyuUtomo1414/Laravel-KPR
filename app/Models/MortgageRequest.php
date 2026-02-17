<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class MortgageRequest extends Model
{
    use HasFactory, Notifiable;

    protected $table = 'mortgage_requests';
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
