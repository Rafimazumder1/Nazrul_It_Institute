<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use Illuminate\Http\Request;

class CertificateController extends Controller
{
    // ================= ADMIN INDEX =================

    public function adminIndex()
    {

        $certificates = Certificate::latest()->get();

        return view(
            'admin.certificate.index',
            compact('certificates')
        );
    }

    // ================= CREATE PAGE =================

    public function create()
    {

        return view(
            'admin.certificate.create'
        );
    }

    // ================= STORE =================

    public function store(Request $request)
    {

        $request->validate([

            'student_id'
            => 'required|unique:certificates',

            'student_name'
            => 'required',

            'course_name'
            => 'required',

            'certificate_image'
            => 'required|image',

            'certificate_pdf'
            => 'required|mimes:pdf'

        ]);

        // ================= IMAGE =================

        $imageName = null;

        if ($request->hasFile('certificate_image')) {

            $imageName =
                time() . '_img.' .
                $request->certificate_image->extension();

            $request->certificate_image->move(
                public_path('uploads/certificate/image'),
                $imageName
            );
        }

        // ================= PDF =================

        $pdfName = null;

        if ($request->hasFile('certificate_pdf')) {

            $pdfName =
                time() . '_pdf.' .
                $request->certificate_pdf->extension();

            $request->certificate_pdf->move(
                public_path('uploads/certificate/pdf'),
                $pdfName
            );
        }

        // ================= SAVE =================

        Certificate::create([

            'student_id'
            => $request->student_id,

            'student_name'
            => $request->student_name,

            'course_name'
            => $request->course_name,

            'certificate_image'
            => $imageName,

            'certificate_pdf'
            => $pdfName,

            'status'
            => $request->status

        ]);

        return redirect()
            ->route('certificate.admin.index')
            ->with(
                'success',
                'Certificate Added Successfully'
            );
    }


    // ================= EDIT =================

    public function edit($id)
    {

        $certificate =
        Certificate::findOrFail($id);

        return view(
            'admin.certificate.edit',
            compact('certificate')
        );

    }

    // ================= UPDATE =================

    public function update(
        Request $request,
        $id
    ){

        $certificate =
        Certificate::findOrFail($id);

        // IMAGE UPDATE

        $imageName =
        $certificate->certificate_image;

        if($request->hasFile('certificate_image'))
        {

            $imageName =
            time().'_img.'.
            $request->certificate_image->extension();

            $request->certificate_image->move(
                public_path('uploads/certificate/image'),
                $imageName
            );

        }

        // PDF UPDATE

        $pdfName =
        $certificate->certificate_pdf;

        if($request->hasFile('certificate_pdf'))
        {

            $pdfName =
            time().'_pdf.'.
            $request->certificate_pdf->extension();

            $request->certificate_pdf->move(
                public_path('uploads/certificate/pdf'),
                $pdfName
            );

        }

        // UPDATE

        $certificate->update([

            'student_id'
                => $request->student_id,

            'student_name'
                => $request->student_name,

            'course_name'
                => $request->course_name,

            'certificate_image'
                => $imageName,

            'certificate_pdf'
                => $pdfName,

            'status'
                => $request->status

        ]);

        return redirect()
        ->route('certificate.admin.index')
        ->with(
            'success',
            'Certificate Updated Successfully'
        );

    }

    // ================= DELETE =================

    public function destroy($id)
    {

        $certificate =
        Certificate::findOrFail($id);

        // DELETE IMAGE

        if(
            $certificate->certificate_image &&
            file_exists(
                public_path(
                    'uploads/certificate/image/'.
                    $certificate->certificate_image
                )
            )
        ){

            unlink(
                public_path(
                    'uploads/certificate/image/'.
                    $certificate->certificate_image
                )
            );

        }

        // DELETE PDF

        if(
            $certificate->certificate_pdf &&
            file_exists(
                public_path(
                    'uploads/certificate/pdf/'.
                    $certificate->certificate_pdf
                )
            )
        ){

            unlink(
                public_path(
                    'uploads/certificate/pdf/'.
                    $certificate->certificate_pdf
                )
            );

        }

        // DELETE DATABASE

        $certificate->delete();

        return redirect()
        ->back()
        ->with(
            'success',
            'Certificate Deleted Successfully'
        );

    }


   
}