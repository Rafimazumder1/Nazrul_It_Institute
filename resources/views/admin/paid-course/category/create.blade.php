@extends('admin.layout.master')

@section('title', 'Add Paid Course Category')

@section('content')

<div class="container-fluid">

    <div class="row">

        <div class="col-md-8 mx-auto">

            <div class="card shadow border-0">

                <div class="card-header bg-primary text-white">

                    <div class="d-flex justify-content-between align-items-center">

                        <h4 class="mb-0">

                            <i class="fa fa-plus-circle"></i>

                            Add Paid Course Category

                        </h4>

                        <a href="{{ route('paid.course.category.index') }}"
                            class="btn btn-light btn-sm">

                            <i class="fa fa-arrow-left"></i>

                            Back

                        </a>

                    </div>

                </div>

                <div class="card-body">

                    <form
                        action="{{ route('paid.course.category.store') }}"
                        method="POST">

                        @csrf

                        {{-- Category Name --}}

                        <div class="mb-3">

                            <label class="form-label fw-bold">

                                Category Name

                                <span class="text-danger">*</span>

                            </label>

                            <input
                                type="text"
                                name="name"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name') }}"
                                placeholder="Enter Category Name">

                            @error('name')

                                <div class="invalid-feedback">

                                    {{ $message }}

                                </div>

                            @enderror

                        </div>

                        {{-- Status --}}

                        <div class="mb-4">

                            <label class="form-label fw-bold">

                                Status

                            </label>

                            <select
                                name="status"
                                class="form-select">

                                <option value="1">

                                    Active

                                </option>

                                <option value="0">

                                    Inactive

                                </option>

                            </select>

                        </div>

                        {{-- Button --}}

                        <div class="text-end">

                            <button
                                type="reset"
                                class="btn btn-secondary">

                                <i class="fa fa-rotate-left"></i>

                                Reset

                            </button>

                            <button
                                type="submit"
                                class="btn btn-primary">

                                <i class="fa fa-floppy-disk"></i>

                                Save Category

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection