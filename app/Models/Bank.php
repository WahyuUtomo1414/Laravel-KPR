<?php

namespace App\Models;

use App\Traits\AuditedBySoftDelete;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

class Bank extends Model
{
    use HasFactory, Notifiable, AuditedBySoftDelete, SoftDeletes;

    protected $table = 'banks';
    protected $guarded = ['id'];

    public function interests()
    {
        return $this->hasMany(Interest::class);
    }
}
