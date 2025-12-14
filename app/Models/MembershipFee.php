<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MembershipFee extends Model
{
    use HasFactory;

    protected $fillable = ['amount', 'effective_from', 'effective_to', 'notes'];

    protected $casts = [
        'effective_from' => 'date',
        'effective_to' => 'date',
    ];
}
