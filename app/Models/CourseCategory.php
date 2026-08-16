<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseCategory extends Model
{
    protected $fillable = [

        'name',
        'slug',
        'status'

    ];

    public function courses()
    {
        return $this->hasMany(Course::class,'course_category_id');

    }
}