@extends('admin.layout.master')

@section('title', 'Paid Course Type')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h4 class="mb-1">

            Paid Course Type List

        </h4>

        <small class="text-muted">

            Manage All Paid Course Types

        </small>

    </div>

    <a href="{{ route('paid.course.type.create') }}"
        class="btn btn-primary">

        <i class="fa fa-plus"></i>

        Add Course Type

    </a>

</div>


@if(session('success'))

<div class="alert alert-success alert-dismissible fade show">

    {{ session('success') }}

    <button
        class="btn-close"
        data-bs-dismiss="alert">
    </button>

</div>

@endif



<div class="card shadow">

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead class="table-dark">

                    <tr>

                        <th width="60">

                            SL

                        </th>

                        <th>

                            Category

                        </th>

                        <th>

                            Course Type

                        </th>

                        <th>

                            Description

                        </th>

                        <th width="90">

                            Serial

                        </th>

                        <th width="120">

                            Status

                        </th>

                        <th width="180">

                            Action

                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($types as $key=>$type)

                    <tr>

                        <td>

                            {{ $key+1 }}

                        </td>

                        <td>

                            {{ $type->category->name }}

                        </td>

                        <td>

                            {{ $type->name }}

                        </td>

                        <td>

                            {{ $type->description }}

                        </td>

                        <td>

                            {{ $type->serial }}

                        </td>

                        <td>

                            @if($type->status==1)

                            <a
                                href="{{ route('paid.course.type.status',$type->id) }}"
                                class="btn btn-success btn-sm">

                                Active

                            </a>

                            @else

                            <a
                                href="{{ route('paid.course.type.status',$type->id) }}"
                                class="btn btn-danger btn-sm">

                                Inactive

                            </a>

                            @endif

                        </td>

                        <td>

                            <a
                                href="{{ route('paid.course.type.edit',$type->id) }}"
                                class="btn btn-warning btn-sm">

                                <i class="fa fa-edit"></i>

                            </a>

                            <a
                                href="{{ route('paid.course.type.delete',$type->id) }}"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Delete this Course Type?')">

                                <i class="fa fa-trash"></i>

                            </a>

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td
                            colspan="7"
                            class="text-center text-danger">

                            No Course Type Found

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection