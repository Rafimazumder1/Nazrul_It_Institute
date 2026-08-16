<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaidCourseCategory extends Model
{
    protected $fillable = [

        'name',

        'slug',

        'status'

    ];

    public function courseTypes()
    {
        return $this->hasMany(PaidCourseType::class,'category_id');
    }

    public function courses()
    {
        return $this->hasMany(PaidCourse::class,'category_id');
    }
}