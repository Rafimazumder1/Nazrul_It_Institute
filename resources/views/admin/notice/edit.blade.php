@extends('admin.layout.master')

@section('content')
    <div class="card">

        <div class="card-header d-flex justify-content-between">

            <h4>Edit Notice</h4>

            <a href="{{ route('notice.index') }}" class="btn btn-primary">

                Back

            </a>

        </div>

        <div class="card-body">

            <form action="{{ route('notice.update', $notice->id) }}" method="POST" enctype="multipart/form-data">

                @csrf

                <div class="mb-3">

                    <label class="form-label">

                        Notice Title

                    </label>

                    <input type="text" name="title" value="{{ $notice->title }}" class="form-control">

                </div>

                <div class="mb-3">

                    <label class="form-label">

                        Notice Type

                    </label>

                    <select name="type" class="form-control">

                        <option value="all" {{ $notice->type == 'all' ? 'selected' : '' }}>

                            All Notice

                        </option>

                        <option value="institute" {{ $notice->type == 'institute' ? 'selected' : '' }}>

                            Institute Notice

                        </option>

                        <option value="admission" {{ $notice->type == 'admission' ? 'selected' : '' }}>

                            Admission Notice

                        </option>

                    </select>

                </div>

                <div class="mb-3">

                    <label class="form-label">

                        Notice Description

                    </label>

                    <textarea name="notice_text" rows="6" class="form-control">{{ $notice->notice_text }}</textarea>

                </div>

                <div class="mb-3">

                    <label class="form-label">

                        Current PDF

                    </label>

                    <br>

                    @if ($notice->pdf)
                        <a href="{{ asset('uploads/notices/pdf/' . $notice->pdf) }}" target="_blank"
                            class="btn btn-info btn-sm">

                            View Current PDF

                        </a>
                    @else
                        <span class="text-danger">

                            No PDF Uploaded

                        </span>
                    @endif

                </div>

                <div class="mb-3">

                    <label class="form-label">

                        Upload New PDF

                    </label>

                    <input type="file" name="pdf" class="form-control">

                </div>

                <div class="mb-3">

                    <label class="form-label">

                        Current Image

                    </label>

                    <br>

                    @if ($notice->image)
                        <img src="{{ asset('uploads/notices/images/' . $notice->image) }}" width="150"
                            class="img-thumbnail">
                    @else
                        <span class="text-danger">

                            No Image Uploaded

                        </span>
                    @endif

                </div>

                <div class="mb-3">

                    <label class="form-label">

                        Upload New Image

                    </label>

                    <input type="file" name="image" class="form-control">

                </div>

                <div class="mb-3">

                    <label class="form-label">

                        Status

                    </label>

                    <select name="status" class="form-control">

                        <option value="1" {{ $notice->status == 1 ? 'selected' : '' }}>

                            Active

                        </option>

                        <option value="0" {{ $notice->status == 0 ? 'selected' : '' }}>

                            Inactive

                        </option>

                    </select>

                </div>

                <button type="submit" class="btn btn-success">

                    Update Notice

                </button>

            </form>

        </div>

    </div>
@endsection
