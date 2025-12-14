<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Athlete extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'date_of_birth',
        'gender',
        'current_belt_id',
        'coach_id',
        'is_active'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function coach()
    {
        return $this->belongsTo(Coach::class);
    }

    public function belt()
    {
        return $this->belongsTo(Belt::class, 'current_belt_id');
    }

    public function parents()
    {
        return $this->belongsToMany(ParentProfile::class, 'athlete_parent', 'athlete_id', 'parent_id')
            ->withPivot(['relation'])
            ->withTimestamps();
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function achievements()
    {
        return $this->hasMany(Achievement::class);
    }

    public function beltProgressions()
    {
        return $this->hasMany(BeltProgression::class);
    }
}
