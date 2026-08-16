@extends('admin.layout.master')

@section('title','Manage Paid Courses')

@section('content')

<div class="card shadow">

    <div class="card-header bg-primary text-white">

        <div class="d-flex justify-content-between align-items-center">

            <h4 class="mb-0">

                Manage Paid Courses

            </h4>

            <a href="{{ route('paid.course.create') }}"
               class="btn btn-light">

                <i class="fa fa-plus"></i>

                Add Paid Course

            </a>

        </div>

    </div>

    <div class="card-body">

        @if(session('success'))

            <div class="alert alert-success">

                {{ session('success') }}

            </div>

        @endif

        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead class="table-dark">

                <tr>

                    <th width="60">

                        SL

                    </th>

                    <th>

                        Banner

                    </th>

                    <th>

                        Course

                    </th>

                    <th>

                        Category

                    </th>

                    <th>

                        Type

                    </th>

                    <th>

                        Mentor

                    </th>

                    <th>

                        Mode

                    </th>

                    <th>

                        Fee

                    </th>

                    <th>

                        Discount

                    </th>

                    <th>

                        Final Fee

                    </th>

                    <th>

                        Status

                    </th>

                    <th width="220">

                        Action

                    </th>

                </tr>

                </thead>

                <tbody>

                @forelse($courses as $key=>$course)

                    <tr>

                        <td>

                            {{ $key+1 }}

                        </td>

                        <td>

                            @if($course->banner)

                                <img src="{{ asset('uploads/paid-course/banner/'.$course->banner) }}"
                                     width="120">

                            @endif

                        </td>

                        <td>

                            <strong>

                                {{ $course->course_heading }}

                            </strong>

                            <br>

                            <small>

                                {{ $course->duration }}

                            </small>

                        </td>

                        <td>

                            {{ $course->category->name ?? '' }}

                        </td>

                        <td>

                            {{ $course->type->name ?? '' }}

                        </td>

                        <td>

                            {{ $course->mentor->name ?? '' }}

                        </td>

                        <td>

                            @if($course->course_mode=='online')

                                <span class="badge bg-success">

                                    Online

                                </span>

                            @else

                                <span class="badge bg-warning">

                                    Offline

                                </span>

                            @endif

                        </td>

                        <td>

                            ৳ {{ number_format($course->course_fee,2) }}

                        </td>

                        <td>

                            {{ number_format($course->discount_percentage,2) }} %

                            <br>

                            <small>

                                (-৳{{ number_format($course->discount_amount,2) }})

                            </small>

                        </td>

                        <td>

                            <strong>

                                ৳ {{ number_format($course->final_fee,2) }}

                            </strong>

                        </td>

                        <td>

                            @if($course->status==1)

                                <a href="{{ route('paid.course.status',$course->id) }}"
                                   class="btn btn-success btn-sm">

                                    Active

                                </a>

                            @else

                                <a href="{{ route('paid.course.status',$course->id) }}"
                                   class="btn btn-danger btn-sm">

                                    Inactive

                                </a>

                            @endif

                        </td>

                        <td>

                            <a href="{{ route('paid.course.edit',$course->id) }}"
                               class="btn btn-primary btn-sm">

                                <i class="fa fa-edit"></i>

                            </a>

                            <a href="{{ route('paid.course.delete',$course->id) }}"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Are you sure?')">

                                <i class="fa fa-trash"></i>

                            </a>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="12"
                            class="text-center">

                            No Course Found

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection