@extends('admin.layout.master')
@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow">
                    <div class="card-header">
                        <h3>
                            Add Mentor
                        </h3>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('mentor.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <!-- MENTOR ID -->
                            <div class="mb-3">
                                <label>
                                    Mentor ID
                                </label>
                                <input type="text" name="mentor_id" class="form-control" placeholder="DM191-35-2768">
                            </div>
                            <!-- NAME -->
                            <div class="mb-3">
                                <label>
                                    Name
                                </label>
                                <input type="text" name="name" class="form-control">
                            </div>
                            <!-- DESIGNATION -->
                            <div class="mb-3">
                                <label>
                                    Designation
                                </label>
                                <input type="text" name="designation" class="form-control">
                            </div>
                            <!-- CATEGORY -->
                            <div class="mb-3">
                                <label>
                                    Category
                                </label>
                                <select name="category" class="form-control">
                                    <option value="ceo">
                                        CEO | Founder
                                    </option>
                                    <option value="director">
                                        Executive Director
                                    </option>
                                    <option value="admin">
                                        Admin | HR
                                    </option>
                                    <option value="technical">Technical Mentor</option>
                                </select>
                            </div>
                            <!-- DEPARTMENT -->
                            <div class="mb-3">
                                <label>
                                    Department
                                </label>
                                <select name="department" class="form-control">
                                    <option value="Digital Marketing">
                                        Digital Marketing
                                    </option>
                                    <option value="Graphic Design">
                                        Graphic Design
                                    </option>
                                    <option value="Web Design">
                                        Web Design
                                    </option>
                                    <option value="Office Application">
                                        Office Application
                                    </option>
                                </select>
                            </div>
                            <!-- PHONE -->
                            <div class="mb-3">
                                <label>
                                    Phone
                                </label>
                                <input type="text" name="phone" class="form-control">
                            </div>
                            <!-- EMAIL -->
                            <div class="mb-3">
                                <label>
                                    Email
                                </label>
                                <input type="email" name="email" class="form-control">
                            </div>
                            <!-- DETAILS -->
                            <div class="mb-3">
                                <label>
                                    Details
                                </label>
                                <textarea name="details" class="form-control" rows="4"></textarea>
                            </div>
                            <!-- IMAGE -->
                            <div class="mb-3">
                                <label>
                                    Image
                                </label>
                                <input type="file" name="image" class="form-control">
                            </div>
                            <!-- STATUS -->
                            <div class="mb-3">
                                <label>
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
                            <button class="btn btn-primary">
                                Save Mentor
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
