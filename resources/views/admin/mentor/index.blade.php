@extends('admin.layout.master')

@section('title')
    Mentor List
@endsection

@section('content')
    <style>
        .mentor-page {
            padding: 80px 0;
            background: #f5f7fb;
            min-height: 100vh;
        }

        .mentor-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .mentor-title {
            font-size: 36px;
            font-weight: 800;
            color: #111;
            margin: 0;
        }

        .add-btn {
            background: #0d6efd;
            color: #fff;
            text-decoration: none;
            padding: 12px 24px;
            border-radius: 10px;
            font-weight: 600;
            transition: .3s;
        }

        .add-btn:hover {
            background: #084298;
            color: #fff;
        }

        .mentor-table {
            background: #fff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 5px 25px rgba(0, 0, 0, .08);
        }

        .table {
            margin-bottom: 0;
        }

        .table thead {
            background: #0d6efd;
            color: #fff;
        }

        .table th {
            padding: 18px 15px;
            font-size: 15px;
            font-weight: 700;
            border: none;
            white-space: nowrap;
        }

        .table td {
            padding: 18px 15px;
            vertical-align: middle;
            border-color: #f1f1f1;
        }

        .mentor-img {
            width: 70px;
            height: 70px;
            object-fit: cover;
            border-radius: 50%;
            border: 3px solid #0d6efd;
        }

        .badge-status {
            padding: 8px 14px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 600;
        }

        .active-status {
            background: #d1e7dd;
            color: #0f5132;
        }

        .inactive-status {
            background: #f8d7da;
            color: #842029;
        }

        .action-btn {
            display: inline-block;
            padding: 10px 15px;
            border-radius: 8px;
            color: #fff;
            font-size: 14px;
        }

        .action-btn {
            display: inline-block;
            padding: 10px 15px;
            border-radius: 8px;
            color: #fff;
            font-size: 14px;
            transition: .3s;
        }

        .edit-btn {
            background: #198754;
        }

        .edit-btn:hover {
            background: #146c43;
        }

        .delete-btn {
            background: #dc3545;
        }

        .delete-btn:hover {
            background: #bb2d3b;
        }

        .empty-data {
            text-align: center;
            padding: 60px 20px;
        }

        .empty-data h4 {
            font-size: 28px;
            font-weight: 700;
            color: #dc3545;
        }

        @media(max-width:768px) {

            .mentor-title {
                font-size: 28px;
            }

            .mentor-header {
                flex-direction: column;
                align-items: flex-start;
            }

        }
    </style>

    <section class="mentor-page">

        <div class="container">

            <!-- HEADER -->

            <div class="mentor-header">

                <h2 class="mentor-title">
                    Mentor List
                </h2>

                <a href="{{ route('mentor.create') }}" class="add-btn">

                    + Add Mentor

                </a>

            </div>

            <!-- SUCCESS MESSAGE -->

            @if (session('success'))
                <div class="alert alert-success">

                    {{ session('success') }}

                </div>
            @endif

            <!-- TABLE -->

            <div class="mentor-table">

                <div class="table-responsive">

                    <table class="table align-middle">

                        <thead>

                            <tr>

                                <th>#</th>

                                <th>Image</th>

                                <th>Mentor ID</th>

                                <th>Name</th>

                                <th>Designation</th>

                                <th>Category</th>

                                <th>Department</th>

                                <th>Phone</th>

                                <th>Status</th>

                                <th>Action</th>

                            </tr>

                        </thead>

                        <tbody>

                            @forelse($mentors as $key => $mentor)
                                <tr>

                                    <!-- SERIAL -->

                                    <td>
                                        {{ $key + 1 }}
                                    </td>

                                    <!-- IMAGE -->

                                    <td>

                                        @if ($mentor->image)
                                            <img src="{{ asset('uploads/mentor/' . $mentor->image) }}" class="mentor-img">
                                        @else
                                            <img src="https://via.placeholder.com/70" class="mentor-img">
                                        @endif

                                    </td>

                                    <!-- MENTOR ID -->

                                    <td>

                                        <strong>

                                            {{ $mentor->mentor_id }}

                                        </strong>

                                    </td>

                                    <!-- NAME -->

                                    <td>

                                        {{ $mentor->name }}

                                    </td>

                                    <!-- DESIGNATION -->

                                    <td>

                                        {{ $mentor->designation }}

                                    </td>

                                    <!-- CATEGORY -->

                                    <td>

                                        @if ($mentor->category == 'ceo')
                                            CEO | Founder
                                        @elseif($mentor->category == 'director')
                                            Executive Director
                                        @elseif($mentor->category == 'admin')
                                            Admin | HR
                                        @else
                                            {{ $mentor->category }}
                                        @endif

                                    </td>

                                    <!-- DEPARTMENT -->

                                    <td>

                                        {{ $mentor->department }}

                                    </td>

                                    <!-- PHONE -->

                                    <td>

                                        {{ $mentor->phone }}

                                    </td>

                                    <!-- STATUS -->

                                    <td>

                                        @if ($mentor->status == 1)
                                            <span class="badge-status active-status">

                                                Active

                                            </span>
                                        @else
                                            <span class="badge-status inactive-status">

                                                Inactive

                                            </span>
                                        @endif

                                    </td>

                                    <!-- ACTION -->

                                    <td>

                                        <!-- EDIT -->

                                        <a href="{{ route('mentor.edit', $mentor->id) }}"
                                            class="action-btn edit-btn text-decoration-none me-2">

                                            Edit

                                        </a>

                                        <!-- DELETE -->

                                        <a href="{{ route('mentor.delete', $mentor->id) }}"
                                            onclick="return confirm('Are you sure to delete?')"
                                            class="action-btn delete-btn text-decoration-none me-2">

                                            Delete

                                        </a>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="10">

                                        <div class="empty-data">

                                            <h4>

                                                No Mentor Found

                                            </h4>

                                        </div>

                                    </td>

                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </section>
@endsection
