<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $table = 'attendance';
    protected $primaryKey = 'attendance_id';

    public $timestamps = true; // If your table does not have created_at/updated_at

    protected $fillable = [
        'student_id',
        'school_id',
        'school_std_id',
        'school_section_id',
        'date',
        'status',
        'remarks',
        'recorded_by',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    // Relationships

    public function student()
    {
        // The foreign key is 'student_id', the local key on Student is 'student_id'
        return $this->belongsTo(Student::class, 'student_id', 'student_id');
    }

    public function section()
    {
        // The foreign key is 'school_section_id', the local key on SchoolSection is 'school_section_id'
        return $this->belongsTo(SchoolSection::class, 'sec_id', 'sec_id');
    }

    public function standard()
    {
        // The foreign key is 'school_std_id', the local key on SchoolStandard is 'school_std_id'
        return $this->belongsTo(SchoolStandard::class, 'std_id', 'std_id');
    }

    public function recordedBy()
    {
        // The foreign key is 'recorded_by', the local key on User is 'id'
        return $this->belongsTo(User::class, 'recorded_by', 'id');
    }
}
