@extends('admin.layout.master')

@section('title', 'Add Paid Course Type')

@section('content')

<div class="container-fluid">

    <div class="row">

        <div class="col-lg-8 mx-auto">

            <div class="card shadow">

                <div class="card-header bg-primary text-white">

                    <div class="d-flex justify-content-between align-items-center">

                        <h4 class="mb-0">

                            <i class="fa fa-plus-circle"></i>

                            Add Paid Course Type

                        </h4>

                        <a href="{{ route('paid.course.type.index') }}"
                            class="btn btn-light btn-sm">

                            <i class="fa fa-arrow-left"></i>

                            Back

                        </a>

                    </div>

                </div>

                <div class="card-body">

                    <form
                        action="{{ route('paid.course.type.store') }}"
                        method="POST">

                        @csrf

                        {{-- Category --}}

                        <div class="mb-3">

                            <label class="form-label fw-bold">

                                Course Category

                                <span class="text-danger">*</span>

                            </label>

                            <select
                                name="category_id"
                                class="form-select @error('category_id') is-invalid @enderror">

                                <option value="">

                                    Select Category

                                </option>

                                @foreach($categories as $category)

                                <option
                                    value="{{ $category->id }}"
                                    {{ old('category_id')==$category->id ? 'selected':'' }}>

                                    {{ $category->name }}

                                </option>

                                @endforeach

                            </select>

                            @error('category_id')

                            <div class="invalid-feedback">

                                {{ $message }}

                            </div>

                            @enderror

                        </div>

                        {{-- Course Type Name --}}

                        <div class="mb-3">

                            <label class="form-label fw-bold">

                                Course Type Name

                                <span class="text-danger">*</span>

                            </label>

                            <input
                                type="text"
                                name="name"
                                value="{{ old('name') }}"
                                class="form-control @error('name') is-invalid @enderror"
                                placeholder="Example : Online">

                            @error('name')

                            <div class="invalid-feedback">

                                {{ $message }}

                            </div>

                            @enderror

                        </div>

                        {{-- Description --}}

                        <div class="mb-3">

                            <label class="form-label fw-bold">

                                Description

                            </label>

                            <textarea
                                name="description"
                                rows="4"
                                class="form-control"
                                placeholder="Write Description">{{ old('description') }}</textarea>

                        </div>

                        <div class="row">

                            {{-- Serial --}}

                            <div class="col-md-6">

                                <div class="mb-3">

                                    <label class="form-label fw-bold">

                                        Serial

                                    </label>

                                    <input
                                        type="number"
                                        name="serial"
                                        value="{{ old('serial',1) }}"
                                        class="form-control">

                                </div>

                            </div>

                            {{-- Status --}}

                            <div class="col-md-6">

                                <div class="mb-3">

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

                            </div>

                        </div>

                        <hr>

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

                                Save Course Type

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection