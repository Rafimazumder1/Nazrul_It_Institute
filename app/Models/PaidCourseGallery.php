<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaidCourseGallery extends Model
{

    protected $fillable = [

        'paid_course_id',

        'image'

    ];

    public function course()
    {

        return $this->belongsTo(

            PaidCourse::class,

            'paid_course_id'

        );

    }

}