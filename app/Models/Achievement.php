<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Achievement extends Model
{
    use HasFactory;

    protected $fillable = ['athlete_id', 'event_name', 'event_date', 'medal', 'category', 'notes'];

    protected $casts = [
        'event_date' => 'date',
    ];

    public function athlete()
    {
        return $this->belongsTo(Athlete::class);
    }
}
