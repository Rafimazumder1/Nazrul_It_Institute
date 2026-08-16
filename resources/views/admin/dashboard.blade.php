@extends('admin.layout.master')

@section('title', 'Dashboard')

@section('content')

    <div class="row">

        <div class="col-md-3 mb-4">

            <div class="card card-box bg-student">

                <div class="card-body">

                    <div class="d-flex justify-content-between">

                        <div>
                            <h3>1200</h3>
                            <p>Total Students</p>
                        </div>

                        <i class="fa fa-user-graduate stat-icon"></i>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-md-3 mb-4">

            <div class="card card-box bg-teacher">

                <div class="card-body">

                    <div class="d-flex justify-content-between">

                        <div>
                            <h3>25</h3>
                            <p>Total Teachers</p>
                        </div>

                        <i class="fa fa-chalkboard-user stat-icon"></i>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-md-3 mb-4">

            <div class="card card-box bg-course">

                <div class="card-body">

                    <div class="d-flex justify-content-between">

                        <div>
                            <h3>12</h3>
                            <p>Total Courses</p>
                        </div>

                        <i class="fa fa-book stat-icon"></i>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-md-3 mb-4">

            <div class="card card-box bg-income">

                <div class="card-body">

                    <div class="d-flex justify-content-between">

                        <div>
                            <h3>250000</h3>
                            <p>Total Income</p>
                        </div>

                        <i class="fa fa-money-bill stat-icon"></i>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <div class="row">

        <div class="col-md-8">

            <div class="table-box">

                <h5 class="mb-3">
                    Recent Admissions
                </h5>

                <table class="table">

                    <tr>
                        <th>Name</th>
                        <th>Course</th>
                        <th>Phone</th>
                    </tr>

                    <tr>
                        <td>Rahim</td>
                        <td>Web Design</td>
                        <td>017xxxxxxxx</td>
                    </tr>

                </table>

            </div>

        </div>

        <div class="col-md-4">

            <div class="table-box">

                <h5 class="mb-3">
                    Quick Actions
                </h5>

                <div class="d-grid gap-2">

                    <a href="#" class="btn btn-primary">
                        Add Student
                    </a>

                    <a href="#" class="btn btn-success">
                        Add Teacher
                    </a>

                    <a href="#" class="btn btn-warning">
                        Add Course
                    </a>

                    <a href="{{ route('notice.create') }}" class="btn btn-danger">
                        Add Notice
                    </a>

                </div>

            </div>

        </div>

    </div>

@endsection
