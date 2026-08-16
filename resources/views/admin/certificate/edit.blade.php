@extends('admin.layout.master')

@section('content')
    <div class="container py-5">

        <div class="row justify-content-center">

            <div class="col-lg-8">

                <div class="card shadow">

                    <div class="card-header">

                        <h3>
                            Edit Certificate
                        </h3>

                    </div>

                    <div class="card-body">

                        <form action="{{ route('certificate.update', $certificate->id) }}" method="POST"
                            enctype="multipart/form-data">

                            @csrf

                            <!-- STUDENT ID -->

                            <div class="mb-3">

                                <label>
                                    Student ID
                                </label>

                                <input type="text" name="student_id" value="{{ $certificate->student_id }}"
                                    class="form-control">

                            </div>

                            <!-- NAME -->

                            <div class="mb-3">

                                <label>
                                    Student Name
                                </label>

                                <input type="text" name="student_name" value="{{ $certificate->student_name }}"
                                    class="form-control">

                            </div>

                            <!-- COURSE -->

                            <div class="mb-3">

                                <label>
                                    Course Name
                                </label>

                                <input type="text" name="course_name" value="{{ $certificate->course_name }}"
                                    class="form-control">

                            </div>

                            <!-- IMAGE -->

                            <div class="mb-3">

                                <label>
                                    Certificate Image
                                </label>

                                <input type="file" name="certificate_image" class="form-control">

                                <img src="{{ asset('uploads/certificate/image/' . $certificate->certificate_image) }}"
                                    width="150" class="mt-3 rounded">

                            </div>

                            <!-- PDF -->

                            <div class="mb-3">

                                <label>
                                    Certificate PDF
                                </label>

                                <input type="file" name="certificate_pdf" class="form-control">

                                <div class="mt-3">

                                    <a href="{{ asset('uploads/certificate/pdf/' . $certificate->certificate_pdf) }}"
                                        target="_blank" class="btn btn-success">

                                        View Current PDF

                                    </a>

                                </div>

                            </div>

                            <!-- STATUS -->

                            <div class="mb-3">

                                <label>
                                    Status
                                </label>

                                <select name="status" class="form-control">

                                    <option value="1" {{ $certificate->status == 1 ? 'selected' : '' }}>

                                        Active

                                    </option>

                                    <option value="0" {{ $certificate->status == 0 ? 'selected' : '' }}>

                                        Inactive

                                    </option>

                                </select>

                            </div>

                            <button class="btn btn-primary">

                                Update Certificate

                            </button>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>
@endsection
