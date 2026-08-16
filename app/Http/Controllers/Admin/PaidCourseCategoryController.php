<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaidCourseCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PaidCourseCategoryController extends Controller
{

    // ================= INDEX =================

    public function index()
    {
        $categories = PaidCourseCategory::latest()->get();
        // dd($categories);

        return view(
            'admin.paid-course.category.index',
            compact('categories')
        );
    }

    // ================= CREATE PAGE =================

    public function create()
    {
        return view(
            'admin.paid-course.category.create'
        );
    }

    // ================= STORE =================

    public function store(Request $request)
    {

        $request->validate([

            'name' => 'required|unique:paid_course_categories'

        ]);

        PaidCourseCategory::create([

            'name' => $request->name,

            'slug' => Str::slug($request->name),

            'status' => $request->status

        ]);

        return redirect()
            ->route('paid.course.category.index')
            ->with(
                'success',
                'Category Added Successfully'
            );
    }

    // ================= EDIT =================

    public function edit($id)
    {

        $category = PaidCourseCategory::findOrFail($id);

        return view(
            'admin.paid-course.category.edit',
            compact('category')
        );
    }

    // ================= UPDATE =================

    public function update(
        Request $request,
        $id
    ) {

        $category = PaidCourseCategory::findOrFail($id);

        $request->validate([

            'name' => 'required|unique:paid_course_categories,name,' . $id

        ]);

        $category->update([

            'name' => $request->name,

            'slug' => Str::slug($request->name),

            'status' => $request->status

        ]);

        return redirect()
            ->route('paid.course.category.index')
            ->with(
                'success',
                'Category Updated Successfully'
            );
    }

    // ================= DELETE =================

    public function destroy($id)
    {

        $category = PaidCourseCategory::findOrFail($id);

        $category->delete();

        return redirect()
            ->route('paid.course.category.index')
            ->with(
                'success',
                'Category Deleted Successfully'
            );
    }

    // ================= STATUS =================

    public function status($id)
    {

        $category = PaidCourseCategory::findOrFail($id);

        $category->status = !$category->status;

        $category->save();

        return back();
    }
}
