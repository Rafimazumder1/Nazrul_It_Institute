@extends('admin.layout.master')

@section('content')

    <div class="container-fluid">

        <div class="row">

            <div class="col-md-8 mx-auto">

                <div class="card shadow border-0">

                    <div class="card-header bg-warning text-dark">

                        <h4 class="mb-0">

                            <i class="fa fa-edit"></i>

                            Edit Course Category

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

                        <form action="{{ route('course.category.update', $category->id) }}" method="POST">

                            @csrf

                            <div class="mb-3">

                                <label class="form-label">

                                    Category Name

                                </label>

                                <input type="text" name="name" value="{{ $category->name }}" class="form-control">

                            </div>

                            <div class="mb-3">

                                <label class="form-label">

                                    Status

                                </label>

                                <select name="status" class="form-control">

                                    <option value="1" {{ $category->status == 1 ? 'selected' : '' }}>

                                        Active

                                    </option>

                                    <option value="0" {{ $category->status == 0 ? 'selected' : '' }}>

                                        Inactive

                                    </option>

                                </select>

                            </div>

                            <button type="submit" class="btn btn-warning">

                                <i class="fa fa-save"></i>

                                Update Category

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
