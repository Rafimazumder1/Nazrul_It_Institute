@extends('admin.layout.master')

@section('title', 'Edit Paid Course Type')

@section('content')

<div class="container-fluid">

    <div class="row">

        <div class="col-lg-8 mx-auto">

            <div class="card shadow">

                <div class="card-header bg-warning">

                    <div class="d-flex justify-content-between align-items-center">

                        <h4 class="mb-0 text-dark">

                            <i class="fa fa-pen"></i>

                            Edit Paid Course Type

                        </h4>

                        <a href="{{ route('paid.course.type.index') }}"
                            class="btn btn-dark btn-sm">

                            <i class="fa fa-arrow-left"></i>

                            Back

                        </a>

                    </div>

                </div>

                <div class="card-body">

                    <form
                        action="{{ route('paid.course.type.update',$type->id) }}"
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
                                    {{ old('category_id',$type->category_id)==$category->id ? 'selected':'' }}>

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

                            </label>

                            <input
                                type="text"
                                name="name"
                                value="{{ old('name',$type->name) }}"
                                class="form-control @error('name') is-invalid @enderror">

                            @error('name')

                            <div class="invalid-feedback">

                                {{ $message }}

                            </div>

                            @enderror

                        </div>

                        {{-- Slug --}}

                        <div class="mb-3">

                            <label class="form-label fw-bold">

                                Slug

                            </label>

                            <input
                                type="text"
                                value="{{ $type->slug }}"
                                class="form-control"
                                readonly>

                        </div>

                        {{-- Description --}}

                        <div class="mb-3">

                            <label class="form-label fw-bold">

                                Description

                            </label>

                            <textarea
                                name="description"
                                rows="4"
                                class="form-control">{{ old('description',$type->description) }}</textarea>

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
                                        value="{{ old('serial',$type->serial) }}"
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

                                        <option
                                            value="1"
                                            {{ $type->status==1 ? 'selected':'' }}>

                                            Active

                                        </option>

                                        <option
                                            value="0"
                                            {{ $type->status==0 ? 'selected':'' }}>

                                            Inactive

                                        </option>

                                    </select>

                                </div>

                            </div>

                        </div>

                        <hr>

                        <div class="text-end">

                            <a
                                href="{{ route('paid.course.type.index') }}"
                                class="btn btn-secondary">

                                Cancel

                            </a>

                            <button
                                type="submit"
                                class="btn btn-warning">

                                <i class="fa fa-floppy-disk"></i>

                                Update Course Type

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection