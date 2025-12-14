<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    use HasFactory;

    protected $fillable = ['coach_id', 'title', 'content', 'published_at'];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    public function coach()
    {
        return $this->belongsTo(Coach::class);
    }

    public function recipients()
    {
        return $this->belongsToMany(User::class, 'announcement_user')
            ->withPivot(['read_at'])
            ->withTimestamps();
    }
}
