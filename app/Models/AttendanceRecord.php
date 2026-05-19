<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AttendanceRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'session_id',
        'student_id',
        'marked_at',
        'router_mac_address',
        'device_info',
        'latitude',
        'longitude',
        'status',
        'marked_by',
        'is_valid',
    ];

    protected $casts = [
        'marked_at' => 'datetime',
        'device_info' => 'array',
        'is_valid' => 'boolean',
    ];

    // Relationships
    public function session()
    {
        return $this->belongsTo(AttendanceSession::class, 'session_id');
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function markedBy()
    {
        return $this->belongsTo(User::class, 'marked_by');
    }

    // Helper Methods
    public function isPresent()
    {
        return $this->status === 'present';
    }

    public function wasManuallyMarked()
    {
        return $this->status === 'manually_marked';
    }
}

