@extends('layout.bioplate')

@section('title', 'Paid Courses')

@section('content')

    <!--==============================
                        Breadcrumb Area
                        ===============================-->

    <section class="page-header text-white position-relative"
        style="background:url('{{ asset('frontend/images/baner-1.jpg') }}') center center/cover no-repeat; zoom: 20fr; ">

        <div style="background:rgba(63, 221, 145, 0.332);padding:90px 0;">

            <div class="container">

                <div class="text-center">

                    <h1 class="fw-bold display-5">

                        Professional Courses

                    </h1>

                    <nav>

                        <a href="{{ route('home') }}" class="text-white text-decoration-none">

                            Home

                        </a>

                        <span class="mx-2">

                            /

                        </span>

                        <span class="text-warning">

                            Paid Courses

                        </span>

                    </nav>

                </div>

            </div>

        </div>

    </section>



    <!--==============================
                        Search Area
                        ===============================-->

    <section class="py-5 bg-light">

        <div class="container">

            <form action="{{ route('paid.course.all') }}" method="GET">

                <div class="row justify-content-center g-3">

                    <div class="col-lg-5">

                        <input type="text" name="search" class="form-control form-control-lg"
                            placeholder="Search Course Name..." value="{{ request('search') }}">

                    </div>

                    <div class="col-lg-3">

                        <select class="form-select form-select-lg" name="mode">

                            <option value="">

                                All Mode

                            </option>

                            <option value="Online" {{ request('mode') == 'Online' ? 'selected' : '' }}>

                                Online

                            </option>

                            <option value="Offline" {{ request('mode') == 'Offline' ? 'selected' : '' }}>

                                Offline

                            </option>

                        </select>

                    </div>

                    <div class="col-lg-2">

                        <button class="btn btn-success btn-lg w-100">

                            <i class="fa fa-search"></i>

                            Search

                        </button>

                    </div>

                </div>

            </form>

        </div>

    </section>



    <!--==============================
                        Offline Course
                        ===============================-->

    <section class="pb-5">

        <div class="container">

            <div class="section-title mb-4">

                <h2>Offline Courses</h2>

            </div>

            <div class="row">

                @forelse($offlineCourses as $course)
                    <div class="col-lg-4 col-md-6 mb-4">

                        <div class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden">

                            <div class="position-relative">

                                <img src="{{ asset('uploads/paid-course/thumbnail/' . $course->thumbnail) }}"
                                    class="card-img-top" style="height:230px; object-fit:cover;">

                                <span
                                    class="badge {{ $course->course_mode == 'Online' ? 'bg-success' : 'bg-danger' }} position-absolute top-0 end-0 m-3 px-3 py-2">

                                    {{ strtoupper($course->course_mode) }}

                                </span>

                            </div>

                            <div class="card-body">

                                <small class="text-success fw-bold">

                                    {{ $course->category->name ?? '' }}

                                </small>

                                <h5 class="fw-bold mt-2 mb-3">

                                    {{ $course->course_heading }}

                                </h5>

                                <p class="mb-2">

                                    <i class="fa fa-user text-success"></i>

                                    {{ $course->mentor->name ?? '' }}

                                </p>

                                <p class="mb-2">

                                    <i class="fa fa-clock text-success"></i>

                                    {{ $course->duration }}

                                </p>

                                <p class="mb-2">

                                    <i class="fa fa-users text-success"></i>

                                    {{ $course->student_seat }} Seats

                                </p>

                                <p class="mb-3">

                                    <i class="fa fa-language text-success"></i>

                                    {{ $course->language }}

                                </p>

                                <div class="d-flex justify-content-between align-items-center">

                                    <div>

                                        @if ($course->discount_amount > 0)
                                            <h5 class="text-danger fw-bold mb-0">

                                                ৳ {{ number_format($course->final_fee) }}

                                            </h5>

                                            <small class="text-decoration-line-through text-muted">

                                                ৳ {{ number_format($course->course_fee) }}

                                            </small>
                                        @else
                                            <h5 class="text-danger fw-bold mb-0">

                                                ৳ {{ number_format($course->course_fee) }}

                                            </h5>
                                        @endif

                                    </div>

                                    <a href="#" class="btn btn-success rounded-pill px-4">

                                        Details

                                    </a>

                                </div>

                            </div>

                        </div>

                    </div>

                @empty

                    <div class="col-12">

                        <div class="alert alert-danger">

                            No Offline Course Found.

                        </div>

                    </div>
                @endforelse

            </div>

        </div>

    </section>



    <!--==============================
                        Online Course
                        ===============================-->

    <section class="pb-5">

        <div class="container">

            <div class="section-title mb-4">

                <h2>Online Courses</h2>

            </div>

            <div class="row">

                @forelse($onlineCourses as $course)
                    <div class="col-lg-4 col-md-6 mb-4">

                        <div class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden">

                            <div class="position-relative">

                                <img src="{{ asset('uploads/paid-course/thumbnail/' . $course->thumbnail) }}"
                                    class="card-img-top" style="height:230px; object-fit:cover;">

                                <span
                                    class="badge {{ $course->course_mode == 'Online' ? 'bg-success' : 'bg-danger' }} position-absolute top-0 end-0 m-3 px-3 py-2">

                                    {{ strtoupper($course->course_mode) }}

                                </span>

                            </div>

                            <div class="card-body">

                                <small class="text-success fw-bold">

                                    {{ $course->category->name ?? '' }}

                                </small>

                                <h5 class="fw-bold mt-2 mb-3">

                                    {{ $course->course_heading }}

                                </h5>

                                <p class="mb-2">

                                    <i class="fa fa-user text-success"></i>

                                    {{ $course->mentor->name ?? '' }}

                                </p>

                                <p class="mb-2">

                                    <i class="fa fa-clock text-success"></i>

                                    {{ $course->duration }}

                                </p>

                                <p class="mb-2">

                                    <i class="fa fa-users text-success"></i>

                                    {{ $course->student_seat }} Seats

                                </p>

                                <p class="mb-3">

                                    <i class="fa fa-language text-success"></i>

                                    {{ $course->language }}

                                </p>

                                <div class="d-flex justify-content-between align-items-center">

                                    <div>

                                        @if ($course->discount_amount > 0)
                                            <h5 class="text-danger fw-bold mb-0">

                                                ৳ {{ number_format($course->final_fee) }}

                                            </h5>

                                            <small class="text-decoration-line-through text-muted">

                                                ৳ {{ number_format($course->course_fee) }}

                                            </small>
                                        @else
                                            <h5 class="text-danger fw-bold mb-0">

                                                ৳ {{ number_format($course->course_fee) }}

                                            </h5>
                                        @endif

                                    </div>

                                    <a href="#" class="btn btn-success rounded-pill px-4">

                                        Details

                                    </a>

                                </div>

                            </div>

                        </div>

                    </div>

                @empty

                    <div class="col-12">

                        <div class="alert alert-danger">

                            No Online Course Found.

                        </div>

                    </div>
                @endforelse

            </div>

        </div>

    </section>

@endsection
