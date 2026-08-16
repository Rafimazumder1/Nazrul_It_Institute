@extends('admin.layout.master')

@section('content')
    <div class="card shadow">

        <div class="card-header bg-success text-white">

            Add Course

        </div>

        <div class="card-body">

            <form action="{{ route('course.store') }}" method="POST" enctype="multipart/form-data">

                @csrf

                <div class="mb-3">

                    <label>

                        Course Category

                    </label>

                    <select name="course_category_id" class="form-control">

                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">

                                {{ $category->name }}

                            </option>
                        @endforeach

                    </select>

                </div>

                <div class="mb-3">

                    <label>

                        Course Title

                    </label>

                    <input type="text" name="title" class="form-control">

                </div>

                <div class="mb-3">

                    <label>

                        Duration

                    </label>

                    <input type="text" name="duration" class="form-control">

                </div>

                <div class="mb-3">

                    <label>

                        Trainer

                    </label>

                    <input type="text" name="trainer" class="form-control">

                </div>

                <div class="mb-3">

                    <label>

                        Image

                    </label>

                    <input type="file" name="image" class="form-control">

                </div>

                <div class="mb-3">

                    <label>

                        PDF

                    </label>

                    <input type="file" name="pdf" class="form-control">

                </div>

                <div class="mb-3">

                    <label>

                        Description

                    </label>

                    <textarea name="description" class="form-control" rows="5"></textarea>

                </div>

                <div class="mb-3">

                    <label>

                        Status

                    </label>

                    <select name="status" class="form-control">

                        <option value="1">

                            Active

                        </option>

                        <option value="0">

                            Inactive

                        </option>

                    </select>

                </div>

                <button class="btn btn-success">

                    Save Course

                </button>

            </form>

        </div>

    </div>
@endsection
