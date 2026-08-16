<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::with('category')
                    ->latest()
                    ->get();

        return view(
            'admin.course.index',
            compact('courses')
        );
    }

    public function create()
    {
        $categories = CourseCategory::where(
            'status',
            1
        )->get();

        return view(
            'admin.course.create',
            compact('categories')
        );
    }

    public function store(Request $request)
    {
        $imageName = null;

        if($request->hasFile('image'))
        {
            $imageName =
            time().'_img.'.$request->image->extension();

            $request->image->move(
                public_path('uploads/courses'),
                $imageName
            );
        }

        $pdfName = null;

        if($request->hasFile('pdf'))
        {
            $pdfName =
            time().'_pdf.'.$request->pdf->extension();

            $request->pdf->move(
                public_path('uploads/course_pdf'),
                $pdfName
            );
        }

        Course::create([

            'course_category_id'
                => $request->course_category_id,

            'title'
                => $request->title,

            'slug'
                => Str::slug($request->title),

            'image'
                => $imageName,

            'pdf'
                => $pdfName,

            'duration'
                => $request->duration,

            'trainer'
                => $request->trainer,

            'description'
                => $request->description,

            'status'
                => $request->status

        ]);

        return redirect()
        ->route('course.index')
        ->with('success','Course Added Successfully');
    }

    public function edit($id)
    {
        $course = Course::findOrFail($id);

        $categories = CourseCategory::where(
            'status',
            1
        )->get();

        return view(
            'admin.course.edit',
            compact(
                'course',
                'categories'
            )
        );
    }

    public function update(Request $request,$id)
    {
        $course = Course::findOrFail($id);

        $imageName = $course->image;

        if($request->hasFile('image'))
        {
            if(
                $course->image &&
                file_exists(
                    public_path(
                        'uploads/courses/'.
                        $course->image
                    )
                )
            )
            {
                unlink(
                    public_path(
                        'uploads/courses/'.
                        $course->image
                    )
                );
            }

            $imageName =
            time().'_img.'.$request->image->extension();

            $request->image->move(
                public_path('uploads/courses'),
                $imageName
            );
        }

        $pdfName = $course->pdf;

        if($request->hasFile('pdf'))
        {
            if(
                $course->pdf &&
                file_exists(
                    public_path(
                        'uploads/course_pdf/'.
                        $course->pdf
                    )
                )
            )
            {
                unlink(
                    public_path(
                        'uploads/course_pdf/'.
                        $course->pdf
                    )
                );
            }

            $pdfName =
            time().'_pdf.'.$request->pdf->extension();

            $request->pdf->move(
                public_path('uploads/course_pdf'),
                $pdfName
            );
        }

        $course->update([

            'course_category_id'
                => $request->course_category_id,

            'title'
                => $request->title,

            'slug'
                => Str::slug($request->title),

            'image'
                => $imageName,

            'pdf'
                => $pdfName,

            'duration'
                => $request->duration,

            'trainer'
                => $request->trainer,

            'description'
                => $request->description,

            'status'
                => $request->status

        ]);

        return redirect()
        ->route('course.index')
        ->with('success','Course Updated Successfully');
    }

    public function destroy($id)
    {
        $course = Course::findOrFail($id);

        if(
            $course->image &&
            file_exists(
                public_path(
                    'uploads/courses/'.
                    $course->image
                )
            )
        )
        {
            unlink(
                public_path(
                    'uploads/courses/'.
                    $course->image
                )
            );
        }

        if(
            $course->pdf &&
            file_exists(
                public_path(
                    'uploads/course_pdf/'.
                    $course->pdf
                )
            )
        )
        {
            unlink(
                public_path(
                    'uploads/course_pdf/'.
                    $course->pdf
                )
            );
        }

        $course->delete();

        return back()
        ->with('success','Course Deleted Successfully');
    }

    public function status($id)
    {
        $course = Course::findOrFail($id);

        if($course->status == 1)
        {
            $course->status = 0;
        }
        else
        {
            $course->status = 1;
        }

        $course->save();

        return back();
    }
}