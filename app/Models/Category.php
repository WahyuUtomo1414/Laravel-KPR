<?php

namespace App\Models;

use App\Traits\AuditedBySoftDelete;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

class Category extends Model
{
    use HasFactory, Notifiable, AuditedBySoftDelete, SoftDeletes;

    protected $table = 'categories';
    protected $guarded = ['id'];

    public function houses()
    {
        return $this->hasMany(House::class);
    }
}
