@extends('admin.layout.master')

@section('content')

<div class="card">

    <div class="card-header">
        <h4>Add New Notice</h4>
    </div>

    <div class="card-body">

        <form action="{{ route('notice.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="mb-3">

                <label class="form-label">
                    Notice Title
                </label>

                <input
                    type="text"
                    name="title"
                    class="form-control">

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Notice Type
                </label>

                <select
                    name="type"
                    class="form-control">

                    <option value="all">
                        All Notice
                    </option>

                    <option value="institute">
                        Institute Notice
                    </option>

                    <option value="admission">
                        Admission Notice
                    </option>

                </select>

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Notice Description
                </label>

                <textarea
                    name="notice_text"
                    rows="6"
                    class="form-control"></textarea>

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Upload PDF
                </label>

                <input
                    type="file"
                    name="pdf"
                    class="form-control">

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Upload Image
                </label>

                <input
                    type="file"
                    name="image"
                    class="form-control">

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Status
                </label>

                <select
                    name="status"
                    class="form-control">

                    <option value="1">
                        Active
                    </option>

                    <option value="0">
                        Inactive
                    </option>

                </select>

            </div>

            <button
                type="submit"
                class="btn btn-success">

                Save Notice

            </button>

        </form>

    </div>

</div>

@endsection