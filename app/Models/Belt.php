<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Belt extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'level_order'];

    public function athletes()
    {
        return $this->hasMany(Athlete::class, 'current_belt_id');
    }
}
