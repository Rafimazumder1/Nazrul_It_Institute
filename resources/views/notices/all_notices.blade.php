@extends('layout.bioplate')

@section('title', $pageTitle)
@section('content')
    <section>
        <div class="floating-sidebar d-none d-lg-block">
            <div class="fs-toggle-btn"><i class="fa-solid fa-link"></i></div>
            <div class="fs-header">IMPORTANT LINK</div>
            <ul class="fs-list">
                <li><a href="#"><i class="fa-solid fa-angle-right"></i> FREE COURSE</a></li>
                <li><a href="#"><i class="fa-solid fa-angle-right"></i> GOVT. FREE COURSES</a></li>
                <li><a href="#"><i class="fa-solid fa-angle-right"></i> OUR VALUEABLE COURSES</a></li>
                <li><a href="#"><i class="fa-solid fa-angle-right"></i> CAREER GUIDELINE</a></li>
                <li><a href="#"><i class="fa-solid fa-angle-right"></i> E-LEARNIG & EARNING</a></li>
                <li><a href="#"><i class="fa-solid fa-angle-right"></i> DOWNLOAD ADMISSION FROM</a></li>
            </ul>
        </div>

        <!-- Scrolling Notice -->
        <div class="scrolling-notice">
            <div class="scrolling-title">LATEST UPDATE</div>
            <div class="scrolling-content">
                <div class="marquee-text">

                    @foreach ($notices as $notice)
                        {{ $notice->notice_text }}

                        &nbsp;&nbsp;&nbsp; | &nbsp;&nbsp;&nbsp;
                    @endforeach

                </div>
            </div>
        </div>

        <div class="container py-5">

            <div class="row">

                <div class="col-lg-12">

                    <div class="card border-0 shadow">

                        <div class="card-header text-white"
                            style="
                    background:linear-gradient(
                    135deg,
                    #c62828,
                    #2e7d32
                    );">

                            <h3 class="mb-0">

                                {{ $pageTitle }}

                            </h3>

                        </div>

                        <div class="card-body">

                            @foreach ($notices as $notice)
                                <div class="border rounded p-3 mb-3">

                                    <div class="d-flex justify-content-between">

                                        <h5 class="text-danger">

                                            {{ $notice->title }}

                                        </h5>

                                        <span class="badge bg-success">

                                            {{ strtoupper($notice->type) }}

                                        </span>

                                    </div>

                                    <small class="text-muted">

                                        {{ $notice->created_at->format('d M Y') }}

                                    </small>

                                    <p class="mt-2">

                                        {{ Str::limit($notice->notice_text, 150) }}

                                    </p>

                                    <a href="{{ route('notice.details', $notice->id) }}" class="btn btn-success btn-sm">

                                        Read More

                                    </a>

                                </div>
                            @endforeach

                            <div class="mt-4">

                                {{ $notices->links() }}

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    @endsection
