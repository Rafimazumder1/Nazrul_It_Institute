@extends('admin.layout.master')

@section('content')

<div class="card shadow">

    <div class="card-header bg-success text-white">

        <div class="d-flex justify-content-between">

            <h4>

                Course Management

            </h4>

            <a href="{{ route('course.create') }}"
               class="btn btn-light">

                Add Course

            </a>

        </div>

    </div>

    <div class="card-body">

        <table class="table table-bordered table-hover">

            <thead>

                <tr>

                    <th>ID</th>

                    <th>Image</th>

                    <th>Course</th>

                    <th>Category</th>

                    <th>Trainer</th>

                    <th>Status</th>

                    <th width="220">

                        Action

                    </th>

                </tr>

            </thead>

            <tbody>

                @foreach($courses as $course)

                <tr>

                    <td>

                        {{ $course->id }}

                    </td>

                    <td>

                        @if($course->image)

                        <img
                        src="{{ asset('uploads/courses/'.$course->image) }}"
                        width="80">

                        @endif

                    </td>

                    <td>

                        {{ $course->title }}

                    </td>

                    <td>

                        {{ $course->category->name ?? '' }}

                    </td>

                    <td>

                        {{ $course->trainer }}

                    </td>

                    <td>

                        @if($course->status == 1)

                        <a href="{{ route('course.status',$course->id) }}"
                           class="btn btn-success btn-sm">

                            Active

                        </a>

                        @else

                        <a href="{{ route('course.status',$course->id) }}"
                           class="btn btn-danger btn-sm">

                            Inactive

                        </a>

                        @endif

                    </td>

                    <td>

                        <a href="{{ route('course.edit',$course->id) }}"
                           class="btn btn-warning btn-sm">

                            Edit

                        </a>

                        <a href="{{ route('course.delete',$course->id) }}"
                           onclick="return confirm('Delete Course?')"
                           class="btn btn-danger btn-sm">

                            Delete

                        </a>

                    </td>

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

@endsection