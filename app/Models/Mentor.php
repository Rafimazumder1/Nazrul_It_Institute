<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mentor extends Model
{
    protected $fillable = [

        'mentor_id',
        'name',
        'designation',
        'category',
        'department',
        'phone',
        'email',
        'details',
        'image',
        'status'

    ];
}