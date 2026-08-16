@extends('layout.bioplate')

@section('title',$notice->title)

@section('content')

<div class="container py-5">

    <div class="card shadow">

        <div
        class="card-header text-white"
        style="
        background:linear-gradient(
        135deg,
        #c62828,
        #2e7d32
        );">

            <h3>

                {{ $notice->title }}

            </h3>

        </div>

        <div class="card-body">

            <p>

                {{ $notice->notice_text }}

            </p>

            @if($notice->image)

                <img
                src="{{ asset('uploads/notices/images/'.$notice->image) }}"
                class="img-fluid rounded">

            @endif

            <br><br>

            @if($notice->pdf)

                <a
                href="{{ asset('uploads/notices/pdf/'.$notice->pdf) }}"
                target="_blank"
                class="btn btn-danger">

                    Download PDF

                </a>

            @endif

        </div>

    </div>

</div>

@endsection