<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaidCourseCategory;
use App\Models\PaidCourseType;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PaidCourseTypeController extends Controller
{

    // =========================
    // INDEX
    // =========================

    public function index()
    {
        $types = PaidCourseType::with('category')
            ->orderBy('serial', 'ASC')
            ->latest()
            ->get();

        return view(
            'admin.paid-course.type.index',
            compact('types')
        );
    }

    // =========================
    // CREATE PAGE
    // =========================

    public function create()
    {

        $categories = PaidCourseCategory::where(
            'status',
            1
        )->orderBy('name')->get();

        return view(
            'admin.paid-course.type.create',
            compact('categories')
        );
    }

    // =========================
    // STORE
    // =========================

    public function store(Request $request)
    {

        $request->validate([

            'category_id' => 'required',

            'name' => 'required|max:255',

            'serial' => 'required|integer',

            'status' => 'required'

        ]);

        PaidCourseType::create([

            'category_id' => $request->category_id,

            'name' => $request->name,

            'slug' => Str::slug($request->name),

            'description' => $request->description,

            'serial' => $request->serial,

            'status' => $request->status

        ]);

        return redirect()
            ->route('paid.course.type.index')
            ->with(
                'success',
                'Course Type Added Successfully.'
            );
    }

    // =========================
    // EDIT PAGE
    // =========================

    public function edit($id)
    {

        $type = PaidCourseType::findOrFail($id);

        $categories = PaidCourseCategory::where(
            'status',
            1
        )->orderBy('name')->get();

        return view(
            'admin.paid-course.type.edit',
            compact(
                'type',
                'categories'
            )
        );
    }

    // =========================
    // UPDATE
    // =========================

    public function update(
        Request $request,
        $id
    ) {

        $type = PaidCourseType::findOrFail($id);

        $request->validate([

            'category_id' => 'required',

            'name' => 'required|max:255',

            'serial' => 'required|integer',

            'status' => 'required'

        ]);

        $type->update([

            'category_id' => $request->category_id,

            'name' => $request->name,

            'slug' => Str::slug($request->name),

            'description' => $request->description,

            'serial' => $request->serial,

            'status' => $request->status

        ]);

        return redirect()
            ->route('paid.course.type.index')
            ->with(
                'success',
                'Course Type Updated Successfully.'
            );
    }

    // =========================
    // DELETE
    // =========================

    public function destroy($id)
    {

        $type = PaidCourseType::findOrFail($id);

        $type->delete();

        return redirect()
            ->route('paid.course.type.index')
            ->with(
                'success',
                'Course Type Deleted Successfully.'
            );
    }

    // =========================
    // STATUS
    // =========================

    public function status($id)
    {

        $type = PaidCourseType::findOrFail($id);

        if ($type->status == 1) {

            $type->status = 0;
        } else {

            $type->status = 1;
        }

        $type->save();

        return redirect()->back();
    }
}