<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = ['athlete_due_id', 'paid_amount', 'paid_at', 'method', 'reference', 'recorded_by'];

    protected $casts = [
        'paid_at' => 'datetime',
    ];

    public function due()
    {
        return $this->belongsTo(AthleteDue::class, 'athlete_due_id');
    }

    public function recorder()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
