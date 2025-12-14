<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AthleteDue extends Model
{
    use HasFactory;

    protected $fillable = ['athlete_id', 'year', 'month', 'amount', 'status'];

    public function athlete()
    {
        return $this->belongsTo(Athlete::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class, 'athlete_due_id');
    }
}
