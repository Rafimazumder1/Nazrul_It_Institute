<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaidCourse extends Model
{

    protected $fillable = [

        'category_id',

        'type_id',

        'mentor_id',

        'course_mode',

        'course_heading',

        'slug',

        'course_slogan',

        'banner',

        'thumbnail',

        'course_pdf',

        'course_fee',

        'discount_amount',

        'discount_percentage',

        'final_fee',

        'duration',

        'student_seat',

        'language',

        'course_level',

        'course_info',

        'prerequisite',

        'material_included',
        'why_learn',

'career_opportunity',

'faq',

        'promo_video',

        'meta_title',

        'meta_description',

        'meta_keywords',

        'status'

    ];


    /*
    |--------------------------------------------------------------------------
    | Category Relation
    |--------------------------------------------------------------------------
    */

    public function category()
    {

        return $this->belongsTo(

            PaidCourseCategory::class,

            'category_id'

        );
    }


    /*
    |--------------------------------------------------------------------------
    | Type Relation
    |--------------------------------------------------------------------------
    */

    public function type()
    {

        return $this->belongsTo(

            PaidCourseType::class,

            'type_id'

        );
    }


    /*
    |--------------------------------------------------------------------------
    | Mentor Relation
    |--------------------------------------------------------------------------
    */

    public function mentor()
    {

        return $this->belongsTo(

            Mentor::class,

            'mentor_id'

        );
    }

    /*
|--------------------------------------------------------------------------
| Gallery Relation
|--------------------------------------------------------------------------
*/

    public function galleries()
    {

        return $this->hasMany(

            PaidCourseGallery::class,

            'paid_course_id'

        );
    }

    public function features()
    {

        return $this->hasMany(

            PaidCourseFeature::class,

            'paid_course_id'

        );
    }
}