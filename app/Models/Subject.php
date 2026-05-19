<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    use HasFactory;

    protected $fillable = [
        'subject_name',
        'subject_code',
        'department_id',
        'semester',
        'credits',
    ];

    // Relationships
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function attendanceSessions()
    {
        return $this->hasMany(AttendanceSession::class);
    }

    public function attendanceAlerts()
    {
        return $this->hasMany(AttendanceAlert::class);
    }

    public function classes()
    {
        return $this->belongsToMany(ClassModel::class, 'class_subject_faculty')
            ->withPivot('faculty_id', 'academic_year')
            ->withTimestamps();
    }
}

