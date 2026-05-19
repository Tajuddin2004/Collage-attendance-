<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentEnrollment extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'class_id',
        'lab_batch_id',
        'enrollment_number',
        'roll_number',
        'academic_year',
        'semester',
        'status',
        'enrolled_at',
    ];

    protected $casts = [
        'enrolled_at' => 'datetime',
    ];

    // Relationships
    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function classModel()
    {
        return $this->belongsTo(ClassModel::class, 'class_id');
    }

    /** Lab batch (e.g. C2) — null until admin assigns */
    public function labBatch()
    {
        return $this->belongsTo(LabBatch::class, 'lab_batch_id');
    }

    public function department()
    {
        return $this->hasOneThrough(
            Department::class,
            ClassModel::class,
            'id',         // ClassModel PK
            'id',         // Department PK
            'class_id',   // Local FK
            'department_id' // ClassModel FK
        );
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }
}

