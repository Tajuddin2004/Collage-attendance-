<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClassModel extends Model
{
    use HasFactory;

    protected $table = 'classes';

    protected $fillable = [
        'class_name',
        'semester',
        'year',
        'department_id',
        'division',
        'academic_year',
    ];

    protected $appends = ['display_name'];

    /** e.g.  "CE Sem3-C"  or  "IT Sem6-B" */
    public function getDisplayNameAttribute(): string
    {
        return $this->class_name;
    }

    // Relationships
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function studentEnrollments()
    {
        return $this->hasMany(StudentEnrollment::class, 'class_id');
    }

    public function attendanceSessions()
    {
        return $this->hasMany(AttendanceSession::class, 'class_id');
    }

    /** Lab batches under this lecture class */
    public function labBatches()
    {
        return $this->hasMany(LabBatch::class, 'class_id')->orderBy('batch_name');
    }

    public function subjects()
    {
        return $this->belongsToMany(Subject::class, 'class_subject_faculty')
            ->withPivot('faculty_id', 'academic_year')
            ->withTimestamps();
    }

    public function students()
    {
        return $this->belongsToMany(User::class, 'student_enrollments', 'class_id', 'student_id')
            ->withPivot('enrollment_number', 'roll_number', 'status')
            ->withTimestamps();
    }
}

