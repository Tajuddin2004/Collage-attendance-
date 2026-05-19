<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AttendanceAlert extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'subject_id',
        'attendance_percentage',
        'alert_type',
        'triggered_at',
        'acknowledged',
    ];

    protected $casts = [
        'attendance_percentage' => 'decimal:2',
        'triggered_at' => 'datetime',
        'acknowledged' => 'boolean',
    ];

    // Relationships
    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    // Scopes
    public function scopeUnacknowledged($query)
    {
        return $query->where('acknowledged', false);
    }

    // Helper Methods
    public function acknowledge()
    {
        $this->update(['acknowledged' => true]);
    }
}

