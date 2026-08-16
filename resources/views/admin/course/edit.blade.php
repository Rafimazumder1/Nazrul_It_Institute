@extends('admin.layout.master')

@section('content')

<div class="card shadow">

    <div class="card-header bg-warning">

        <h4>

            Edit Course

        </h4>

    </div>

    <div class="card-body">

        <form
        action="{{ route('course.update',$course->id) }}"
        method="POST"
        enctype="multipart/form-data">

            @csrf

            <div class="mb-3">

                <label>

                    Course Category

                </label>

                <select
                name="course_category_id"
                class="form-control">

                    @foreach($categories as $category)

                    <option
                    value="{{ $category->id }}"
                    {{ $course->course_category_id == $category->id ? 'selected' : '' }}>

                        {{ $category->name }}

                    </option>

                    @endforeach

                </select>

            </div>

            <div class="mb-3">

                <label>

                    Course Title

                </label>

                <input
                type="text"
                name="title"
                value="{{ $course->title }}"
                class="form-control">

            </div>

            <div class="mb-3">

                <label>

                    Duration

                </label>

                <input
                type="text"
                name="duration"
                value="{{ $course->duration }}"
                class="form-control">

            </div>

            <div class="mb-3">

                <label>

                    Trainer

                </label>

                <input
                type="text"
                name="trainer"
                value="{{ $course->trainer }}"
                class="form-control">

            </div>

            <div class="mb-3">

                <label>

                    Description

                </label>

                <textarea
                name="description"
                class="form-control"
                rows="5">{{ $course->description }}</textarea>

            </div>

            <div class="mb-3">

                <label>

                    New Image

                </label>

                <input
                type="file"
                name="image"
                class="form-control">

            </div>

            <div class="mb-3">

                <label>

                    New PDF

                </label>

                <input
                type="file"
                name="pdf"
                class="form-control">

            </div>

            <div class="mb-3">

                <label>

                    Status

                </label>

                <select
                name="status"
                class="form-control">

                    <option value="1"
                    {{ $course->status == 1 ? 'selected' : '' }}>

                        Active

                    </option>

                    <option value="0"
                    {{ $course->status == 0 ? 'selected' : '' }}>

                        Inactive

                    </option>

                </select>

            </div>

            <button
            class="btn btn-warning">

                Update Course

            </button>

        </form>

    </div>

</div>

@endsection