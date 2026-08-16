@extends('admin.layout.master')

@section('title')
    Edit Mentor
@endsection

@section('content')
    <div class="container py-5">

        <div class="row justify-content-center">

            <div class="col-lg-8">

                <div class="card shadow">

                    <div class="card-header">

                        <h3>
                            Edit Mentor
                        </h3>

                    </div>

                    <div class="card-body">

                        <form action="{{ route('mentor.update', $mentor->id) }}" method="POST" enctype="multipart/form-data">

                            @csrf

                            <!-- MENTOR ID -->

                            <div class="mb-3">

                                <label>
                                    Mentor ID
                                </label>

                                <input type="text" name="mentor_id" value="{{ $mentor->mentor_id }}"
                                    class="form-control">

                            </div>

                            <!-- NAME -->

                            <div class="mb-3">

                                <label>
                                    Name
                                </label>

                                <input type="text" name="name" value="{{ $mentor->name }}" class="form-control">

                            </div>

                            <!-- DESIGNATION -->

                            <div class="mb-3">

                                <label>
                                    Designation
                                </label>

                                <input type="text" name="designation" value="{{ $mentor->designation }}"
                                    class="form-control">

                            </div>

                            <!-- CATEGORY -->

                            <div class="mb-3">

                                <label>
                                    Category
                                </label>

                                <select name="category" class="form-control">

                                    <option value="ceo" {{ $mentor->category == 'ceo' ? 'selected' : '' }}>

                                        CEO | Founder

                                    </option>

                                    <option value="director" {{ $mentor->category == 'director' ? 'selected' : '' }}>

                                        Executive Director

                                    </option>

                                    <option value="admin" {{ $mentor->category == 'admin' ? 'selected' : '' }}>

                                        Admin | HR

                                    </option>

                                </select>

                            </div>

                            <!-- DEPARTMENT -->

                            <div class="mb-3">

                                <label>
                                    Department
                                </label>

                                <input type="text" name="department" value="{{ $mentor->department }}"
                                    class="form-control">

                            </div>

                            <!-- PHONE -->

                            <div class="mb-3">

                                <label>
                                    Phone
                                </label>

                                <input type="text" name="phone" value="{{ $mentor->phone }}" class="form-control">

                            </div>

                            <!-- EMAIL -->

                            <div class="mb-3">

                                <label>
                                    Email
                                </label>

                                <input type="email" name="email" value="{{ $mentor->email }}" class="form-control">

                            </div>

                            <!-- DETAILS -->

                            <div class="mb-3">

                                <label>
                                    Details
                                </label>

                                <textarea name="details" rows="4" class="form-control">{{ $mentor->details }}</textarea>

                            </div>

                            <!-- IMAGE -->

                            <div class="mb-3">

                                <label>
                                    Image
                                </label>

                                <input type="file" name="image" class="form-control">

                            </div>

                            <!-- CURRENT IMAGE -->

                            @if ($mentor->image)
                                <div class="mb-3">

                                    <img src="{{ asset('uploads/mentor/' . $mentor->image) }}" width="120"
                                        style="border-radius:10px;">

                                </div>
                            @endif

                            <!-- STATUS -->

                            <div class="mb-3">

                                <label>
                                    Status
                                </label>

                                <select name="status" class="form-control">

                                    <option value="1" {{ $mentor->status == 1 ? 'selected' : '' }}>

                                        Active

                                    </option>

                                    <option value="0" {{ $mentor->status == 0 ? 'selected' : '' }}>

                                        Inactive

                                    </option>

                                </select>

                            </div>

                            <button class="btn btn-primary">

                                Update Mentor

                            </button>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>
@endsection
