<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolProfile extends Model
{
    protected $fillable = [
        'title',
        'history',
        'vision',
        'mission',
        'image_url',
    ];
    //
}
