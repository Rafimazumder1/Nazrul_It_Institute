<!DOCTYPE html>
<html>

<head>

    <title>Nazrul IT Login</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">


    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;600;800&display=swap');


        * {
            font-family: 'Hind Siliguri', sans-serif;
        }



        body {

            margin: 0;
            height: 100vh;
            overflow: hidden;

        }



        .login-container {


            height: 100vh;
            width: 100%;


            display: flex;
            justify-content: center;
            align-items: center;


            background:

                linear-gradient(135deg,
                    rgba(0, 106, 78, .90),
                    rgba(0, 0, 0, .85)),

                url('{{ asset('image/logo.png') }}');


            background-size: cover;
            background-position: center;

            position: relative;

        }





        /* watermark */

        .login-container:before {


            content: "";

            position: absolute;

            width: 500px;
            height: 500px;


            background: url('{{ asset('image/logo.png') }}') center/contain no-repeat;


            opacity: .08;


            animation: rotate 25s linear infinite;


        }




        @keyframes rotate {

            from {
                transform: rotate(0)
            }

            to {
                transform: rotate(360deg)
            }

        }







        .back-btn {


            position: absolute;

            top: 25px;
            left: 25px;

            z-index: 10;


            background: white;

            padding: 12px 28px;

            border-radius: 50px;

            text-decoration: none;

            font-weight: 800;

            color: #006A4E;


            box-shadow: 0 10px 30px #0005;

            transition: .3s;

        }



        .back-btn:hover {

            background: #DA291C;
            color: white;

            transform: translateY(-5px);

        }






        .login-card {


            width: 520px;

            padding: 50px;


            position: relative;

            z-index: 5;



            background: rgba(255, 255, 255, .15);


            backdrop-filter: blur(20px);


            border-radius: 30px;


            border: 1px solid rgba(255, 255, 255, .3);


            box-shadow:

                0 30px 80px rgba(0, 0, 0, .5);



            animation: show .8s;



        }



        @keyframes show {


            from {

                opacity: 0;
                transform: translateY(60px);

            }


            to {

                opacity: 1;
                transform: translateY(0);

            }


        }






        .logo-box {

            text-align: center;

        }



        .logo-box img {


            width: 120px;

            height: 120px;

            object-fit: contain;

            filter: drop-shadow(0 10px 20px #0005);

        }




        .logo-box h2 {


            color: white;

            font-weight: 800;

            font-size: 34px;

        }



        .logo-box span {

            color: #FFD700;

        }


        .logo-box p {

            color: #eee;

            font-size: 18px;

        }





        .form-label {

            color: white;

            font-weight: 700;

            font-size: 17px;

        }





        .input-box {

            position: relative;

        }



        .input-box i {


            position: absolute;

            left: 18px;

            top: 16px;

            color: #006A4E;

            font-size: 20px;

        }



        .form-control {


            height: 55px;

            border-radius: 15px !important;

            padding-left: 50px !important;

            border: none !important;


            font-size: 17px;


        }



        .form-control:focus {


            box-shadow:

                0 0 0 4px rgba(218, 41, 28, .25) !important;


        }






        .login-btn {


            height: 58px;


            width: 100%;


            border: none;


            border-radius: 50px;


            background:

                linear-gradient(90deg,
                    #DA291C,
                    #ff7043);



            color: white;


            font-size: 22px;

            font-weight: 800;



            transition: .3s;


        }



        .login-btn:hover {


            transform: scale(1.05);


            box-shadow:

                0 15px 40px #DA291C99;


        }






        .remember {

            color: white;

        }

        .forgot {

            color: #FFD700;

            text-decoration: none;

            font-weight: 700;

        }

        .footer {


            text-align: center;

            color: #eee;

            margin-top: 25px;


        }
    </style>


</head>


<body>




    <div class="login-container">



        <a href="{{ url('/') }}" class="back-btn">

            ← Back To Home

        </a>





        <div class="login-card">



            <div class="logo-box">


                <img src="{{ asset('image/logo.png') }}">


                <h2>

                    Nazrul IT <span>Institute</span>

                </h2>


                <p>
                    Login Portal
                </p>


            </div>
            <form method="POST" action="{{ route('login') }}">

                @csrf




                <div class="mb-4">


                    <label class="form-label">

                        Email Address

                    </label>


                    <div class="input-box">


                        <i class="bi bi-envelope"></i>


                        <input class="form-control" type="email" name="email" placeholder="Enter your email"
                            required>


                    </div>


                </div>







                <div class="mb-4">


                    <label class="form-label">

                        Password

                    </label>



                    <div class="input-box">


                        <i class="bi bi-lock"></i>


                        <input class="form-control" type="password" name="password" placeholder="Enter password"
                            required>


                    </div>


                </div>






                <div class="d-flex justify-content-between align-items-center">


                    <label class="remember">

                        <input type="checkbox" name="remember">

                        Remember me

                    </label>




                    <a href="{{ route('password.request') }}" class="forgot">

                        Forgot Password?

                    </a>


                </div>






                <button class="login-btn mt-4">

                    Login

                </button>




            </form>





            <div class="footer">

                © {{ date('Y') }} Nazrul IT Institute

            </div>



        </div>





    </div>



    <!-- bootstrap icon -->

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">


</body>

</html>
