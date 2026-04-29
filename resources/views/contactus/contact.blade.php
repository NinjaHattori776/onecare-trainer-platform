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
    <link rel="stylesheet" href="{{ asset('contactcss/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('contactcss/css/contact.css') }}">
    <link rel="stylesheet" href="{{ asset('contactcss/css/mediaquery.css') }}">

    <!-- media query -->
    <title>Contact - One Care</title>
</head>

<body style="background-color: #fff;">

    <!-- navbar starts -->
    <x-navbar/>

    <!-- navbar ends  -->

    <div class="container" style="margin-top: 150px; margin-bottom: 100px">
        <div class="row">
            <div class="col-md-6 contact-img">
                <h1 style="margin-bottom: 30px">CONTACT US</h1>

                <div class="row">
                    <div class="col-md-12">
                        <input class="form-control form" type="text" placeholder="Name" style="font-size: 16px;color: rgba(0, 0, 0, 0.7);padding-left: 25px;">
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-md-12">
                        <input class="form-control form" type="text" placeholder="Email" style="font-size: 16px;color: rgba(0, 0, 0, 0.7);padding-left: 25px;">
                    </div>
                </div>

                <div class="form-group mt-4">
                    <textarea class="form-control" id="exampleFormControlTextarea1" rows="3" placeholder="Type something here.." style="height: 180px;resize: none;"></textarea>
                </div>

                <a href="#" class="btn  btn-lg send-btn" role="button" aria-disabled="true" style="margin-bottom: 10px;border: none;">Send</a>
            </div>
            <div class="col-md-6">
                <div class="row">
                    <div class="mapouter">
                        <div class="gmap_canvas"><iframe width="441" height="441" id="gmap_canvas" src="https://maps.google.com/maps?q=C-308%20New%20Delhi&t=&z=11&ie=UTF8&iwloc=&output=embed" frameborder="0" scrolling="no" marginheight="0" marginwidth="0"></iframe><br>
                            <style>
                                .mapouter {
                                    position: relative;
                                    text-align: right;
                                    height: 441px;
                                    width: 100%;
                                }
                            </style>
                            <style>
                                .gmap_canvas {
                                    overflow: hidden;
                                    background: none!important;
                                    height: 441px;
                                    width: 100%;
                                }
                            </style>
                        </div>

                    </div>

                </div>
                <div class="map-adress mb-5">
                    <p>Address : C-308 New Delhi</p>
                    <p> Phone : +91 9348394893 </p>
                    <p>Email : info@onecare.com</p>
                </div>

            </div>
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