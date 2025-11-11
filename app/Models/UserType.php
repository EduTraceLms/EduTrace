<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserType extends Model
{
    protected $table = 'user_types';
    protected $primaryKey = 'user_type_id';

    protected $fillable = [
        'type_name',
        'description',
        'status',
    ];

    public $timestamps = true;
}
