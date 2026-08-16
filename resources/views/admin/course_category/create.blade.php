@extends('admin.layout.master')

@section('content')

    <div class="container-fluid">

        <div class="row">

            <div class="col-md-8 mx-auto">

                <div class="card shadow border-0">

                    <div class="card-header bg-success text-white">

                        <h4 class="mb-0">

                            <i class="fa fa-plus-circle"></i>

                            Add New Course Category

                        </h4>

                    </div>

                    <div class="card-body">

                        @if ($errors->any())
                            <div class="alert alert-danger">

                                <ul class="mb-0">

                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach

                                </ul>

                            </div>
                        @endif

                        <form action="{{ route('course.category.store') }}" method="POST">

                            @csrf

                            <div class="mb-3">

                                <label class="form-label">

                                    Category Name

                                </label>

                                <input type="text" name="name" class="form-control" placeholder="Enter Category Name">

                            </div>

                            <div class="mb-3">

                                <label class="form-label">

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

                            <button type="submit" class="btn btn-success">

                                <i class="fa fa-save"></i>

                                Save Category

                            </button>

                            <a href="{{ route('course.category.index') }}" class="btn btn-secondary">

                                Back

                            </a>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

@endsection
