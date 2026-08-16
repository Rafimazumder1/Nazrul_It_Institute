@extends('layout.bioplate')

@section('content')

    <style>
        .verify-section {
            padding: 80px 0;
            background: #f5f7fb;
            min-height: 100vh;
        }

        .verify-card {
            background: #fff;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 5px 25px rgba(0, 0, 0, .08);
        }

        .certificate-image {
            width: 100%;
            border-radius: 15px;
            margin-top: 30px;
        }
    </style>

    <section class="verify-section">

        <div class="container">

            <div class="row justify-content-center">

                <div class="col-lg-8">

                    <div class="verify-card">

                        <h2 class="text-center mb-4">

                            Certificate Verification

                        </h2>

                        <!-- SEARCH FORM -->

                        <form action="{{ route('certificate.search') }}" method="GET">

                            <div class="row">

                                <div class="col-md-9">

                                    <input type="text" name="student_id" class="form-control"
                                        placeholder="Enter Student ID">

                                </div>

                                <div class="col-md-3">

                                    <button class="btn btn-primary w-100">

                                        Search Certificate

                                    </button>

                                </div>

                            </div>

                        </form>

                        @if (session('error'))
                            <div class="alert alert-danger mt-3">

                                {{ session('error') }}

                            </div>
                        @endif

                        <!-- RESULT -->

                        @isset($certificate)
                            <div class="mt-5 text-center">

                                <h4>

                                    {{ $certificate->student_name }}

                                </h4>

                                <p>

                                    <strong>Student ID :</strong>

                                    {{ $certificate->student_id }}

                                </p>

                                <p>

                                    <strong>Course :</strong>

                                    {{ $certificate->course_name }}

                                </p>

                                <!-- IMAGE -->

                                @if ($certificate->certificate_image)
                                    <img src="{{ asset('uploads/certificate/image/' . $certificate->certificate_image) }}"
                                        class="certificate-image">
                                @endif

                                <!-- PDF -->

                                @if ($certificate->certificate_pdf)
                                    <div class="mt-4">

                                        <a href="{{ asset('uploads/certificate/pdf/' . $certificate->certificate_pdf) }}"
                                            target="_blank" class="btn btn-success">

                                            View PDF

                                        </a>

                                        <a href="{{ asset('uploads/certificate/pdf/' . $certificate->certificate_pdf) }}" download
                                            class="btn btn-danger">

                                            Download PDF

                                        </a>

                                    </div>
                                @endif

                            </div>
                        @endisset

                    </div>

                </div>

            </div>

        </div>

    </section>

@endsection
