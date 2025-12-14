<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrainingLocation extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'address', 'city'];

    public function sessions()
    {
        return $this->hasMany(TrainingSession::class, 'location_id');
    }
}
