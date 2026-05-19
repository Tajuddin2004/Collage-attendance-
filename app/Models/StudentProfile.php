<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentProfile extends Model
{
    protected $table = 'student_profiles';

    protected $fillable = [
        'user_id',
        'enrollment_number',
        'first_name',
        'last_name',
        'roll_number',
        'phone',
        'dob',
        'address',
        'profile_photo',
        'department_id',
        'class_id',
        'lab_batch_id',
        'semester',
        'academic_year',
        'status',
    ];

    protected $casts = [
        'dob' => 'date',
    ];

    /** The user account linked to this profile (null until student signs up) */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    public function class()
    {
        return $this->belongsTo(ClassModel::class, 'class_id');
    }

    public function labBatch()
    {
        return $this->belongsTo(\App\Models\LabBatch::class, 'lab_batch_id');
    }

    /** Convenience: full name */
    public function getFullNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->last_name}");
    }

    /** Check if the student has a linked auth account */
    public function hasAccount(): bool
    {
        return !is_null($this->user_id);
    }
}
