<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParentProfile extends Model
{
    use HasFactory;

    protected $table = 'parents';

    protected $fillable = ['user_id', 'phone'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function athletes()
    {
        return $this->belongsToMany(Athlete::class, 'athlete_parent', 'parent_id', 'athlete_id')
            ->withPivot(['relation'])
            ->withTimestamps();
    }
}
