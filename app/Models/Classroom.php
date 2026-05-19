<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Classroom extends Model
{
    use HasFactory;

    protected $fillable = [
        'room_number',
        'building',
        'floor',
        'capacity',
    ];

    // Relationships
    public function routers()
    {
        return $this->belongsToMany(Router::class, 'classroom_routers');
    }

    public function attendanceSessions()
    {
        return $this->hasMany(AttendanceSession::class);
    }
}

