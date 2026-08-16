<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mentor;
use App\Models\PaidCourse;
use App\Models\PaidCourseCategory;
use App\Models\PaidCourseFeature;
use App\Models\PaidCourseGallery;
use App\Models\PaidCourseType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PaidCourseController extends Controller
{

    public function index()
    {

        $courses = PaidCourse::with(

            'category',

            'type',

            'mentor'

        )

            ->latest()

            ->get();

        return view(

            'admin.paid-course.course.index',

            compact('courses')

        );
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE
    |--------------------------------------------------------------------------
    */

    public function create()
    {

        // ==========================
        // Paid Course Categories
        // ==========================

        $categories = PaidCourseCategory::where(

            'status',

            1

        )->orderBy('id', 'desc')->get();


        // ==========================
        // Paid Course Types
        // ==========================

        $types = PaidCourseType::where(

            'status',

            1

        )->orderBy('id', 'desc')->get();


        // ==========================
        // Mentors
        // ==========================

        $mentors = Mentor::where(

            'status',

            1

        )->orderBy('name', 'asc')->get();


        // ==========================
        // Return View
        // ==========================

        return view(

            'admin.paid-course.course.create',

            compact(

                'categories',

                'types',

                'mentors'

            )

        );
    }


    /*
|--------------------------------------------------------------------------
| STORE
|--------------------------------------------------------------------------
*/

    public function store(Request $request)
    {

        $request->validate([

            'category_id' => 'required|exists:paid_course_categories,id',

            'type_id' => 'required|exists:paid_course_types,id',

            'mentor_id' => 'required|exists:mentors,id',

            'course_mode' => 'required',

            'course_heading' => 'required|max:255',

            'banner' => 'required|image|mimes:jpg,jpeg,png,webp',

            'thumbnail' => 'required|image|mimes:jpg,jpeg,png,webp',

            'course_pdf' => 'nullable|mimes:pdf',

            'course_fee' => 'required|numeric',

            'discount_amount' => 'nullable|numeric',

            'duration' => 'required',

            'student_seat' => 'required|integer',

            'status' => 'required'

        ]);

        // dd($request->all());


        DB::beginTransaction();

        try {

            /*
        ----------------------------------------
        Discount Calculation
        ----------------------------------------
        */

            $courseFee = $request->course_fee;

            $discount = $request->discount_amount ?? 0;

            $finalFee = $courseFee - $discount;

            if ($courseFee > 0) {

                $discountPercentage =

                    ($discount * 100) / $courseFee;
            } else {

                $discountPercentage = 0;
            }

            /*
        ----------------------------------------
        Banner Upload
        ----------------------------------------
        */

            $banner = null;

            if ($request->hasFile('banner')) {

                $banner =

                    time() . '_banner.' .

                    $request->banner->extension();

                $request->banner->move(

                    public_path(

                        'uploads/paid-course/banner'

                    ),

                    $banner

                );
            }

            /*
        ----------------------------------------
        Thumbnail Upload
        ----------------------------------------
        */

            $thumbnail = null;

            if ($request->hasFile('thumbnail')) {

                $thumbnail =

                    time() . '_thumb.' .

                    $request->thumbnail->extension();

                $request->thumbnail->move(

                    public_path(

                        'uploads/paid-course/thumbnail'

                    ),

                    $thumbnail

                );
            }

            /*
        ----------------------------------------
        PDF Upload
        ----------------------------------------
        */

            $pdf = null;

            if ($request->hasFile('course_pdf')) {

                $pdf =

                    time() . '_course.' .

                    $request->course_pdf->extension();

                $request->course_pdf->move(

                    public_path(

                        'uploads/paid-course/pdf'

                    ),

                    $pdf

                );
            }

            // dd($banner, $thumbnail, $pdf);

            /*
        ----------------------------------------
        Save Course
        ----------------------------------------
        */


            $slug = Str::slug($request->course_heading);

            $originalSlug = $slug;

            $i = 1;

            while (PaidCourse::where('slug', $slug)->exists()) {

                $slug = $originalSlug . '-' . $i;

                $i++;
            }


            $course = PaidCourse::create([

                'category_id' => $request->category_id,

                'type_id' => $request->type_id,

                'mentor_id' => $request->mentor_id,

                'course_mode' => $request->course_mode,

                'course_heading' => $request->course_heading,

                'slug' => $slug,

                'course_slogan' => $request->course_slogan,

                'banner' => $banner,

                'thumbnail' => $thumbnail,

                'course_pdf' => $pdf,

                'course_fee' => $courseFee,

                'discount_amount' => $discount,

                'discount_percentage' => $discountPercentage,

                'final_fee' => $finalFee,

                'duration' => $request->duration,

                'student_seat' => $request->student_seat,

                'language' => $request->language,

                'course_level' => $request->course_level,

                'course_info' => $request->course_info,

                'promo_video' => $request->promo_video,

                'meta_title' => $request->meta_title,

                'meta_description' => $request->meta_description,

                'meta_keywords' => $request->meta_keywords,

                'status' => $request->status

            ]);

            // dd($course);

            // STEP-8B এখান থেকে শুরু হবে
            /*
        ----------------------------------------
        Gallery Upload
        ----------------------------------------
        */

            if ($request->hasFile('gallery')) {

                foreach ($request->file('gallery') as $image) {

                    $galleryName =

                        time() . '_' . uniqid() . '.' .

                        $image->extension();

                    $image->move(

                        public_path(

                            'uploads/paid-course/gallery'

                        ),

                        $galleryName

                    );

                    PaidCourseGallery::create([

                        'paid_course_id' => $course->id,

                        'image' => $galleryName

                    ]);
                }
            }


            /*
        ----------------------------------------
        Material Included
        ----------------------------------------
        */

            if ($request->material_title) {

                foreach ($request->material_title as $key => $title) {

                    if (!empty($title)) {

                        PaidCourseFeature::create([

                            'paid_course_id' => $course->id,

                            'type' => 'feature',

                            'icon' => $request->material_icon[$key],

                            'title' => $title,

                            'serial' => $key + 1

                        ]);
                    }
                }
            }


            /*
        ----------------------------------------
        Prerequisite
        ----------------------------------------
        */

            if ($request->prerequisite_title) {

                foreach ($request->prerequisite_title as $key => $title) {

                    if (!empty($title)) {

                        PaidCourseFeature::create([

                            'paid_course_id' => $course->id,

                            'type' => 'prerequisite',

                            'icon' => $request->prerequisite_icon[$key],

                            'title' => $title,

                            'serial' => $key + 1

                        ]);
                    }
                }
            }
            /*
        ----------------------------------------
        Database Commit
        ----------------------------------------
        */

            DB::commit();

            return redirect()

                ->route('paid.course.index')

                ->with(

                    'success',

                    'Paid Course Added Successfully.'

                );
        } catch (\Exception $e) {

            DB::rollBack();

            /*
        ----------------------------------------
        Delete Uploaded Banner
        ----------------------------------------
        */

            if (

                isset($banner) &&

                $banner &&

                file_exists(

                    public_path(

                        'uploads/paid-course/banner/' . $banner

                    )

                )

            ) {

                unlink(

                    public_path(

                        'uploads/paid-course/banner/' . $banner

                    )

                );
            }

            /*
        ----------------------------------------
        Delete Thumbnail
        ----------------------------------------
        */

            if (

                isset($thumbnail) &&

                $thumbnail &&

                file_exists(

                    public_path(

                        'uploads/paid-course/thumbnail/' . $thumbnail

                    )

                )

            ) {

                unlink(

                    public_path(

                        'uploads/paid-course/thumbnail/' . $thumbnail

                    )

                );
            }

            /*
        ----------------------------------------
        Delete PDF
        ----------------------------------------
        */

            if (

                isset($pdf) &&

                $pdf &&

                file_exists(

                    public_path(

                        'uploads/paid-course/pdf/' . $pdf

                    )

                )

            ) {

                unlink(

                    public_path(

                        'uploads/paid-course/pdf/' . $pdf

                    )

                );
            }

            return back()

                ->withInput()

                ->with(

                    'error',

                    $e->getMessage()

                );
        }
    }






    //     public function store(Request $request)
    // {
    //     /*
    //     |--------------------------------------------------------------------------
    //     | STEP 1: VALIDATION
    //     |--------------------------------------------------------------------------
    //     */

    //     try {

    //         $validated = $request->validate([

    //             'category_id' => 'required|exists:paid_course_categories,id',

    //             'type_id' => 'required|exists:paid_course_types,id',

    //             'mentor_id' => 'required|exists:mentors,id',

    //             'course_mode' => 'required|in:Online,Offline',

    //             'course_heading' => 'required|string|max:255',

    //             'banner' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',

    //             'thumbnail' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',

    //             'course_pdf' => 'nullable|mimes:pdf|max:10240',

    //             'course_fee' => 'required|numeric|min:0',

    //             'discount_amount' => 'nullable|numeric|min:0',

    //             'duration' => 'required|string|max:255',

    //             'student_seat' => 'required|integer|min:1',

    //             'status' => 'required|in:0,1',

    //         ]);

    //     } catch (\Illuminate\Validation\ValidationException $e) {

    //         dd([
    //             'ERROR' => 'VALIDATION ERROR',
    //             'messages' => $e->errors(),
    //             'request_data' => $request->except([
    //                 'banner',
    //                 'thumbnail',
    //                 'course_pdf',
    //                 'gallery'
    //             ]),
    //         ]);
    //     }


    //     /*
    //     |--------------------------------------------------------------------------
    //     | STEP 2: DEBUG REQUEST
    //     |--------------------------------------------------------------------------
    //     |
    //     | আপাতত এই dd() চালিয়ে দেখতে পারো।
    //     | সব ঠিক থাকলে পরে comment করে দিবে।
    //     |
    //     */

    //     // dd($request->all());


    //     /*
    //     |--------------------------------------------------------------------------
    //     | STEP 3: DATABASE TRANSACTION
    //     |--------------------------------------------------------------------------
    //     */

    //     DB::beginTransaction();

    //     $banner = null;
    //     $thumbnail = null;
    //     $pdf = null;

    //     try {

    //         /*
    //         |--------------------------------------------------------------------------
    //         | STEP 4: COURSE FEE CALCULATION
    //         |--------------------------------------------------------------------------
    //         */

    //         $courseFee = (float) $request->course_fee;

    //         $discount = (float) ($request->discount_amount ?? 0);

    //         /*
    //         | Discount course fee-এর চেয়ে বেশি হতে দেওয়া হবে না
    //         */

    //         if ($discount > $courseFee) {
    //             $discount = $courseFee;
    //         }

    //         $finalFee = $courseFee - $discount;

    //         if ($courseFee > 0) {

    //             $discountPercentage = ($discount * 100) / $courseFee;

    //         } else {

    //             $discountPercentage = 0;
    //         }


    //         /*
    //         |--------------------------------------------------------------------------
    //         | STEP 5: CREATE DIRECTORIES
    //         |--------------------------------------------------------------------------
    //         */

    //         $bannerPath = public_path('uploads/paid-course/banner');

    //         $thumbnailPath = public_path('uploads/paid-course/thumbnail');

    //         $pdfPath = public_path('uploads/paid-course/pdf');

    //         $galleryPath = public_path('uploads/paid-course/gallery');


    //         if (!file_exists($bannerPath)) {
    //             mkdir($bannerPath, 0755, true);
    //         }

    //         if (!file_exists($thumbnailPath)) {
    //             mkdir($thumbnailPath, 0755, true);
    //         }

    //         if (!file_exists($pdfPath)) {
    //             mkdir($pdfPath, 0755, true);
    //         }

    //         if (!file_exists($galleryPath)) {
    //             mkdir($galleryPath, 0755, true);
    //         }


    //         /*
    //         |--------------------------------------------------------------------------
    //         | STEP 6: BANNER UPLOAD
    //         |--------------------------------------------------------------------------
    //         */

    //         if ($request->hasFile('banner')) {

    //             $banner = time() . '_' . uniqid() . '_banner.' .
    //                 $request->file('banner')->extension();

    //             $request->file('banner')->move(
    //                 $bannerPath,
    //                 $banner
    //             );
    //         }


    //         /*
    //         |--------------------------------------------------------------------------
    //         | STEP 7: THUMBNAIL UPLOAD
    //         |--------------------------------------------------------------------------
    //         */

    //         if ($request->hasFile('thumbnail')) {

    //             $thumbnail = time() . '_' . uniqid() . '_thumb.' .
    //                 $request->file('thumbnail')->extension();

    //             $request->file('thumbnail')->move(
    //                 $thumbnailPath,
    //                 $thumbnail
    //             );
    //         }


    //         /*
    //         |--------------------------------------------------------------------------
    //         | STEP 8: PDF UPLOAD
    //         |--------------------------------------------------------------------------
    //         */

    //         if ($request->hasFile('course_pdf')) {

    //             $pdf = time() . '_' . uniqid() . '_course.' .
    //                 $request->file('course_pdf')->extension();

    //             $request->file('course_pdf')->move(
    //                 $pdfPath,
    //                 $pdf
    //             );
    //         }


    //         /*
    //         |--------------------------------------------------------------------------
    //         | STEP 9: CREATE PAID COURSE
    //         |--------------------------------------------------------------------------
    //         */

    //         $course = PaidCourse::create([

    //             'category_id' => $request->category_id,

    //             'type_id' => $request->type_id,

    //             'mentor_id' => $request->mentor_id,

    //             'course_mode' => $request->course_mode,

    //             'course_heading' => $request->course_heading,

    //             'slug' => Str::slug($request->course_heading),

    //             'course_slogan' => $request->course_slogan,

    //             'banner' => $banner,

    //             'thumbnail' => $thumbnail,

    //             'course_pdf' => $pdf,

    //             'course_fee' => $courseFee,

    //             'discount_amount' => $discount,

    //             'discount_percentage' => $discountPercentage,

    //             'final_fee' => $finalFee,

    //             'duration' => $request->duration,

    //             'student_seat' => $request->student_seat,

    //             'language' => $request->language,

    //             'course_level' => $request->course_level,

    //             'course_info' => $request->course_info,

    //             'promo_video' => $request->promo_video,

    //             'meta_title' => $request->meta_title,

    //             'meta_description' => $request->meta_description,

    //             'meta_keywords' => $request->meta_keywords,

    //             'status' => $request->status,

    //         ]);


    //         /*
    //         |--------------------------------------------------------------------------
    //         | STEP 10: COURSE CREATED CHECK
    //         |--------------------------------------------------------------------------
    //         */

    //         if (!$course || !$course->id) {

    //             throw new \Exception(
    //                 'Paid Course create করা যায়নি।'
    //             );
    //         }


    //         /*
    //         |--------------------------------------------------------------------------
    //         | STEP 11: GALLERY UPLOAD
    //         |--------------------------------------------------------------------------
    //         */

    //         if ($request->hasFile('gallery')) {

    //             foreach ($request->file('gallery') as $image) {

    //                 if (!$image->isValid()) {
    //                     continue;
    //                 }

    //                 $galleryName = time() . '_' .
    //                     uniqid() . '.' .
    //                     $image->extension();

    //                 $image->move(
    //                     $galleryPath,
    //                     $galleryName
    //                 );

    //                 PaidCourseGallery::create([

    //                     'paid_course_id' => $course->id,

    //                     'image' => $galleryName,

    //                 ]);
    //             }
    //         }


    //         /*
    //         |--------------------------------------------------------------------------
    //         | STEP 12: MATERIAL INCLUDED
    //         |--------------------------------------------------------------------------
    //         */

    //         if ($request->has('material_title')) {

    //             foreach ($request->material_title as $key => $title) {

    //                 if (!empty($title)) {

    //                     PaidCourseFeature::create([

    //                         'paid_course_id' => $course->id,

    //                         'type' => 'feature',

    //                         'icon' => $request->material_icon[$key] ?? null,

    //                         'title' => $title,

    //                         'serial' => $key + 1,

    //                     ]);
    //                 }
    //             }
    //         }


    //         /*
    //         |--------------------------------------------------------------------------
    //         | STEP 13: PREREQUISITE
    //         |--------------------------------------------------------------------------
    //         */

    //         if ($request->has('prerequisite_title')) {

    //             foreach ($request->prerequisite_title as $key => $title) {

    //                 if (!empty($title)) {

    //                     PaidCourseFeature::create([

    //                         'paid_course_id' => $course->id,

    //                         'type' => 'prerequisite',

    //                         'icon' => $request->prerequisite_icon[$key] ?? null,

    //                         'title' => $title,

    //                         'serial' => $key + 1,

    //                     ]);
    //                 }
    //             }
    //         }


    //         /*
    //         |--------------------------------------------------------------------------
    //         | STEP 14: COMMIT
    //         |--------------------------------------------------------------------------
    //         */

    //         DB::commit();


    //         /*
    //         |--------------------------------------------------------------------------
    //         | STEP 15: SUCCESS
    //         |--------------------------------------------------------------------------
    //         */

    //         return redirect()

    //             ->route('paid.course.index')

    //             ->with(
    //                 'success',
    //                 'Paid Course Added Successfully.'
    //             );


    //     } catch (\Throwable $e) {

    //         /*
    //         |--------------------------------------------------------------------------
    //         | ROLLBACK
    //         |--------------------------------------------------------------------------
    //         */

    //         DB::rollBack();


    //         /*
    //         |--------------------------------------------------------------------------
    //         | DELETE BANNER
    //         |--------------------------------------------------------------------------
    //         */

    //         if (
    //             $banner &&
    //             file_exists(
    //                 public_path(
    //                     'uploads/paid-course/banner/' . $banner
    //                 )
    //             )
    //         ) {

    //             unlink(
    //                 public_path(
    //                     'uploads/paid-course/banner/' . $banner
    //                 )
    //             );
    //         }


    //         /*
    //         |--------------------------------------------------------------------------
    //         | DELETE THUMBNAIL
    //         |--------------------------------------------------------------------------
    //         */

    //         if (
    //             $thumbnail &&
    //             file_exists(
    //                 public_path(
    //                     'uploads/paid-course/thumbnail/' . $thumbnail
    //                 )
    //             )
    //         ) {

    //             unlink(
    //                 public_path(
    //                     'uploads/paid-course/thumbnail/' . $thumbnail
    //                 )
    //             );
    //         }


    //         /*
    //         |--------------------------------------------------------------------------
    //         | DELETE PDF
    //         |--------------------------------------------------------------------------
    //         */

    //         if (
    //             $pdf &&
    //             file_exists(
    //                 public_path(
    //                     'uploads/paid-course/pdf/' . $pdf
    //                 )
    //             )
    //         ) {

    //             unlink(
    //                 public_path(
    //                     'uploads/paid-course/pdf/' . $pdf
    //                 )
    //             );
    //         }


    //         /*
    //         |--------------------------------------------------------------------------
    //         | SHOW REAL ERROR
    //         |--------------------------------------------------------------------------
    //         */

    //         dd([

    //             'ERROR' => 'PAID COURSE STORE ERROR',

    //             'MESSAGE' => $e->getMessage(),

    //             'FILE' => $e->getFile(),

    //             'LINE' => $e->getLine(),

    //             'REQUEST_DATA' => $request->except([
    //                 'banner',
    //                 'thumbnail',
    //                 'course_pdf',
    //                 'gallery'
    //             ]),

    //         ]);
    //     }
    // }


    /*
|--------------------------------------------------------------------------
| EDIT
|--------------------------------------------------------------------------
*/

    public function edit($id)
    {

        $course = PaidCourse::with(

            'galleries',

            'features'

        )->findOrFail($id);



        /*
    ----------------------------------------
    Category
    ----------------------------------------
    */

        $categories = PaidCourseCategory::where(

            'status',

            1

        )

            ->orderBy(

                // 'serial',
                'id',

                'ASC'

            )

            ->get();



        /*
    ----------------------------------------
    Type
    ----------------------------------------
    */

        $types = PaidCourseType::where(

            'status',

            1

        )

            ->orderBy(

                // 'serial',

                'id',

                'ASC'

            )

            ->get();



        /*
    ----------------------------------------
    Mentor
    ----------------------------------------
    */

        $mentors = Mentor::where(

            'status',

            1

        )

            ->orderBy(

                'name',

                'ASC'

            )

            ->get();



        /*
    ----------------------------------------
    Material Included
    ----------------------------------------
    */

        $materials = PaidCourseFeature::where(

            'paid_course_id',

            $course->id

        )

            ->where(

                'type',

                'feature'

            )

            ->orderBy(

                'serial',

                'ASC'

            )

            ->get();



        /*
    ----------------------------------------
    Prerequisite
    ----------------------------------------
    */

        $prerequisites = PaidCourseFeature::where(

            'paid_course_id',

            $course->id

        )

            ->where(

                'type',

                'prerequisite'

            )

            ->orderBy(

                'serial',

                'ASC'

            )

            ->get();



        return view(

            'admin.paid-course.course.edit',

            compact(

                'course',

                'categories',

                'types',

                'mentors',

                'materials',

                'prerequisites'

            )

        );
    }


    /*
|--------------------------------------------------------------------------
| UPDATE
|--------------------------------------------------------------------------
*/

    public function update(
        Request $request,
        $id
    ) {

        $course = PaidCourse::findOrFail($id);

        /*
    |--------------------------------------------------------------------------
    | Validation
    |--------------------------------------------------------------------------
    */

        $request->validate([

            'category_id'
            => 'required|exists:paid_course_categories,id',

            'type_id'
            => 'required|exists:paid_course_types,id',

            'mentor_id'
            => 'required|exists:mentors,id',

            'course_mode'
            => 'required',

            'course_heading'
            => 'required|max:255',

            'banner'
            => 'nullable|image|mimes:jpg,jpeg,png,webp',

            'thumbnail'
            => 'nullable|image|mimes:jpg,jpeg,png,webp',

            'course_pdf'
            => 'nullable|mimes:pdf',

            'course_fee'
            => 'required|numeric',

            'discount_amount'
            => 'nullable|numeric',

            'duration'
            => 'required',

            'student_seat'
            => 'required|integer',

            'status'
            => 'required'

        ]);


        DB::beginTransaction();

        try {

            /*
        |--------------------------------------------------------------------------
        | Discount Calculation
        |--------------------------------------------------------------------------
        */

            $courseFee = $request->course_fee;

            $discount = $request->discount_amount ?? 0;

            $finalFee = $courseFee - $discount;

            if ($courseFee > 0) {

                $discountPercentage =

                    ($discount * 100)

                    /

                    $courseFee;
            } else {

                $discountPercentage = 0;
            }

            /*
        |--------------------------------------------------------------------------
        | Banner Update
        |--------------------------------------------------------------------------
        */

            $banner = $course->banner;

            if ($request->hasFile('banner')) {

                if (

                    $course->banner &&

                    file_exists(

                        public_path(

                            'uploads/paid-course/banner/' .

                                $course->banner

                        )

                    )

                ) {

                    unlink(

                        public_path(

                            'uploads/paid-course/banner/' .

                                $course->banner

                        )

                    );
                }

                $banner =

                    time() . '_banner.' .

                    $request->banner->extension();

                $request->banner->move(

                    public_path(

                        'uploads/paid-course/banner'

                    ),

                    $banner

                );
            }

            /*
        |--------------------------------------------------------------------------
        | Thumbnail Update
        |--------------------------------------------------------------------------
        */

            $thumbnail = $course->thumbnail;

            if ($request->hasFile('thumbnail')) {

                if (

                    $course->thumbnail &&

                    file_exists(

                        public_path(

                            'uploads/paid-course/thumbnail/' .

                                $course->thumbnail

                        )

                    )

                ) {

                    unlink(

                        public_path(

                            'uploads/paid-course/thumbnail/' .

                                $course->thumbnail

                        )

                    );
                }

                $thumbnail =

                    time() . '_thumb.' .

                    $request->thumbnail->extension();

                $request->thumbnail->move(

                    public_path(

                        'uploads/paid-course/thumbnail'

                    ),

                    $thumbnail

                );
            }

            /*
        |--------------------------------------------------------------------------
        | PDF Update
        |--------------------------------------------------------------------------
        */

            $pdf = $course->course_pdf;

            if ($request->hasFile('course_pdf')) {

                if (

                    $course->course_pdf &&

                    file_exists(

                        public_path(

                            'uploads/paid-course/pdf/' .

                                $course->course_pdf

                        )

                    )

                ) {

                    unlink(

                        public_path(

                            'uploads/paid-course/pdf/' .

                                $course->course_pdf

                        )

                    );
                }

                $pdf =

                    time() . '_course.' .

                    $request->course_pdf->extension();

                $request->course_pdf->move(

                    public_path(

                        'uploads/paid-course/pdf'

                    ),

                    $pdf

                );
            }

            /*
        |--------------------------------------------------------------------------
        | Update Course
        |--------------------------------------------------------------------------
        */

            $course->update([

                'category_id'
                => $request->category_id,

                'type_id'
                => $request->type_id,

                'mentor_id'
                => $request->mentor_id,

                'course_mode'
                => $request->course_mode,

                'course_heading'
                => $request->course_heading,

                'slug'
                => Str::slug($request->course_heading),

                'course_slogan'
                => $request->course_slogan,

                'banner'
                => $banner,

                'thumbnail'
                => $thumbnail,

                'course_pdf'
                => $pdf,

                'course_fee'
                => $courseFee,

                'discount_amount'
                => $discount,

                'discount_percentage'
                => round($discountPercentage, 2),

                'final_fee'
                => $finalFee,

                'duration'
                => $request->duration,

                'student_seat'
                => $request->student_seat,

                'language'
                => $request->language,

                'course_level'
                => $request->course_level,

                'course_info'
                => $request->course_info,

                'promo_video'
                => $request->promo_video,

                'meta_title'
                => $request->meta_title,

                'meta_description'
                => $request->meta_description,

                'meta_keywords'
                => $request->meta_keywords,

                'status'
                => $request->status

            ]);


            /*
        |--------------------------------------------------------------------------
        | Delete Old Gallery Images
        |--------------------------------------------------------------------------
        */

            if ($request->hasFile('gallery')) {

                $oldImages = PaidCourseGallery::where(

                    'paid_course_id',

                    $course->id

                )->get();


                foreach ($oldImages as $oldImage) {

                    if (

                        file_exists(

                            public_path(

                                'uploads/paid-course/gallery/' .

                                    $oldImage->image

                            )

                        )

                    ) {

                        unlink(

                            public_path(

                                'uploads/paid-course/gallery/' .

                                    $oldImage->image

                            )

                        );
                    }
                }

                PaidCourseGallery::where(

                    'paid_course_id',

                    $course->id

                )->delete();


                /*
            ------------------------------------------------
            Upload New Gallery Images
            ------------------------------------------------
            */

                foreach ($request->file('gallery') as $image) {

                    $galleryName =

                        time() . '_' .

                        uniqid() . '.' .

                        $image->extension();

                    $image->move(

                        public_path(

                            'uploads/paid-course/gallery'

                        ),

                        $galleryName

                    );

                    PaidCourseGallery::create([

                        'paid_course_id'
                        => $course->id,

                        'image'
                        => $galleryName

                    ]);
                }
            }

            /*
        |--------------------------------------------------------------------------
        | Delete Old Materials
        |--------------------------------------------------------------------------
        */

            PaidCourseFeature::where(

                'paid_course_id',

                $course->id

            )

                ->where(

                    'type',

                    'feature'

                )

                ->delete();


            /*
        |--------------------------------------------------------------------------
        | Save New Materials
        |--------------------------------------------------------------------------
        */

            if ($request->material_title) {

                foreach (

                    $request->material_title

                    as

                    $key => $title

                ) {

                    if (!empty($title)) {

                        PaidCourseFeature::create([

                            'paid_course_id'
                            => $course->id,

                            'type'
                            => 'feature',

                            'icon'
                            => $request->material_icon[$key],

                            'title'
                            => $title,

                            'serial'
                            => $key + 1

                        ]);
                    }
                }
            }


            /*
        |--------------------------------------------------------------------------
        | Delete Old Prerequisites
        |--------------------------------------------------------------------------
        */

            PaidCourseFeature::where(

                'paid_course_id',

                $course->id

            )

                ->where(

                    'type',

                    'prerequisite'

                )

                ->delete();


            /*
        |--------------------------------------------------------------------------
        | Save New Prerequisites
        |--------------------------------------------------------------------------
        */

            if ($request->prerequisite_title) {

                foreach (

                    $request->prerequisite_title

                    as

                    $key => $title

                ) {

                    if (!empty($title)) {

                        PaidCourseFeature::create([

                            'paid_course_id'
                            => $course->id,

                            'type'
                            => 'prerequisite',

                            'icon'
                            => $request->prerequisite_icon[$key],

                            'title'
                            => $title,

                            'serial'
                            => $key + 1

                        ]);
                    }
                }
            }


            /*
        |--------------------------------------------------------------------------
        | Commit
        |--------------------------------------------------------------------------
        */

            DB::commit();

            return redirect()

                ->route(

                    'paid.course.index'

                )

                ->with(

                    'success',

                    'Paid Course Updated Successfully.'

                );
        } catch (\Exception $e) {

            DB::rollBack();

            return back()

                ->withInput()

                ->with(

                    'error',

                    $e->getMessage()

                );
        }
    }


    /*
|--------------------------------------------------------------------------
| DESTROY
|--------------------------------------------------------------------------
*/

    public function destroy($id)
    {

        DB::beginTransaction();

        try {

            $course = PaidCourse::with(

                'galleries',

                'features'

            )->findOrFail($id);


            /*
        |--------------------------------------------------------------------------
        | Delete Banner
        |--------------------------------------------------------------------------
        */

            if (

                $course->banner &&

                file_exists(

                    public_path(

                        'uploads/paid-course/banner/' .

                            $course->banner

                    )

                )

            ) {

                unlink(

                    public_path(

                        'uploads/paid-course/banner/' .

                            $course->banner

                    )

                );
            }


            /*
        |--------------------------------------------------------------------------
        | Delete Thumbnail
        |--------------------------------------------------------------------------
        */

            if (

                $course->thumbnail &&

                file_exists(

                    public_path(

                        'uploads/paid-course/thumbnail/' .

                            $course->thumbnail

                    )

                )

            ) {

                unlink(

                    public_path(

                        'uploads/paid-course/thumbnail/' .

                            $course->thumbnail

                    )

                );
            }


            /*
        |--------------------------------------------------------------------------
        | Delete PDF
        |--------------------------------------------------------------------------
        */

            if (

                $course->course_pdf &&

                file_exists(

                    public_path(

                        'uploads/paid-course/pdf/' .

                            $course->course_pdf

                    )

                )

            ) {

                unlink(

                    public_path(

                        'uploads/paid-course/pdf/' .

                            $course->course_pdf

                    )

                );
            }


            /*
        |--------------------------------------------------------------------------
        | Delete Gallery Images
        |--------------------------------------------------------------------------
        */

            foreach (

                $course->galleries

                as

                $gallery

            ) {

                if (

                    file_exists(

                        public_path(

                            'uploads/paid-course/gallery/' .

                                $gallery->image

                        )

                    )

                ) {

                    unlink(

                        public_path(

                            'uploads/paid-course/gallery/' .

                                $gallery->image

                        )

                    );
                }
            }


            /*
        |--------------------------------------------------------------------------
        | Delete Gallery Table
        |--------------------------------------------------------------------------
        */

            PaidCourseGallery::where(

                'paid_course_id',

                $course->id

            )->delete();


            /*
        |--------------------------------------------------------------------------
        | Delete Features
        |--------------------------------------------------------------------------
        */

            PaidCourseFeature::where(

                'paid_course_id',

                $course->id

            )->delete();


            /*
        |--------------------------------------------------------------------------
        | Delete Course
        |--------------------------------------------------------------------------
        */

            $course->delete();


            DB::commit();


            return redirect()

                ->route(

                    'paid.course.index'

                )

                ->with(

                    'success',

                    'Paid Course Deleted Successfully.'

                );
        } catch (\Exception $e) {

            DB::rollBack();

            return redirect()

                ->back()

                ->with(

                    'error',

                    $e->getMessage()

                );
        }
    }

    /*
|--------------------------------------------------------------------------
| STATUS
|--------------------------------------------------------------------------
*/

    public function status($id)
    {

        $course = PaidCourse::findOrFail($id);

        if ($course->status == 1) {

            $course->status = 0;
        } else {

            $course->status = 1;
        }

        $course->save();

        return redirect()

            ->back()

            ->with(

                'success',

                'Course Status Updated Successfully.'

            );
    }
}
