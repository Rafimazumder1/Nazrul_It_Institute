@extends('admin.layout.master')

@section('content')

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="card shadow">

                <div class="card-header">

                    <h3>
                        Add Certificate
                    </h3>

                </div>

                <div class="card-body">

                    <form action="{{ route('certificate.store') }}"
                          method="POST"
                          enctype="multipart/form-data">

                        @csrf

                        <!-- STUDENT ID -->

                        <div class="mb-3">

                            <label>
                                Student ID
                            </label>

                            <input type="text"
                                   name="student_id"
                                   class="form-control">

                        </div>

                        <!-- NAME -->

                        <div class="mb-3">

                            <label>
                                Student Name
                            </label>

                            <input type="text"
                                   name="student_name"
                                   class="form-control">

                        </div>

                        <!-- COURSE -->

                        <div class="mb-3">

                            <label>
                                Course Name
                            </label>

                            <input type="text"
                                   name="course_name"
                                   class="form-control">

                        </div>

                        <!-- IMAGE -->

                        <div class="mb-3">

                            <label>
                                Certificate Image
                            </label>

                            <input type="file"
                                   name="certificate_image"
                                   class="form-control">

                        </div>

                        <!-- PDF -->

                        <div class="mb-3">

                            <label>
                                Certificate PDF
                            </label>

                            <input type="file"
                                   name="certificate_pdf"
                                   class="form-control">

                        </div>

                        <!-- STATUS -->

                        <div class="mb-3">

                            <label>
                                Status
                            </label>

                            <select name="status"
                                    class="form-control">

                                <option value="1">
                                    Active
                                </option>

                                <option value="0">
                                    Inactive
                                </option>

                            </select>

                        </div>

                        <button class="btn btn-primary">

                            Save Certificate

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection