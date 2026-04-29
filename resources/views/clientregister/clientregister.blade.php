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
    <link rel="stylesheet" href="{{ asset('clientregistercss/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('clientregistercss/css/cregister.css') }}">
    <link rel="stylesheet" href="{{ asset('clientregistercss/css/mediaquery.css') }}">

    <!-- media query -->
    <title>Client Register - One Care</title>
</head>

<body style="background-color: #fff;">

    <!-- navbar starts -->
   <x-navbar/>

    <!-- navbar ends  -->

    <!-- client start -->
    <div class="container" style="margin-bottom:100px">
        <div class="row">
            <div class="col-md-6">
                <!-- welcome portion -->
                <div class="wel">
                    <h1>WELCOME!</h1>
                    <p> We are happy to have you here and are excited about journey!<br> Here are some of the exclusive benefits we offer:</p>
                    <div class="points">
                        <p class="point">
                            <span>o</span>&nbsp;&nbsp;&nbsp; Access to trustworthy and qualified trainers </p>

                        <p class="point"><span>o</span>&nbsp;&nbsp;&nbsp; Support from a whole community of like-minded people.</p>

                        <p class="point"><span>o</span>&nbsp;&nbsp;&nbsp; User-friendly Exercise scheduling tool- to making working<br> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;out easier than ever.</p>

                        <p class="point"><span>o</span>&nbsp;&nbsp;&nbsp; Top-rated customer service and support</p>

                        <p class="point"><span>o</span>&nbsp;&nbsp;&nbsp; The most up-to-date information about exercise, <br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;health, and wellness.</p>

                        <p class="point"><span>o</span>&nbsp;&nbsp;&nbsp; News about In-person activities and clubs in your area.</p>
                    </div>
                    <div class="drop">
                        Still not sure? Drop us a <span>message</span> , and we can help guide you!
                    </div>
                </div>
            </div>
            <div class="col-md-6 form">
            <form action="/register_client" method="POST">
               @csrf
               <div class="row">
                    <div class="col-md-6">
                        <div class="form-group sform" style="width: 100%;">
                            <label for="inputPassword2" class="sr-only">Name</label>
                            <input type="text" name="name" class="form-control sform" id="inputPassword2" placeholder="Name" style="font-size: 16px;color: rgba(0, 0, 0, 0.7);padding-left: 25px;" required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group sform">
                            <label for="inputPassword2" class="sr-only">Last Name</label>
                            <input type="text" name="last_name" class="form-control sform" id="inputPassword2" placeholder="Last Name" style="font-size: 16px;color: rgba(0, 0, 0, 0.7);padding-left: 25px;" required>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12 mt-2">
                        <input class="form-control lform" type="email" name="email" placeholder="Email" style="font-size: 16px;color: rgba(0, 0, 0, 0.7);padding-left: 25px;" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 mt-4">
                        <input class="form-control lform" type="password" name="password" placeholder="Password" style="font-size: 16px;color: rgba(0, 0, 0, 0.7);padding-left: 25px;" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mt-3">
                        <div class="form-group sform mt-2">
                            <label for="inputPassword2" class="sr-only">City</label>
                            <input type="text" name="city" class="form-control sform" id="inputPassword2" placeholder="City" style="font-size: 16px;color: rgba(0, 0, 0, 0.7);padding-left: 25px;" required>
                        </div>
                    </div>

                    <div class="col-md-6 mt-4">
                        <div class="form-group sform ">
                            <label for="inputPassword2" class="sr-only" style="font-size: 16px;color: rgba(0, 0, 0, 0.7);padding-left: 25px;">Country </label>
                            <input type="text" name="country" class="form-control sform country-form" id="inputPassword2" placeholder=" Country" required>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 mt-2">
                        <input class="form-control lform" type="date" name="birthday" placeholder="Birthday" style="font-size: 16px;color: rgba(0, 0, 0, 0.7);padding-left: 25px;" required>
                    </div>
                </div>

                <div class="gender">
                    <h6>GENDER</h6>

                    <div class="gform">
                        <div class="row">
                            <div class="radio-toolbar">
                                <input type="radio" id="radioApple" name="gender" value="Male" checked required>
                                <label for="radioApple">Male</label>

                                <input type="radio" id="radioBanana" name="gender" value="Female" required>
                                <label for="radioBanana">Female</label>

                                <input type="radio" id="radioOrange" name="gender" value="Others" required>
                                <label for="radioOrange">Others</label>
                            </div>
                            <p>&nbsp;</p>

                        </div>
                        <p style="color: black;">By clicking register, you agree to our 
                        <!-- <span style="color:#FFC850 ;">Terms & Policy</span><br> and <span style="color:#FFC850 ;">Cookie Policy.</span> -->
                        <!-- Button trigger modal -->
<button type="button" style="border: none; background-color: white; color:#FFC850; cursor: pointer;" data-toggle="modal" data-target="#exampleModal">
  Terms & Policy
</button>

<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel" style="color: #FFC850;">Terms & Policy</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
       <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged</p>
      </div>
      <!-- <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary">Save changes</button>
      </div> -->
    </div>
  </div>
</div>
<!-- cockies modale -->
<button type="button" style="border: none; background-color: white; color:#FFC850; cursor: pointer; position: relative; top: -10px" data-toggle="modal" data-target="#exampleModal1">
  Cookie Policy
</button>

<!-- Modal -->
<div class="modal fade" id="exampleModal1" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel" style="color: #FFC850;">Cookie Policy</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
       <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged</p>
      </div>
      <!-- <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary">Save changes</button>
      </div> -->
    </div>
  </div>
</div>
                    </p>

                        <button type="submit" class="btn  btn-lg regbtn" role="button" aria-disabled="true" style="border: none;">Register</button>

                        <p style="color:#B2B2B2;margin-top: 45px;margin-bottom: 40px;">*When you register, it will take us few days to<br> unlock your booking tool. It allows us to review <br> your information and organize onboarding to<br> ensure we provide the best value to you and<br> our elderly customers!</p>
                    </div>
                </div>
               </form>
            </div>
        </div>
    </div>
    <!-- client End -->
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