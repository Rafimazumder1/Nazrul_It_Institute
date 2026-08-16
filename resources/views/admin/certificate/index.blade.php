@extends('admin.layout.master')

@section('content')

<style>

    .certificate-table{
        background:#fff;
        border-radius:15px;
        overflow:hidden;
        box-shadow:0 5px 20px rgba(0,0,0,.08);
    }

    .certificate-img{
        width:80px;
        height:80px;
        object-fit:cover;
        border-radius:10px;
    }

    .action-btn{
        padding:8px 15px;
        border-radius:8px;
        color:#fff;
        font-size:14px;
        text-decoration:none;
        display:inline-block;
    }

    .edit-btn{
        background:#0d6efd;
    }

    .delete-btn{
        background:#dc3545;
    }

</style>

<div class="container py-5">

    <div class="d-flex justify-content-between mb-4">

        <h2>
            Certificate List
        </h2>

        <a href="{{ route('certificate.create') }}"
           class="btn btn-primary">

            Add Certificate

        </a>

    </div>

    <div class="certificate-table">

        <table class="table table-bordered align-middle mb-0">

            <thead class="table-dark">

                <tr>

                    <th>ID</th>

                    <th>Image</th>

                    <th>Student ID</th>

                    <th>Name</th>

                    <th>Course</th>

                    <th>PDF</th>

                    <th>Status</th>

                    <th>Action</th>

                </tr>

            </thead>

            <tbody>

                @forelse($certificates as $certificate)

                    <tr>

                        <td>
                            {{ $certificate->id }}
                        </td>

                        <!-- IMAGE -->

                        <td>

                            @if($certificate->certificate_image)

                                <img src="{{ asset('uploads/certificate/image/'.$certificate->certificate_image) }}"
                                     class="certificate-img">

                            @endif

                        </td>

                        <!-- STUDENT ID -->

                        <td>

                            {{ $certificate->student_id }}

                        </td>

                        <!-- NAME -->

                        <td>

                            {{ $certificate->student_name }}

                        </td>

                        <!-- COURSE -->

                        <td>

                            {{ $certificate->course_name }}

                        </td>

                        <!-- PDF -->

                        <td>

                            @if($certificate->certificate_pdf)

                                <a href="{{ asset('uploads/certificate/pdf/'.$certificate->certificate_pdf) }}"
                                   target="_blank"
                                   class="btn btn-success btn-sm">

                                    View PDF

                                </a>

                            @endif

                        </td>

                        <!-- STATUS -->

                        <td>

                            @if($certificate->status == 1)

                                <span class="badge bg-success">

                                    Active

                                </span>

                            @else

                                <span class="badge bg-danger">

                                    Inactive

                                </span>

                            @endif

                        </td>

                        <!-- ACTION -->

                        <td>

                            <!-- EDIT -->

                            <a href="{{ route('certificate.edit',$certificate->id) }}"
                               class="action-btn edit-btn me-2">

                                Edit

                            </a>

                            <!-- DELETE -->

                            <a href="{{ route('certificate.delete',$certificate->id) }}"
                               onclick="return confirm('Are You Sure ?')"
                               class="action-btn delete-btn">

                                Delete

                            </a>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="8"
                            class="text-center py-5">

                            No Certificate Found

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection