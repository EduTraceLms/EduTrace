<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $primaryKey = 'student_id';
    public $incrementing = true;
    protected $keyType = 'int';
    
    // Add table name if it's different from 'students'
    protected $table = 'students';
    
    // Enable timestamps if your table has created_at and updated_at columns
    public $timestamps = true;

    protected $fillable = [
    'first_name',
    'middle_name',
    'last_name',
    'gender',
    'dob',
    'phone_number',
    'email',
    'class',
    'section',
    'admission_no',
    'father_name',
    'mother_name',
    'photo'
];

    
    // If you don't want timestamps, set this to false
    // public $timestamps = false;
    
    // Alternatively, if you want to use different timestamp column names:
    // const CREATED_AT = 'creation_date';
    // const UPDATED_AT = 'last_update';
}