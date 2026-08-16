<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notice;
use Illuminate\Http\Request;

class NoticeController extends Controller
{
    public function index()
    {
        $notices = Notice::latest()->get();

        return view('admin.notice.index', compact('notices'));
    }

    public function create()
    {
        return view('admin.notice.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required',
            'type'        => 'required',
            'notice_text' => 'required',
        ]);

        $pdfName = null;
        $imageName = null;

        if ($request->hasFile('pdf')) {

            $pdfName = time().'_pdf.'.$request->file('pdf')->extension();

            $request->file('pdf')->move(
                public_path('uploads/notices/pdf'),
                $pdfName
            );
        }

        if ($request->hasFile('image')) {

            $imageName = time().'_img.'.$request->file('image')->extension();

            $request->file('image')->move(
                public_path('uploads/notices/images'),
                $imageName
            );
        }

        Notice::create([

            'title'       => $request->title,
            'type'        => $request->type,
            'notice_text' => $request->notice_text,
            'pdf'         => $pdfName,
            'image'       => $imageName,
            'status'      => $request->status

        ]);

        return redirect()
            ->route('notice.index')
            ->with('success', 'Notice Added Successfully');
    }

    public function edit($id)
    {
        $notice = Notice::findOrFail($id);

        return view('admin.notice.edit', compact('notice'));
    }

    public function update(Request $request, $id)
    {
        $notice = Notice::findOrFail($id);

        $request->validate([
            'title'       => 'required',
            'type'        => 'required',
            'notice_text' => 'required',
        ]);

        $pdfName = $notice->pdf;
        $imageName = $notice->image;

        if ($request->hasFile('pdf')) {

            if ($notice->pdf &&
                file_exists(public_path('uploads/notices/pdf/'.$notice->pdf))) {

                unlink(public_path('uploads/notices/pdf/'.$notice->pdf));
            }

            $pdfName = time().'_pdf.'.$request->file('pdf')->extension();

            $request->file('pdf')->move(
                public_path('uploads/notices/pdf'),
                $pdfName
            );
        }

        if ($request->hasFile('image')) {

            if ($notice->image &&
                file_exists(public_path('uploads/notices/images/'.$notice->image))) {

                unlink(public_path('uploads/notices/images/'.$notice->image));
            }

            $imageName = time().'_img.'.$request->file('image')->extension();

            $request->file('image')->move(
                public_path('uploads/notices/images'),
                $imageName
            );
        }

        $notice->update([

            'title'       => $request->title,
            'type'        => $request->type,
            'notice_text' => $request->notice_text,
            'pdf'         => $pdfName,
            'image'       => $imageName,
            'status'      => $request->status

        ]);

        return redirect()
            ->route('notice.index')
            ->with('success', 'Notice Updated Successfully');
    }

    public function destroy($id)
    {
        $notice = Notice::findOrFail($id);

        if ($notice->pdf &&
            file_exists(public_path('uploads/notices/pdf/'.$notice->pdf))) {

            unlink(public_path('uploads/notices/pdf/'.$notice->pdf));
        }

        if ($notice->image &&
            file_exists(public_path('uploads/notices/images/'.$notice->image))) {

            unlink(public_path('uploads/notices/images/'.$notice->image));
        }

        $notice->delete();

        return back()->with('success', 'Notice Deleted Successfully');
    }

    public function status($id)
    {
        $notice = Notice::findOrFail($id);

        if ($notice->status == 1) {

            $notice->status = 0;

        } else {

            $notice->status = 1;
        }

        $notice->save();

        return back();
    }
}