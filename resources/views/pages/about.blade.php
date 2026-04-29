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
    <link rel="stylesheet" href="{{ asset('sajjalabout/css/style.css')}}">
    <!-- media query -->
    <link rel="stylesheet" href="{{ asset('sajjalabout/css/mediaquery.css')}}">
     <!-- media query -->
     <link rel="stylesheet" href="{{ asset('sajjalabout/css/calendar.css')}}">
    <!-- media query -->
    <script src="{{ asset('sajjalabout/js/jquery-ui-datepicker.min.js')}}"></script>
    <title>About - One Care</title>
</head>

<body>

    <!-- navbar starts -->
   <x-navbar/>
    <!-- navbar ends  -->

    <!-- About Section Start  -->
    <div class="container-fluid aboutboxes">
        <div class="container">
            <div class="row">
                <div class="col-md-7">
                    <h2> 1. Personal training (60 min) – Martin </h2>
                    <div class="row">
                        <div class="col-md-4">
                            <h5>May 21st, 15:00</h5>
                        </div>
                        <div class="col-md-3"></div>
                        <div class="col-md-5">
                            <h5 style="  color: #FFD64E;">$20 Per Class
                            </h5>
                        </div>
                    </div>
                    <p>This class will become recurrent every Friday at 15:00, you can change <br> it anytime in your calendar [the box ticked as a default]
                    </p>
                    <br>

                    <!-- Aboutdetail Start -->
                    <div class="row">
                        <div class="col-md-1">
                            <span class="circle">&#8413;</span>
                        </div>
                        <div class="col-md-11 aboutparagraph">
                            <p>
                                Day and Time in the calendar – recurrent, can be <br> changed any time.</p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-1">
                            <span class="circle">&#8413;</span>
                        </div>
                        <div class="col-md-11 aboutparagraph">
                            <p>Number of trainees [drop-down menu 1-5].
                            </p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-1">
                            <span class="circle">&#8413;</span>
                        </div>
                        <div class="col-md-11 aboutparagraph">
                            <p>Where do you prefer to exercise? [optional drop-down <br> menu, home, gym, outside]
                            </p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 abouttext">
                            <h4 style="  color: #FFD64E;"> &#43; ADD ANOTHER TRAINING
                            </h4>
                        </div>
                    </div>
                </div>
                <div class="col-md-5">
                
        <center>
        <div id="calendar"></div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js"></script>
<script src="{{ asset('sajjalcss/js/jquery-ui-datepicker.min.js')}}"></script>
<script>
	$('#calendar').datepicker({
		inline: true,
		firstDay: 1,
		showOtherMonths: true,
		dayNamesMin: ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat']
	});
</script>
        </center>

        
                </div>

            </div>
        </div>
    </div>

    <!-- About Buttton Section -->
    <div class="container-fluid aboutbutton">
        <div class="container aboutlastbtn">
            <div class="row ">
                <div class="col-md-12">
                    <a href="#">Confirm</a>
                    <p>By confirming you agree to terms and conditions <br class="confirm"> Your CC will be charged 48h before the training</p>
                </div>
            </div>
        </div>
    </div>
    <!-- About Section Ends -->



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