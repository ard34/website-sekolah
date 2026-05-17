<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolProfile extends Model
{
    protected $fillable = [
        'school_name',
        'npsn',
        'name',
        'logo',
        'school_photo',
        'hero_image',
        'description',
        'history',
        'vision',
        'mission',
        'academic_info',
        'address',
        'phone',
        'email',
        'headmaster_name',
        'headmaster_message',
        'website',
        'maps_embed',
        'map_embed_url',
    ];
}
