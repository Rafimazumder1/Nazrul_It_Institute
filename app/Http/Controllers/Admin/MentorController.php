<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mentor;
use Illuminate\Http\Request;

class MentorController extends Controller
{

    // ================= FRONTEND =================

    public function index()
    {
        $mentors = Mentor::where(
            'status',
            1
        )->latest()->get();

        return view(
            'mentor.index',
            compact('mentors')
        );
    }

    // ================= ADMIN LIST =================

    public function adminIndex()
    {
        $mentors = Mentor::latest()->get();

        return view(
            'admin.mentor.index',
            compact('mentors')
        );
    }

    // ================= CREATE PAGE =================

    public function create()
    {
        return view(
            'admin.mentor.create'
        );
    }

    // ================= STORE =================

    public function store(Request $request)
    {

        // ================= VALIDATION =================

        $request->validate([

            'mentor_id'
                => 'required|unique:mentors',

            'name'
                => 'required',

            'designation'
                => 'required',

            'category'
                => 'required',

            'department'
                => 'required',

            'image'
                => 'required|image'

        ]);

        // ================= IMAGE =================

        $imageName = null;

        if($request->hasFile('image'))
        {
            $imageName =
            time().'.'.$request->image->extension();

            $request->image->move(
                public_path('uploads/mentor'),
                $imageName
            );
        }

        // ================= SAVE =================

        Mentor::create([

            'mentor_id'
                => $request->mentor_id,

            'name'
                => $request->name,

            'designation'
                => $request->designation,

            'category'
                => $request->category,

            'department'
                => $request->department,

            'phone'
                => $request->phone,

            'email'
                => $request->email,

            'details'
                => $request->details,

            'image'
                => $imageName,

            'status'
                => $request->status

        ]);

        return redirect()
        ->route('mentor.admin.index')
        ->with(
            'success',
            'Mentor Added Successfully'
        );
    }


    // ================= EDIT PAGE =================

public function edit($id)
{
    $mentor = Mentor::findOrFail($id);

    return view(
        'admin.mentor.edit',
        compact('mentor')
    );
}


// ================= UPDATE =================

public function update(
    Request $request,
    $id
)
{

    $mentor = Mentor::findOrFail($id);

    // ================= VALIDATION =================

    $request->validate([

        'mentor_id'
            => 'required|unique:mentors,mentor_id,'.$id,

        'name'
            => 'required',

        'designation'
            => 'required',

        'category'
            => 'required',

        'department'
            => 'required'

    ]);

    // ================= IMAGE UPDATE =================

    $imageName = $mentor->image;

    if($request->hasFile('image'))
    {

        // OLD IMAGE DELETE

        if(
            $mentor->image &&
            file_exists(
                public_path(
                    'uploads/mentor/'.
                    $mentor->image
                )
            )
        )
        {
            unlink(
                public_path(
                    'uploads/mentor/'.
                    $mentor->image
                )
            );
        }

        // NEW IMAGE

        $imageName =
        time().'.'.$request->image->extension();

        $request->image->move(
            public_path('uploads/mentor'),
            $imageName
        );
    }

    // ================= UPDATE =================

    $mentor->update([

        'mentor_id'
            => $request->mentor_id,

        'name'
            => $request->name,

        'designation'
            => $request->designation,

        'category'
            => $request->category,

        'department'
            => $request->department,

        'phone'
            => $request->phone,

        'email'
            => $request->email,

        'details'
            => $request->details,

        'image'
            => $imageName,

        'status'
            => $request->status

    ]);

    return redirect()
    ->route('mentor.admin.index')
    ->with(
        'success',
        'Mentor Updated Successfully'
    );
}


// ================= DELETE =================

public function destroy($id)
{

    $mentor = Mentor::findOrFail($id);

    // IMAGE DELETE

    if(
        $mentor->image &&
        file_exists(
            public_path(
                'uploads/mentor/'.
                $mentor->image
            )
        )
    )
    {
        unlink(
            public_path(
                'uploads/mentor/'.
                $mentor->image
            )
        );
    }

    // DELETE DATA

    $mentor->delete();

    return redirect()
    ->route('mentor.admin.index')
    ->with(
        'success',
        'Mentor Deleted Successfully'
    );
}
    

}