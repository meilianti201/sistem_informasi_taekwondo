<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BeltProgression extends Model
{
    use HasFactory;

    protected $fillable = ['athlete_id', 'from_belt_id', 'to_belt_id', 'exam_date', 'approved_by', 'notes'];

    protected $casts = [
        'exam_date' => 'date',
    ];

    public function athlete()
    {
        return $this->belongsTo(Athlete::class);
    }

    public function fromBelt()
    {
        return $this->belongsTo(Belt::class, 'from_belt_id');
    }

    public function toBelt()
    {
        return $this->belongsTo(Belt::class, 'to_belt_id');
    }

    public function approver()
    {
        return $this->belongsTo(Coach::class, 'approved_by');
    }
}
