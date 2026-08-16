<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaidCourseFeature extends Model
{

    protected $fillable = [

        'paid_course_id',

        'type',

        'icon',

        'title',

        'serial'

    ];

    public function course()
    {

        return $this->belongsTo(

            PaidCourse::class,

            'paid_course_id'

        );

    }

}