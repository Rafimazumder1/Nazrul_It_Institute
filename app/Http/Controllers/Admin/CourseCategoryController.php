<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CourseCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CourseCategoryController extends Controller
{
    public function index()
    {
        $categories = CourseCategory::latest()->get();

        return view(
            'admin.course_category.index',
            compact('categories')
        );
    }

    public function create()

    {
        return view('admin.course_category.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:course_categories'
        ]);

        CourseCategory::create([

            'name' => $request->name,

            'slug' => Str::slug($request->name),

            'status' => $request->status

        ]);

        return redirect()
            ->route('course.category.index')
            ->with('success', 'Category Added Successfully');
    }

    public function edit($id)
    {
        $category = CourseCategory::findOrFail($id);

        return view(
            'admin.course_category.edit',
            compact('category')
        );
    }

    public function update(Request $request, $id)
    {
        $category = CourseCategory::findOrFail($id);

        $request->validate([
            'name' => 'required'
        ]);

        $category->update([

            'name' => $request->name,

            'slug' => Str::slug($request->name),

            'status' => $request->status

        ]);

        return redirect()
            ->route('course.category.index')
            ->with('success', 'Category Updated Successfully');
    }

    public function destroy($id)
    {
        CourseCategory::findOrFail($id)->delete();

        return back()
            ->with('success', 'Category Deleted Successfully');
    }

    public function status($id)
    {
        $category = CourseCategory::findOrFail($id);

        if ($category->status == 1) {
            $category->status = 0;
        } else {
            $category->status = 1;
        }

        $category->save();

        return back();
    }
}
