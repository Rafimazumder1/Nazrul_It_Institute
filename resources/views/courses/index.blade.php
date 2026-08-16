@extends('layout.bioplate')

@section('title')
    {{ $category->name }}
@endsection

@section('content')
    <style>
        .courses-section {
            padding: 80px 0;
            background: #f5f7fb;
        }

        .courses-label {
            display: inline-block;
            background: #198754;
            color: #fff;
            padding: 8px 18px;
            border-radius: 30px;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 15px;
        }

        .courses-title {
            font-size: 42px;
            font-weight: 800;
            color: #1d1d1d;
            margin-bottom: 15px;
        }

        .courses-subtitle {
            color: #666;
            font-size: 17px;
            margin-bottom: 60px;
        }

        .courses-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
        }

        .course-card {
            background: #fff;
            border-radius: 18px;
            padding: 35px 25px;
            text-align: center;
            transition: 0.4s ease;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.08);
            height: 100%;
        }

        .course-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.15);
        }

        .course-img {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 12px;
            margin-bottom: 20px;
        }

        .course-card h4 {
            font-size: 24px;
            font-weight: 700;
            color: #198754;
            margin-bottom: 18px;
        }

        .course-info {
            font-size: 15px;
            color: #555;
            margin-bottom: 10px;
            text-align: left;
        }

        .course-info i {
            color: #dc3545;
            margin-right: 8px;
        }

        .course-description {
            color: #666;
            font-size: 15px;
            line-height: 1.7;
            margin-top: 15px;
            margin-bottom: 25px;
            text-align: left;
        }

        .course-btn {
            background: #28a745;
            color: #fff;
            padding: 12px 24px;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            display: inline-block;
            font-weight: 600;
            transition: 0.3s;
        }

        .course-btn:hover {
            background: #dc3545;
            color: #fff;
        }

        .empty-course {
            text-align: center;
            width: 100%;
            padding: 80px 0;
        }

        .empty-course h3 {
            color: #dc3545;
            font-weight: 700;
        }

        @media(max-width:768px) {

            .courses-title {
                font-size: 32px;
            }

            .courses-subtitle {
                font-size: 15px;
            }

        }
    </style>

    <section class="courses-section">

        <div class="container text-center">

            <!-- Heading -->

            <span class="courses-label">
                FREE COURSES
            </span>

            <h2 class="courses-title">
                {{ $category->name }}
            </h2>

            <p class="courses-subtitle">
                Enroll now and start your IT career with professional training
            </p>

            <!-- Courses -->

            <div class="courses-grid">

                @forelse($courses as $course)
                    <div class="course-card">

                        <!-- Image -->

                        <div>

                            @if ($course->image)
                                <img src="{{ asset('uploads/courses/' . $course->image) }}" class="course-img"
                                    alt="{{ $course->title }}">
                            @else
                                <img src="https://via.placeholder.com/150" class="course-img" alt="Course">
                            @endif

                        </div>

                        <!-- Title -->

                        <h4>
                            {{ $course->title }}
                        </h4>

                        <!-- Duration -->

                        <div class="course-info">
                            <i class="fa fa-clock"></i>
                            <strong>Duration :</strong>
                            {{ $course->duration }}
                        </div>

                        <!-- Trainer -->

                        <div class="course-info">
                            <i class="fa fa-user"></i>
                            <strong>Trainer :</strong>
                            {{ $course->trainer }}
                        </div>

                        <!-- Description -->

                        <div class="course-description">
                            {{ Str::limit($course->description, 120) }}
                        </div>

                        <!-- Button -->

                        <a href="{{ route('course.details', $course->id) }}" class="course-btn mb-2">
                            View Details
                        </a>

                        <a href="https://forms.gle/jAoRD1S9mb1K8ays7" class="course-btn">
                            Enroll Now
                        </a>

                    </div>

                @empty

                    <div class="empty-course">

                        <h3>
                            No Courses Available
                        </h3>

                    </div>
                @endforelse

            </div>

        </div>

    </section>
@endsection
