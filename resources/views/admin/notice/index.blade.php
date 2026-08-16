@extends('admin.layout.master')

@section('content')

@php
use Illuminate\Support\Str;
@endphp

<div class="card">

    <div class="card-header d-flex justify-content-between align-items-center">

        <h4>Manage Notices</h4>

        <a href="{{ route('notice.create') }}"
           class="btn btn-primary">

            Add Notice

        </a>

    </div>

    <div class="card-body">

        @if(session('success'))

            <div class="alert alert-success">

                {{ session('success') }}

            </div>

        @endif

        <div class="table-responsive">

            <table class="table table-bordered table-hover">

                <thead>

                    <tr>

                        <th>ID</th>

                        <th>Title</th>

                        <th>Type</th>

                        <th>Description</th>

                        <th>PDF</th>

                        <th>Image</th>

                        <th>Status</th>

                        <th width="180">Action</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($notices as $notice)

                    <tr>

                        <td>

                            {{ $notice->id }}

                        </td>

                        <td>

                            {{ $notice->title }}

                        </td>

                        <td>

                            @if($notice->type == 'all')

                                <span class="badge bg-primary">
                                    All Notice
                                </span>

                            @elseif($notice->type == 'institute')

                                <span class="badge bg-success">
                                    Institute Notice
                                </span>

                            @elseif($notice->type == 'admission')

                                <span class="badge bg-warning text-dark">
                                    Admission Notice
                                </span>

                            @endif

                        </td>

                        <td>

                            {{ Str::limit($notice->notice_text,80) }}

                        </td>

                        <td>

                            @if($notice->pdf)

                                <a href="{{ asset('uploads/notices/pdf/'.$notice->pdf) }}"
                                   target="_blank"
                                   class="btn btn-info btn-sm">

                                    View PDF

                                </a>

                            @else

                                <span class="text-danger">

                                    No PDF

                                </span>

                            @endif

                        </td>

                        <td>

                            @if($notice->image)

                                <img
                                    src="{{ asset('uploads/notices/images/'.$notice->image) }}"
                                    width="80"
                                    height="60"
                                    style="object-fit:cover;">

                            @else

                                <span class="text-danger">

                                    No Image

                                </span>

                            @endif

                        </td>

                        <td>

                            @if($notice->status == 1)

                                <a href="{{ route('notice.status',$notice->id) }}"
                                   class="btn btn-success btn-sm">

                                    Active

                                </a>

                            @else

                                <a href="{{ route('notice.status',$notice->id) }}"
                                   class="btn btn-danger btn-sm">

                                    Inactive

                                </a>

                            @endif

                        </td>

                        <td>

                            <a href="{{ route('notice.edit',$notice->id) }}"
                               class="btn btn-warning btn-sm">

                                Edit

                            </a>

                            <a href="{{ route('notice.delete',$notice->id) }}"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Are you sure?')">

                                Delete

                            </a>

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="8" class="text-center">

                            No Notice Found

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection