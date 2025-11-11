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
        'user_id',
        'school_id',
        'admission_no',
        'registration_no',
        'enrollment_date',
        'status',
        'first_name',
        'middle_name',
        'last_name',
        'gender',
        'dob',
        'blood_group',
        'religion',
        'category',
        'nationality',
        'aadhar_no',
        'birth_certificate_no',
        'phone_number',
        'alt_phone_number',
        'email',
        'address',
        'city',
        'state',
        'pincode',
        'country',
        'class',
        'section',
        'previous_school',
        'medium_of_instruction',
        'stream',
        'house',
        'father_name',
        'father_phone',
        'father_email',
        'father_occupation',
        'mother_name',
        'mother_phone',
        'mother_email',
        'mother_occupation',
        'guardian_name',
        'guardian_relation',
        'guardian_phone',
        'guardian_email',
        'guardian_address',
        'medical_conditions',
        'disability_status',
        'emergency_contact_name',
        'emergency_contact_relation',
        'emergency_contact_phone',
        'photo',
        'aadhar_card_copy',
        'birth_certificate_copy',
        'transfer_certificate_copy',
        'report_card_copy',
        'address_proof_copy'
    ];

    
    // If you don't want timestamps, set this to false
    // public $timestamps = false;
    
    // Alternatively, if you want to use different timestamp column names:
    // const CREATED_AT = 'creation_date';
    // const UPDATED_AT = 'last_update';
}