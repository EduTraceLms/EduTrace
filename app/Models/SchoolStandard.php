<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SchoolStandard extends Model
{
    use HasFactory;

    protected $primaryKey = 'std_id';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'school_id',
        'standard_name',
        'sequence_no',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function school()
    {
        return $this->belongsTo(School::class, 'school_id');
    }
}


