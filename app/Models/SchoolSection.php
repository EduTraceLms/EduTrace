<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SchoolSection extends Model
{
    use HasFactory;
    protected $primaryKey = 'sec_id';


    protected $fillable = [
        'school_id',
        'standard_id',
        'section_name',
        'sequence_no',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function standard()
    {
        return $this->belongsTo(SchoolStandard::class, 'standard_id');
    }

    public function school()
    {
        return $this->belongsTo(School::class, 'school_id');
    }
}


