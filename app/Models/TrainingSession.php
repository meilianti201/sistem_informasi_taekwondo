<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrainingSession extends Model
{
    use HasFactory;

    protected $fillable = ['coach_id', 'location_id', 'start_at', 'end_at', 'title', 'notes'];

    protected $casts = [
        'start_at' => 'datetime',
        'end_at' => 'datetime',
    ];

    public function coach()
    {
        return $this->belongsTo(Coach::class);
    }

    public function location()
    {
        return $this->belongsTo(TrainingLocation::class, 'location_id');
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }
}
