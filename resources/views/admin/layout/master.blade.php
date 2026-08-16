<!DOCTYPE html>
<html>

<head>
    <title>@yield('title')</title>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #f4f7fc;
            font-family: sans-serif;
        }

        .sidebar {
            width: 270px;
            height: 100vh;
            background: #111827;
            position: fixed;
            left: 0;
            top: 0;
            overflow-y: auto;
        }

        .logo {
            padding: 20px;
            text-align: center;
            color: white;
            border-bottom: 1px solid #374151;
        }

        .logo h4 {
            margin: 0;
        }

        .sidebar ul {
            list-style: none;
            padding: 0;
        }

        .sidebar ul li {
            border-bottom: 1px solid #1f2937;
        }

        .sidebar ul li a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 14px 20px;
        }

        .sidebar ul li a:hover {
            background: #2563eb;
        }

        .main-content {
            margin-left: 270px;
        }

        .topbar {
            height: 70px;
            background: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 25px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, .08);
        }

        .card-box {
            border: none;
            border-radius: 15px;
            color: white;
        }

        .bg-student {
            background: #2563eb;
        }

        .bg-teacher {
            background: #10b981;
        }

        .bg-course {
            background: #f59e0b;
        }

        .bg-income {
            background: #ef4444;
        }

        .stat-icon {
            font-size: 40px;
            opacity: .3;
        }

        .dashboard-body {
            padding: 25px;
        }

        .table-box {
            background: white;
            border-radius: 15px;
            padding: 20px;
        }
    </style>

</head>

<body>

    <div class="sidebar">

        <div class="logo">
            <h4>NAZRUL IT</h4>
            <small>ADMIN PANEL</small>
        </div>

        <ul>

            <li>
                <a href="{{ route('admin.dashboard') }}">
                    <i class="fa fa-gauge"></i>
                    Dashboard
                </a>
            </li>

            <li>
                <a href="#">
                    <i class="fa fa-image"></i>
                    Slider
                </a>
            </li>

            <li>
                <a href="#">
                    <i class="fa fa-bullhorn"></i>
                    Latest Update
                </a>
            </li>

            <li>
                <a href="#">
                    <i class="fa fa-link"></i>
                    Important Links
                </a>
            </li>

            <li>
                <a href="#">
                    <i class="fa fa-user-tie"></i>
                    CEO Message
                </a>
            </li>

            <li>
                <a href="{{ route('notice.index') }}">
                    <i class="fa fa-bell"></i>
                    Notice
                </a>
            </li>

            <li>
                <a href="#">
                    <i class="fa fa-calendar"></i>
                    Events
                </a>
            </li>

            {{-- <li>
                <a href="#">
                    <i class="fa fa-book"></i>
                    Courses
                </a>
            </li> --}}



            <li>
                <a href="#">
                    <i class="fa fa-book"></i>
                    Courses
                </a>

                <ul>

                    <li>

                        <a href="{{ route('course.category.index') }}">

                            Course Category

                        </a>

                    </li>

                    <li>

                        <a href="{{ route('course.index') }}">

                            Manage Courses

                        </a>

                    </li>

                </ul>
            </li>

            <li>
                <a href="{{ route('mentor.admin.index') }}">
                    <i class="fa fa-users"></i>
                    Mentors
                </a>
            </li>


            <li>

                <a href="#">

                    <i class="fa fa-laptop"></i>

                    Paid Courses

                </a>

                <ul>

                    <li>

                        <a href="{{ route('paid.course.category.index') }}">

                            Course Category

                        </a>

                    </li>

                    <li>

                        <a href="{{ route('paid.course.type.index') }}">

                            Course Type

                        </a>

                    </li>

                    <li>

            <a href="{{ route('paid.course.index') }}">

                Manage Paid Courses

            </a>

        </li>

                </ul>

            </li>




            <li>
                <a href="{{ route('certificate.admin.index') }}">
                    <i class="fa fa-users"></i>
                    Certificates
                </a>
            </li>

            <li>
                <a href="#">
                    <i class="fa fa-users"></i>
                    Students
                </a>
            </li>

            <li>
                <a href="#">
                    <i class="fa fa-chalkboard-user"></i>
                    Teachers
                </a>
            </li>

            <li>
                <a href="#">
                    <i class="fa fa-image"></i>
                    Gallery
                </a>
            </li>

            <li>
                <a href="#">
                    <i class="fa fa-newspaper"></i>
                    News
                </a>
            </li>

            <li>
                <a href="#">
                    <i class="fa fa-money-bill"></i>
                    Payments
                </a>
            </li>

            <li>
                <a href="#">
                    <i class="fa fa-chart-line"></i>
                    Reports
                </a>
            </li>

            <li>
                <a href="#">
                    <i class="fa fa-gear"></i>
                    Settings
                </a>
            </li>

        </ul>

    </div>


    <div class="main-content">

        <div class="topbar">

            <h5>Admin Dashboard</h5>

            <div class="d-flex align-items-center">

                <i class="fa fa-bell me-3"></i>

                <i class="fa fa-envelope me-3"></i>

                <!-- Dropdown -->
                <div class="dropdown">
                    <a class="dropdown-toggle text-dark text-decoration-none" href="#" role="button"
                        data-bs-toggle="dropdown" aria-expanded="false">

                        <strong>{{ Auth::user()->name }}</strong>
                    </a>

                    <ul class="dropdown-menu dropdown-menu-end">

                        <!-- Profile -->
                        <li>
                            <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                Profile
                            </a>
                        </li>

                        <!-- Logout -->
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf

                                <button type="submit" class="dropdown-item">
                                    Log Out
                                </button>
                            </form>
                        </li>

                    </ul>
                </div>

            </div>

        </div>

        <div class="dashboard-body">

            @yield('content')

        </div>

    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
