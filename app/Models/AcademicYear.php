<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AcademicYear extends Model
{
    protected $table = 'academic_years';

    protected $primaryKey = 'academic_id';

    public $incrementing = true;

    protected $keyType = 'int';

    protected $fillable = [
        'school_id',
        'year_tag',
        'start_date',
        'end_date',
        'status',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'status' => 'boolean',
        'school_id' => 'integer',
    ];
}
