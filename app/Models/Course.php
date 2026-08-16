<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = [

        'course_category_id',
        'title',
        'image',
        'description',
        'duration',
        'trainer',
        'pdf',
        'status'

    ];

    public function category()
    {
        return $this->belongsTo(
            CourseCategory::class,
            'course_category_id'
        );
    }
}