<?php

namespace App\Models;

use App\Traits\AuditedBySoftDelete;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

class HousePhoto extends Model
{
    use HasFactory, Notifiable, AuditedBySoftDelete, SoftDeletes;

    protected $table = 'house_photos';
    protected $guarded = ['id'];

    public function house()
    {
        return $this->belongsTo(House::class);
    }
}
