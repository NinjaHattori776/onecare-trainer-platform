<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
 

    
    
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    <script src="https://kit.fontawesome.com/cc6546e3f4.js" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="{{ asset('bookingpanelcss/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('bookingpanelcss/css/booking-panel.css') }}">
    <!-- <link href="http://code.jquery.com/ui/1.10.3/themes/smoothness/jquery-ui.css" rel="stylesheet"/> -->

    <link rel="stylesheet" href="{{ asset('bookingpanelcss/css/calendar.css') }}" media="screen">

    <title>Booking Panel</title>
  </head>
  <body>
<!-- Pre  loader Start -->
<div id="preloader">
  <div id="status">&nbsp;</div>
</div>
<!-- Pre loader End -->
    <!-- navbar starts -->
    <x-navbar/>

    <!-- navbar ends  -->
    <!-- More Active Start -->
<div class="container more-active">
    <div class="row">
        <div class="col-md-3"></div>
        <div class="col-md-6">
            <h2 class="more-heading">
                WHY DO YOU WANT TO BECOME MORE ACTIVE?
            </h2>
        </div>
        <div class="col-md-3"></div>
    </div>
</div>
    <!-- More Active End -->
<!-- Radio button start -->
<div class="container radio-toolbar">
    <div class="row">
        <div class="col-md-1"></div>
        <div class="col-md-10">
            <center>
            <div class="row">
            <div class="col-md-4">
        <input class="radiobtn" type="radio" id="radioApple" name="moreactive" value="Prevent Health issues" checked>
    <label for="radioApple">Prevent Health issues</label>
        </div>
        <div class="col-md-4">
        <input class="radiobtn" type="radio" id="radioBanana" name="moreactive" value="Improve balance">
    <label for="radioBanana">Improve balance</label>
        </div>
        <div class="col-md-4">
        <input class="radiobtn" type="radio" id="radioOrange" name="moreactive" value="Increase strenght">
    <label for="radioOrange">Increase strenght</label>
        </div>
            </div>
            </center>
        </div>
        <div class="col-md-1"></div>
    </div>
</div>
<!-- Radio button End -->
<!-- Radio button start -->
<div class="container radio-toolbar" style="margin-top: 30px; margin-bottom: 30px">
    <div class="row">
        <div class="col-md-1"></div>
        <div class="col-md-10">
            <center>
            <div class="row">
            <div class="col-md-4">
        <input class="radiobtn" type="radio" id="radioApple1" name="moreactive" value="Loose weight">
    <label for="radioApple1">Loose weight</label>
        </div>
        <div class="col-md-4">
        <input class="radiobtn" type="radio" id="radioBanana1" name="moreactive" value="Become independent">
    <label for="radioBanana1">Become independent</label>
        </div>
        <div class="col-md-4">
        <input class="radiobtn" type="radio" id="radioOrange1" name="moreactive" value="Prevent injuries">
    <label for="radioOrange1">Prevent injuries</label>
        </div>
            </div>
            </center>
        </div>
        <div class="col-md-1"></div>
    </div>
</div>
<!-- Radio button End -->
<!-- Excersise Section Start -->
<div class="container more-active" style="margin-top: 100px;">
    <div class="row">
        <div class="col-md-2"></div>
        <div class="col-md-8">
            <h2 class="more-heading">
            WHERE WOULD YOU LIKE TO EXERCISE?
            <p class="location"><i class="fas fa-map-marker-alt"></i> #17 house Holland</p>
            </h2>
            
        </div>
        <div class="col-md-2"></div>
    </div>
</div>
<!-- Excersise Section End -->
<!-- Radio button start -->
<div class="container radio-toolbar">
    <div class="row">
        <div class="col-md-1"></div>
        <div class="col-md-10">
            <center>
            <div class="row">
            <div class="col-md-4">
        <input class="radiobtn" type="radio" id="radioApple2" name="excersice" value="At home">
    <label for="radioApple2">At home</label>
        </div>
        <div class="col-md-4">
        <input class="radiobtn" type="radio" id="radioBanana2" name="excersice" value="Outside">
    <label for="radioBanana2">Outside</label>
        </div>
        <div class="col-md-4">
        <input class="radiobtn" type="radio" id="radioOrange2" name="excersice" value="In a Gym" checked>
    <label for="radioOrange2">In a Gym</label>
        </div>
        <div class="col-md-4" style="margin-top: 30px;">
        <input class="radiobtn" type="radio" id="radioOrange3" name="excersice" value="Elsewhere">
    <label for="radioOrange3">Elsewhere</label>
        </div>
            </div>
            </center>
        </div>
        <div class="col-md-1"></div>
    </div>
