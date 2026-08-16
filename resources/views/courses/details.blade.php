@extends('layout.bioplate')

@section('title')
    {{ $course->title }}
@endsection

@section('content')
    <style>
        .course-details-section {
            padding: 80px 0;
            background: #f5f7fb;
        }

        .course-details-card {
            background: #fff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 5px 30px rgba(0, 0, 0, 0.08);
        }

        .course-image {
            width: 100%;
            height: 450px;
            object-fit: cover;
        }

        .course-content {
            padding: 40px;
        }

        .course-label {
            display: inline-block;
            background: #198754;
            color: #fff;
            padding: 8px 18px;
            border-radius: 30px;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .course-title {
            font-size: 42px;
            font-weight: 800;
            color: #1d1d1d;
            margin-bottom: 20px;
        }

        .course-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 25px;
        }

        .meta-item {
            background: #f8f9fa;
            padding: 12px 18px;
            border-radius: 10px;
            font-size: 15px;
            color: #555;
        }

        .meta-item i {
            color: #dc3545;
            margin-right: 8px;
        }

        .course-description {
            font-size: 16px;
            line-height: 1.9;
            color: #666;
            margin-bottom: 35px;
        }

        .course-btn {
            background: #28a745;
            color: #fff;
            padding: 13px 28px;
            border-radius: 8px;
            text-decoration: none;
            display: inline-block;
            font-weight: 600;
            transition: 0.3s;
            margin-right: 10px;
        }

        .course-btn:hover {
            background: #dc3545;
            color: #fff;
        }

        .course-sidebar {
            background: #fff;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.08);
        }

        .sidebar-title {
            font-size: 24px;
            font-weight: 700;
            color: #198754;
            margin-bottom: 25px;
        }

        .sidebar-item {
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }

        .sidebar-item strong {
            display: block;
            color: #111;
            margin-bottom: 5px;
        }

        .sidebar-item span {
            color: #666;
        }

        @media(max-width:768px) {

            .course-title {
                font-size: 30px;
            }

            .course-image {
                height: 250px;
            }

            .course-content {
                padding: 25px;
            }

        }
    </style>

    <section class="course-details-section">

        <div class="container">

            <div class="row">

                <!-- Main Content -->

                <div class="col-lg-8 mb-4">

                    <div class="course-details-card">

                        <!-- Image -->

                        @if ($course->pdf)
                            <iframe src="{{ asset('uploads/course_pdf/' . $course->pdf) }}" width="100%" height="600px">
                            </iframe>

                            {{-- @else
                            {{-- <img src="https://via.placeholder.com/1200x500" class="course-image" alt="Course PDF"> --}}
                        @endif

                        <!-- Content -->

                        <div class="course-content">

                            <span class="course-label bg-danger">
                                FREE COURSE
                            </span>

                            <h1 class="course-title">
                                {{ $course->title }}
                            </h1>

                            <!-- Meta -->

                            <div class="course-meta">

                                <div class="meta-item">
                                    <i class="fa fa-clock"></i>
                                    Duration : {{ $course->duration }}
                                </div>

                                <div class="meta-item">
                                    <i class="fa fa-user"></i>
                                    Trainer : {{ $course->trainer }}
                                </div>

                            </div>

                            <!-- Description -->

                            <div class="course-description">

                                {!! nl2br(e($course->description)) !!}

                            </div>

                            <!-- Buttons -->

                            <a href="https://forms.gle/jAoRD1S9mb1K8ays7" class="course-btn">
                                Apply Now
                            </a>

                            <a href="{{ url()->previous() }}" class="course-btn">
                                Back Course
                            </a>

                        </div>

                    </div>

                </div>

                <!-- Sidebar -->

                <div class="col-lg-4">

                    <div class="course-sidebar">

                        <h3 class="sidebar-title text-danger">
                            Course Information
                        </h3>

                        <div class="sidebar-item">
                            <strong>Course Name</strong>
                            <span>{{ $course->title }}</span>
                        </div>

                        <div class="sidebar-item">
                            <strong>Trainer</strong>
                            <span>{{ $course->trainer }}</span>
                        </div>

                        <div class="sidebar-item">
                            <strong>Duration</strong>
                            <span>{{ $course->duration }}</span>
                        </div>

                        <div class="sidebar-item">
                            <strong>Category</strong>
                            <span>{{ $category->name ?? 'Course' }}</span>
                        </div>

                        <a href="https://forms.gle/jAoRD1S9mb1K8ays7" class="course-btn w-100 text-center">
                            Enroll Now
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </section>
@endsection
