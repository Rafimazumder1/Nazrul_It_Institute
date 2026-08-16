@extends('admin.layout.master')

@section('content')

<div class="container-fluid">

    <div class="row mb-4">

        <div class="col-md-6">

            <h3 class="fw-bold text-success">
                Course Category Management
            </h3>

            <p class="text-muted">
                Manage all free course categories
            </p>

        </div>

        <div class="col-md-6 text-end">

            <a href="{{ route('course.category.create') }}"
               class="btn btn-success">

                <i class="fa fa-plus"></i>
                Add New Category

            </a>

        </div>

    </div>

    @if(session('success'))

        <div class="alert alert-success">

            {{ session('success') }}

        </div>

    @endif

    <div class="card shadow border-0">

        <div class="card-header bg-white">

            <div class="row">

                <div class="col-md-6">

                    <h5 class="mb-0">
                        Category List
                    </h5>

                </div>

                <div class="col-md-6">

                    <input
                        type="text"
                        id="searchInput"
                        class="form-control"
                        placeholder="Search Category...">

                </div>

            </div>

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table
                    class="table table-hover align-middle"
                    id="categoryTable">

                    <thead>

                        <tr>

                            <th>ID</th>

                            <th>Category Name</th>

                            <th>Slug</th>

                            <th>Status</th>

                            <th>Created</th>

                            <th width="220">
                                Action
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($categories as $category)

                        <tr>

                            <td>

                                {{ $category->id }}

                            </td>

                            <td>

                                <strong>

                                    {{ $category->name }}

                                </strong>

                            </td>

                            <td>

                                {{ $category->slug }}

                            </td>

                            <td>

                                @if($category->status == 1)

                                    <span class="badge bg-success">

                                        Active

                                    </span>

                                @else

                                    <span class="badge bg-danger">

                                        Inactive

                                    </span>

                                @endif

                            </td>

                            <td>

                                {{ $category->created_at->format('d M Y') }}

                            </td>

                            <td>

                                <a href="{{ route('course.category.status',$category->id) }}"
                                   class="btn btn-sm btn-success">

                                    <i class="fa fa-toggle-on"></i>

                                </a>

                                <a href="{{ route('course.category.edit',$category->id) }}"
                                   class="btn btn-sm btn-warning">

                                    <i class="fa fa-edit"></i>

                                </a>

                                <a href="{{ route('course.category.delete',$category->id) }}"
                                   onclick="return confirm('Delete this category?')"
                                   class="btn btn-sm btn-danger">

                                    <i class="fa fa-trash"></i>

                                </a>

                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td colspan="6"
                                class="text-center text-danger">

                                No Category Found

                            </td>

                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<script>

document.getElementById("searchInput")
.addEventListener("keyup", function() {

    let value = this.value.toLowerCase();

    let rows = document.querySelectorAll(
        "#categoryTable tbody tr"
    );

    rows.forEach(function(row){

        row.style.display =
            row.innerText.toLowerCase()
            .includes(value)
            ? ""
            : "none";

    });

});

</script>

@endsection