</div>
<!-- Radio button End -->
<!-- Calender Area Start -->
<div class="container more-active" style="margin-top: 100px;">
    <div class="row">
        <div class="col-md-2"></div>
        <div class="col-md-8">
            <h2 class="more-heading">
            WHEN WOULD YOU LIKE TO HAVE YOUR FIRST TRAINING WITH YOUR TRAINER?
            </h2>
        </div>
        <div class="col-md-2"></div>
    </div>
</div>
<!-- Calender Code Start -->
<div class="container" style="margin-bottom: 80px;">
    <div class="row">
        <div class="col-md-2"></div>
        <div class="col-md-8">
        <div class="cal-card" style="box-shadow: 0 10px 50px rgba(0, 0, 0, 0.1); border-radius: 20px;">
        <div class="row" style="width: 100%; margin-left: 0px; ">
            <div class="col-md-12" style="background-color: white;
    border: none!important; padding:26px;border-top-left-radius: 20px;border-top-right-radius: 20px;padding-bottom: 0px!important;">
   
                <h1 style="color: #808080; font-size: 28px; font-weight: 700;">Calendar <button id="btncolor" style="float: right; border: none; width: 140px; height: 40px; border-radius: 10px; margin-bottom: 10px;font-weight: 500;background-color: lightgray; " class="btn btn-info btncolor">I'm Flexible</button></h1>
                <p></p>
                <hr>
                
            </div>
        </div>
        <center>
        <!-- <input id="datePick" type="text" /> -->
        <div id="datepicker"></div>
        <!-- <div id="calendar"></div> -->
        

<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js"></script>
<script src="{{ asset('bookingpanelcss/js/jquery-ui-datepicker.min.js') }}"></script>
<script src="https://cdn.rawgit.com/dubrox/Multiple-Dates-Picker-for-jQuery-UI/master/jquery-ui.multidatespicker.js"></script>


<script>
	// $('#calendar').datepicker({
    //     mutiselection: true,  
	// 	inline: true,
	// 	firstDay: 1,
	// 	showOtherMonths: true,
	// 	dayNamesMin: ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat']
	// });

    (function() {
  var just_stop;

  $('#datepicker').datepicker();

  window.clone_out = function(subject) {
    var $subject;
    $subject = $(subject);
    $($subject.html()).appendTo('body');
    $subject.remove();
    return $('.ui-datepicker-calendar > tbody > tr > td a.ui-state-default').click(stop_it);
  };

  window.stop_it = function(e) {
    console.log('hey', this);
    $(this).toggleClass('ui-state-active');
    e.preventDefault()
    e.stopPropagation();
    return false;
  };

  just_stop = function(e) {

    e.stopPropagation();
    return false;
  };

  $('body').on('click', '.ui-datepicker-calendar > tbody > tr > td a.ui-state-default', stop_it);

  $('.ui-datepicker-calendar > tbody > tr > td a.ui-state-default').click(stop_it);

}).call(this);

//# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJmaWxlIjoiIiwic291cmNlUm9vdCI6IiIsInNvdXJjZXMiOlsiPGFub255bW91cz4iXSwibmFtZXMiOltdLCJtYXBwaW5ncyI6IkFBQ0E7QUFBQSxNQUFBOztFQUFBLENBQUEsQ0FBRSxhQUFGLENBQWdCLENBQUMsVUFBakIsQ0FBQTs7RUFFQSxNQUFNLENBQUMsU0FBUCxHQUFtQixRQUFBLENBQUMsT0FBRCxDQUFBO0FBQ25CLFFBQUE7SUFBRSxRQUFBLEdBQVcsQ0FBQSxDQUFFLE9BQUY7SUFDWCxDQUFBLENBQUUsUUFBUSxDQUFDLElBQVQsQ0FBQSxDQUFGLENBQWtCLENBQUMsUUFBbkIsQ0FBNEIsTUFBNUI7SUFDQSxRQUFRLENBQUMsTUFBVCxDQUFBO1dBQ0EsQ0FBQSxDQUFFLDhEQUFGLENBQWlFLENBQUMsS0FBbEUsQ0FBd0UsT0FBeEU7RUFKaUI7O0VBTW5CLE1BQU0sQ0FBQyxPQUFQLEdBQWlCLFFBQUEsQ0FBQyxDQUFELENBQUE7SUFDZixPQUFPLENBQUMsR0FBUixDQUFZLEtBQVosRUFBbUIsSUFBbkI7SUFDQSxDQUFBLENBQUUsSUFBRixDQUFJLENBQUMsV0FBTCxDQUFpQixpQkFBakIsRUFERjs7SUFHRSxDQUFDLENBQUMsZUFBRixDQUFBO1dBQ0E7RUFMZTs7RUFPakIsU0FBQSxHQUFZLFFBQUEsQ0FBQyxDQUFELENBQUE7SUFDVixDQUFDLENBQUMsZUFBRixDQUFBO1dBQ0E7RUFGVTs7RUFJWixDQUFBLENBQUUsTUFBRixDQUFTLENBQUMsRUFBVixDQUFhLE9BQWIsRUFBc0IsOERBQXRCLEVBQXNGLE9BQXRGOztFQUVBLENBQUEsQ0FBRSw4REFBRixDQUFpRSxDQUFDLEtBQWxFLENBQXdFLE9BQXhFO0FBckJBIiwic291cmNlc0NvbnRlbnQiOlsiXG4kKCcjZGF0ZXBpY2tlcicpLmRhdGVwaWNrZXIoKVxuXG53aW5kb3cuY2xvbmVfb3V0ID0gKHN1YmplY3QpIC0+XG4gICRzdWJqZWN0ID0gJChzdWJqZWN0KVxuICAkKCRzdWJqZWN0Lmh0bWwoKSkuYXBwZW5kVG8oJ2JvZHknKVxuICAkc3ViamVjdC5yZW1vdmUoKVxuICAkKCcudWktZGF0ZXBpY2tlci1jYWxlbmRhciA+IHRib2R5ID4gdHIgPiB0ZCBhLnVpLXN0YXRlLWRlZmF1bHQnKS5jbGljayhzdG9wX2l0KVxuXG53aW5kb3cuc3RvcF9pdCA9IChlKSAtPlxuICBjb25zb2xlLmxvZygnaGV5JywgQClcbiAgJChAKS50b2dnbGVDbGFzcygndWktc3RhdGUtYWN0aXZlJylcbiAgI2UucHJldmVudERlZmF1bHQoKVxuICBlLnN0b3BQcm9wYWdhdGlvbigpXG4gIGZhbHNlXG5cbmp1c3Rfc3RvcCA9IChlKSAtPlxuICBlLnN0b3BQcm9wYWdhdGlvbigpXG4gIGZhbHNlXG5cbiQoJ2JvZHknKS5vbignY2xpY2snLCAnLnVpLWRhdGVwaWNrZXItY2FsZW5kYXIgPiB0Ym9keSA+IHRyID4gdGQgYS51aS1zdGF0ZS1kZWZhdWx0Jywgc3RvcF9pdClcblxuJCgnLnVpLWRhdGVwaWNrZXItY2FsZW5kYXIgPiB0Ym9keSA+IHRyID4gdGQgYS51aS1zdGF0ZS1kZWZhdWx0JykuY2xpY2soc3RvcF9pdClcbiJdfQ==
//# sourceURL=coffeescript
   
// $(document).ready(function() {
//   $('#datePick').multiDatesPicker({
//     numberOfMonths: 2,
//     minDate: new Date(2018, 9, 1),
//     maxDate: new Date()
//   });
// });

</script>

        </center>
        </div>
        </div>
        <div class="col-md-2"></div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <center>
                <button onclick="location.href='/choose'" class="btn btn-info search">Next</button>
            </center>
        </div>
    </div>
</div>
<!-- Calender Code End -->


<!-- Calender Area End -->
<!-- footer starts -->
<x-footer/>
    <!-- footer ends -->







    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    
    
  </body>
</html>
<!-- Pre Loader -->
<script>
 $(window).on('load', function() { // makes sure the whole site is loaded 
  $('#status').fadeOut(); // will first fade out the loading animation 
  $('#preloader').delay(350).fadeOut('slow'); // will fade out the white DIV that covers the website. 
  $('body').delay(350).css({'overflow':'visible'});
});
</script>
<script>
  $('#btncolor').click(function() {
  $(this).css('outline', 'none!important');

  $(this).css('background-color', '#FFD64E');
});
</script>
<!-- button color change -->

