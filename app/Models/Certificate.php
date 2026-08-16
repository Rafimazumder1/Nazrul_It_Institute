<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    protected $fillable = [

        'student_id',

        'student_name',

        'course_name',

        'certificate_image',

        'certificate_pdf',

        'status'

    ];
}
