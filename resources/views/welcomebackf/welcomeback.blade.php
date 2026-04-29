<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <!-- fontawesome cdn -->
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" integrity="sha384-AYmEC3Yw5cVb3ZcuHtOA93w35dYTsvhLPVnYs9eStHfGJvOvKxVfELGroGkvsg+p" crossorigin="anonymous" />
    <!-- custom css -->
    <link rel="stylesheet" href="{{ asset('welcomebackcss/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('welcomebackcss/css/welback.css') }}">
    <link rel="stylesheet" href="{{ asset('welcomebackcss/css/mediaquery.css') }}">

    <title>Welcome Back - One Care</title>
</head>

<body style="background-color: #fff;">

    <!-- navbar starts -->
    <x-navbar/>

    <!-- navbar ends  -->


    <div class="container" style="margin-top: 90px; margin-bottom:100px">
        <div class="row">
            <div class="col-md-6 back-img">

                <h1>WELCOME</h1>


                <p>We’re happy to see you! <span style="color: #FFC850;">ONECARES</span> works with highly<br> qualified trainers to ensure the best quality, safety, and security <br> on your fitness journey. We provide them with the latest <br> information
                    to maximize your workouts and get you feeling<br> great,all at the best value! Login and see<br> what’s new!</p>
            </div>
            <div class="col-md-6">
                <form action="/login" method="POST">
                @csrf
                <h5 class="form-heading">Login to One Cares</h5>
                <div class="row">
                    <div class="col-md-12">
                        <input name="email" class="form-control form" type="email" placeholder="Email" style="font-size: 16px;color: rgba(0, 0, 0, 0.7);padding-left: 25px;">
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-md-12">
                        <input name="pass" class="form-control form" type="password" placeholder="Password" style="font-size: 16px;color: rgba(0, 0, 0, 0.7);padding-left: 25px;">
                    </div>
                </div>
                <div class="forget">
                    <span class="forget-text">Forget Password?</span>
                </div>
                <br>
                <button type="submit" class="btn  btn-lg login-btn" role="button" aria-disabled="true" style="border: none;">Login</button>
            <a style="float: right!important; color: #FAA45E;"  href="/clientregister" class="mt-5">Don't have an account?</a>
                </form>

            </div>
        </div>
    </div>


    <!-- footer starts -->
    <x-footer/>
    <!-- footer ends -->
    <!-- footer ends -->







    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
</body>

</html>