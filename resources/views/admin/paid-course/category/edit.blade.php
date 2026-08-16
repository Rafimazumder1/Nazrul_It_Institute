@extends('admin.layout.master')

@section('title', 'Edit Paid Course Category')

@section('content')

<div class="container-fluid">

    <div class="row">

        <div class="col-md-8 mx-auto">

            <div class="card shadow border-0">

                <div class="card-header bg-warning">

                    <div class="d-flex justify-content-between align-items-center">

                        <h4 class="mb-0 text-dark">

                            <i class="fa fa-pen-to-square"></i>

                            Edit Paid Course Category

                        </h4>

                        <a href="{{ route('paid.course.category.index') }}"
                            class="btn btn-dark btn-sm">

                            <i class="fa fa-arrow-left"></i>

                            Back

                        </a>

                    </div>

                </div>

                <div class="card-body">

                    <form
                        action="{{ route('paid.course.category.update', $category->id) }}"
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
                                value="{{ old('name', $category->name) }}"
                                class="form-control @error('name') is-invalid @enderror"
                                placeholder="Enter Category Name">

                            @error('name')

                                <div class="invalid-feedback">

                                    {{ $message }}

                                </div>

                            @enderror

                        </div>

                        {{-- Slug (Readonly) --}}

                        <div class="mb-3">

                            <label class="form-label fw-bold">

                                Slug

                            </label>

                            <input
                                type="text"
                                class="form-control"
                                value="{{ $category->slug }}"
                                readonly>

                        </div>

                        {{-- Status --}}

                        <div class="mb-4">

                            <label class="form-label fw-bold">

                                Status

                            </label>

                            <select
                                name="status"
                                class="form-select">

                                <option
                                    value="1"
                                    {{ $category->status == 1 ? 'selected' : '' }}>

                                    Active

                                </option>

                                <option
                                    value="0"
                                    {{ $category->status == 0 ? 'selected' : '' }}>

                                    Inactive

                                </option>

                            </select>

                        </div>

                        {{-- Buttons --}}

                        <div class="text-end">

                            <a href="{{ route('paid.course.category.index') }}"
                                class="btn btn-secondary">

                                <i class="fa fa-xmark"></i>

                                Cancel

                            </a>

                            <button
                                type="submit"
                                class="btn btn-warning">

                                <i class="fa fa-floppy-disk"></i>

                                Update Category

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection