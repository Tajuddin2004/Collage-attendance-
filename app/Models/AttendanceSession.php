<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AttendanceSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'faculty_id',
        'class_id',
        'subject_id',
        'classroom_id',
        'session_date',
        'session_type',
        'qr_code_data',
        'qr_image_path',
        'start_time',
        'end_time',
        'is_active',
        'closed_at',
        'total_students',
        'present_count',
    ];

    protected $casts = [
        'session_date' => 'date',
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'closed_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    // Relationships
    public function faculty()
    {
        return $this->belongsTo(User::class, 'faculty_id');
    }

    public function classModel()
    {
        return $this->belongsTo(ClassModel::class, 'class_id');
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }

    public function attendanceRecords()
    {
        return $this->hasMany(AttendanceRecord::class, 'session_id');
    }

    // Helper Methods
    public function getAttendancePercentageAttribute()
    {
        if ($this->total_students == 0) return 0;
        return round(($this->present_count / $this->total_students) * 100, 2);
    }

    public function isActive()
    {
        return $this->is_active && !$this->closed_at;
    }
}

