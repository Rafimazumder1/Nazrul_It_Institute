@extends('admin.layout.master')

@section('title', 'Paid Course Category')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h4 class="mb-1">
                Paid Course Categories
            </h4>

            <small class="text-muted">
                Manage all paid course categories
            </small>

        </div>

        <a href="{{ route('paid.course.category.create') }}"
            class="btn btn-primary">

            <i class="fa fa-plus"></i>
            Add Category

        </a>

    </div>


    {{-- Success Message --}}

    @if (session('success'))

        <div class="alert alert-success alert-dismissible fade show">

            {{ session('success') }}

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert">
            </button>

        </div>

    @endif


    <div class="table-box">

        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead class="table-dark">

                    <tr>

                        <th width="80">
                            SL
                        </th>

                        <th>
                            Category Name
                        </th>

                        <th>
                            Slug
                        </th>

                        <th width="120">
                            Status
                        </th>

                        <th width="220">
                            Action
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($categories as $key => $category)

                        <tr>

                            <td>

                                {{ $key + 1 }}

                            </td>

                            <td>

                                {{ $category->name }}

                            </td>

                            <td>

                                {{ $category->slug }}

                            </td>

                            <td>

                                @if ($category->status == 1)

                                    <a href="{{ route('paid.course.category.status', $category->id) }}"
                                        class="btn btn-success btn-sm">

                                        Active

                                    </a>

                                @else

                                    <a href="{{ route('paid.course.category.status', $category->id) }}"
                                        class="btn btn-danger btn-sm">

                                        Inactive

                                    </a>

                                @endif

                            </td>

                            <td>

                                <a href="{{ route('paid.course.category.edit', $category->id) }}"
                                    class="btn btn-warning btn-sm">

                                    <i class="fa fa-edit"></i>
                                    Edit

                                </a>

                                <a href="{{ route('paid.course.category.delete', $category->id) }}"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Are you sure to delete this category ?')">

                                    <i class="fa fa-trash"></i>
                                    Delete

                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="5" class="text-center text-danger">

                                No Category Found

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

@endsection