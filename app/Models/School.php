<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class School extends Model
{
    protected $primaryKey = 'school_id';
    public $incrementing = true;
    protected $keyType = 'int';
    
    // Add table name if it's different from 'schools'
    protected $table = 'schools';
    
    // Enable timestamps if your table has created_at and updated_at columns
    public $timestamps = true;

    protected $fillable = [
        'school_name',
        'address',
        'city',
        'state',
        'pincode',
        'country',
        'phone_number',
        'alt_phone_number',
        'email',
        'website_url',
        'principal_name',
        'established_year',
        'affiliation',
        'school_type',
        'total_students',
        'total_teachers',
        'status'
    ];
    
    // If you don't want timestamps, set this to false
    // public $timestamps = false;
    
    // Alternatively, if you want to use different timestamp column names:
    // const CREATED_AT = 'creation_date';
    // const UPDATED_AT = 'last_update';
}