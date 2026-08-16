<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaidCourseType extends Model
{
    protected $fillable = [

        'category_id',

        'name',

        'slug',

        'description',

        'serial',

        'status'

    ];

    // Category Relation

    public function category()
    {
        return $this->belongsTo(
            PaidCourseCategory::class,
            'category_id'
        );
    }

    // Paid Course Relation

    public function courses()
    {
        return $this->hasMany(
            PaidCourse::class,
            'type_id'
        );
    }
}