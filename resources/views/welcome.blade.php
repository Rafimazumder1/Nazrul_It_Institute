<!DOCTYPE html>
<html>
<head>
    <title>Institute Management System</title>
    @vite(['resources/css/app.css'])
</head>
<body>

<div class="container text-center mt-5">

    <h1>Institute Management System</h1>

    <br><br>

    <a href="{{ route('login') }}" class="btn btn-success">
        Student Portal
    </a>

    <a href="{{ route('login') }}" class="btn btn-primary">
        Teacher Portal
    </a>

    <a href="{{ route('login') }}" class="btn btn-danger">
        Admin Portal
    </a>

</div>

</body>
</html>