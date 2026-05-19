<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LabBatch extends Model
{
    use HasFactory;

    protected $table = 'lab_batches';

    protected $fillable = [
        'class_id',
        'batch_name',
        'max_students',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // ── Relationships ─────────────────────────────────────────────────────

    /** The parent lecture class this batch belongs to */
    public function classModel()
    {
        return $this->belongsTo(ClassModel::class, 'class_id');
    }

    /** Students assigned to this lab batch */
    public function enrollments()
    {
        return $this->hasMany(StudentEnrollment::class, 'lab_batch_id');
    }

    public function students()
    {
        return $this->belongsToMany(User::class, 'student_enrollments', 'lab_batch_id', 'student_id')
                    ->withPivot('enrollment_number', 'roll_number', 'status')
                    ->withTimestamps();
    }

    // ── Helpers ───────────────────────────────────────────────────────────

    /** Full label e.g. "CE Sem3-C · Batch C2" */
    public function getFullLabelAttribute(): string
    {
        $class = $this->classModel;
        return $class
            ? "{$class->class_name} · Batch {$this->batch_name}"
            : "Batch {$this->batch_name}";
    }

    public function getCurrentStrengthAttribute(): int
    {
        return $this->enrollments()->count();
    }
}
