<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class HouseFacility extends Model
{
    use HasFactory, Notifiable;

    protected $table = 'house_facilities';
    protected $guarded = ['id'];

    public function house()
    {
        return $this->belongsTo(House::class);
    }

    public function facility()
    {
        return $this->belongsTo(Facility::class);
    }
}
