<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClassSubjectFaculty extends Model
{
    use HasFactory;

    protected $table = 'class_subject_faculty';

    protected $fillable = [
        'class_id',
        'lab_batch_id',
        'subject_id',
        'faculty_id',
        'academic_year',
        'session_type',
    ];

    // Relationships
    public function classModel()
    {
        return $this->belongsTo(ClassModel::class, 'class_id');
    }

    public function class_model()
    {
        return $this->belongsTo(ClassModel::class, 'class_id');
    }

    public function labBatch()
    {
        return $this->belongsTo(LabBatch::class, 'lab_batch_id');
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function faculty()
    {
        return $this->belongsTo(User::class, 'faculty_id');
    }

    public function isLab(): bool { return $this->session_type === 'lab'; }
}

