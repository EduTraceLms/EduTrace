<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SidebarMenu extends Model
{
    protected $primaryKey = 'menu_id';
    public $incrementing = true;
    protected $keyType = 'int';
    
    protected $table = 'sidebar_menus';
    
    public $timestamps = true;

    protected $fillable = [
        'menu_name',
        'menu_url',
        'menu_icon',
        'parent_id',
        'order_no',
        'is_active'
    ];
    
}