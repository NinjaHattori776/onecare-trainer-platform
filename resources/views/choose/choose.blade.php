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
    <link rel="stylesheet" href="choosecss/css/style.css">
    <link rel="stylesheet" href="choosecss/css/chosetrainer.css">
    <!-- media query -->
    <link rel="stylesheet" href="choosecss/css/mediaquery.css">
    <title>Workout website</title>
</head>

<body style="background-color: #fff;">

    <!-- navbar starts -->
    <x-navbar/>
    <!-- navbar ends  -->

    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="row">
                    <div class="col-md-12">
                        <label class="sr-only" for="inlineFormInputGroup">Username</label>
                        <form action="/searchs" method="POST">
                        @csrf
                        <div class="input-group mb-2">
                            <input type="text" name="searchbar" class="form-control  lform" id="inlineFormInputGroup" placeholder="Search" style="font-size: 16px;color: rgba(0, 0, 0, 0.7);padding-left: 25px;">
                            <div class="input-group-prepend">
                                <div class="input-group-text lform" style="border-top-right-radius: 10px;border-bottom-right-radius: 10px;">
                                    <button style="border: none; cursor: pointer;" type="submit"><img src="choosecss/img/Vector.png"></button>
                                </div>
                            </div>
                        </div>
                        </form>
                    </div>
                </div>

            </div>
            <div class="col-md-3 top-sort">
                <label class="sr-only" for="inlineFormInputGroup">Filter & Sort</label>
                <div class="input-group mb-2">
                    <input type="text" class="form-control  lform" id="inlineFormInputGroup" placeholder="Filter & Sort" style="font-size: 16px;color: rgba(0, 0, 0, 0.7);padding-left: 25px; background-color: #EFEFEF;" disabled>
                    <div class="input-group-prepend">
                        <div class="input-group-text lform" style="border-top-right-radius: 10px;border-bottom-right-radius: 10px;">
                            <!-- Sort Dropdown -->
                            <button id="toggle" style="border: none!important; cursor: pointer;"><img src="choosecss/img/Group.png" alt=""></button>



                        </div>

                    </div>
                    <div class="open" id="open">
                       <form action="/sort" method="POST">
                       @csrf
                       <p style="color: #FFC850; font-weight: 600;">Sort By</p>
                        <p class="drop-para">Lowest Price <input class="drop-radio" type="radio" name="sort" value="lowprize"></p>
                        <p class="drop-para">Highest Price <input class="drop-radio" type="radio" name="sort" value="highprize"></p>
                        <p class="drop-para">Recommended <input class="drop-radio" type="radio" name="sort" value="recomended">
                        </p>
                        <p class="drop-para">Discount <input class="drop-radio" type="radio" name="sort" value="discount">
                        </p>
                        <p class="drop-para">Duration <input class="drop-radio" type="radio" name="sort" value="duration">
                        </p>
                        <p class="drop-para">Type <input class="drop-radio" type="radio" name="sort" value="type"></p>
                        <p style="color: #FFC850; font-weight: 600;">Prize <span style="float: right;">$</span><span id="demo" style="float: right;"></span></p>
                        <input type="text" id="input" value="" hidden name="prize">
                        <p></p>
                        <div class="slidecontainer">
                            <input type="range" min="1" max="100" value="50" class="slider" id="myRange" name="prize">
                        </div>
                        <p style="color: #FFC850; font-weight: 600; margin-top: 10px;">Miles <span style="float: right;">m</span><span id="demo1" style="float: right;"></span></p>
                        <input type="text" id="input1" value="" hidden name="mile">
                        <div class="slidecontainer">
                            <input type="range" min="1" max="100" value="50" class="slider1" id="myRange1" name="mile">
                        </div>

                        <center>
                            <button type="submit" id="button1" class="btn btn-info mt-5" style="width: 150px; height: 50px;background: linear-gradient(96.34deg, #FFD64E 0%, #F78867 100%);
                                        border-radius: 10px; border: none; box-shadow: 0px 4px 40px rgba(0, 0, 0, 0.15);">Search</button>
                        </center>
                       </form>
                    </div>



                </div>
            </div>
            <div class="col-md-2"></div>
        </div>

        <div class="row">
            <div class="col-md-3"></div>
            <div class="col-md-6 trainer-like">
                <h3>CHOOSE THE TRAINER YOU LIKE</h3>
            </div>
            <div class="col-md-3"></div>
        </div>

        <div class="row">
            <div class="col-md-6" style="margin-top: 66px;">
                <!-- first card -->
                <div tabindex="1" class="card" style="background-color: white;height: auto;width: 100%">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-2">
                                <img src="choosecss/img/Ellipse 10.png">
                            </div>
                            <div class="col-md-8 mt-2">
                                <p class="bella-text mb-1">Bella</p>
                                <p class="bella-img"> <img src="choosecss/img/Star.png"> 5.0</p>
                            </div>
                            <div class="col-md-2">
                                <div class="corner" style="background-color: #F78867;
                                box-shadow: 0px 4px 40px rgba(0, 0, 0, 0.1);
                                width: 70px;
                                height: 70px;
                                position: absolute;
                                top: -41px;
                                right: -27px;
                                border-top-right-radius: 20px;">
                                    <i class="fas fa-heart" style="font-size: 30px; position: absolute; top: 30%; left: 31%; color: 
                                        white;"></i>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-1"></div>
                            <div class="col-md-11">
                                <p class="card-text">10 years of experience personal training with<br> focus on building strength, flexibility, balance<br> Lorem Ipsum is simply dummy text of the<br> printing and typesetting industry.</p>
                                <span class="bella-price">Price $20 per hour</span>
                                <a href="/trainerservices" class="btn btn-primary" style="background: linear-gradient(96.34deg, #F78867 0%, #FFD64E 100%);
                                border: none; box-shadow: 0px 4px 40px rgba(41, 22, 22, 0.1);width: 25%;
                                margin-left: 15px; position: relative; top: 20px;">View</a>
                            </div>
                        </div>

                    </div>
                </div>
                <!-- Second -->
                <div tabindex="1" class="card" style="background-color: white;height: auto;width: 100%">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-2">
                                <img src="choosecss/img/Ellipse 10.png">
                            </div>
                            <div class="col-md-8 mt-2">
                                <p class="bella-text mb-1">Bella</p>
                                <p class="bella-img"> <img src="choosecss/img/Star.png"> 5.0</p>
                            </div>
                            <div class="col-md-2">
                                <div class="corner" style="background-color: #F78867;
                                box-shadow: 0px 4px 40px rgba(0, 0, 0, 0.1);
                                width: 70px;
                                height: 70px;
                                position: absolute;
                                top: -41px;
                                right: -27px;
                                border-top-right-radius: 20px;">
                                    <i class="fas fa-heart" style="font-size: 30px; position: absolute; top: 30%; left: 31%; color: 
                                        white;"></i>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-1"></div>
                            <div class="col-md-11">
                                <p class="card-text">10 years of experience personal training with<br> focus on building strength, flexibility, balance<br> Lorem Ipsum is simply dummy text of the<br> printing and typesetting industry.</p>
                                <span class="bella-price">Price $20 per hour</span>
                                <a href="/trainerservices" class="btn btn-primary" style="background: linear-gradient(96.34deg, #F78867 0%, #FFD64E 100%);
                                border: none; box-shadow: 0px 4px 40px rgba(41, 22, 22, 0.1);width: 25%;
                                margin-left: 15px; position: relative; top: 20px;">View</a>
                            </div>
                        </div>

                    </div>
                </div>
                <!-- Third Card -->
                <div tabindex="1" class="card" style="background-color: white;height: auto;width: 100%">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-2">
                                <img src="choosecss/img/Ellipse 10.png">
                            </div>
                            <div class="col-md-8 mt-2">
                                <p class="bella-text mb-1">Bella</p>
                                <p class="bella-img"> <img src="choosecss/img/Star.png"> 5.0</p>
                            </div>
                            <div class="col-md-2">
                                <div class="corner" style="background-color: #F78867;
                                box-shadow: 0px 4px 40px rgba(0, 0, 0, 0.1);
                                width: 70px;
                                height: 70px;
                                position: absolute;
                                top: -41px;
                                right: -27px;
                                border-top-right-radius: 20px;">
                                    <i class="fas fa-heart" style="font-size: 30px; position: absolute; top: 30%; left: 31%; color: 
                                        white;"></i>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-1"></div>
                            <div class="col-md-11">
                                <p class="card-text">10 years of experience personal training with<br> focus on building strength, flexibility, balance<br> Lorem Ipsum is simply dummy text of the<br> printing and typesetting industry.</p>
                                <span class="bella-price">Price $20 per hour</span>
                                <a href="/trainerservices" class="btn btn-primary" style="background: linear-gradient(96.34deg, #F78867 0%, #FFD64E 100%);
                                border: none; box-shadow: 0px 4px 40px rgba(41, 22, 22, 0.1);width: 25%;
                                margin-left: 15px; position: relative; top: 20px;">View</a>
                            </div>
                        </div>

                    </div>
                </div>
                <!-- Fourth Card -->
                <div tabindex="1" class="card" style="background-color: white;height: auto;width: 100%">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-2">
                                <img src="choosecss/img/Ellipse 10.png">
                            </div>
                            <div class="col-md-8 mt-2">
                                <p class="bella-text mb-1">Bella</p>
                                <p class="bella-img"> <img src="choosecss/img/Star.png"> 5.0</p>
                            </div>
                            <div class="col-md-2">
                                <div class="corner" style="background-color: #F78867;
                                box-shadow: 0px 4px 40px rgba(0, 0, 0, 0.1);
                                width: 70px;
                                height: 70px;
                                position: absolute;
                                top: -41px;
                                right: -27px;
                                border-top-right-radius: 20px;">
                                    <i class="fas fa-heart" style="font-size: 30px; position: absolute; top: 30%; left: 31%; color: 
                                        white;"></i>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-1"></div>
                            <div class="col-md-11">
                                <p class="card-text">10 years of experience personal training with<br> focus on building strength, flexibility, balance<br> Lorem Ipsum is simply dummy text of the<br> printing and typesetting industry.</p>
                                <span class="bella-price">Price $20 per hour</span>
                                <a href="/trainerservices" class="btn btn-primary" style="background: linear-gradient(96.34deg, #F78867 0%, #FFD64E 100%);
                                border: none; box-shadow: 0px 4px 40px rgba(41, 22, 22, 0.1);width: 25%;
                                margin-left: 15px; position: relative; top: 20px;">View</a>
                            </div>
                        </div>

                    </div>
                </div>




                <center>
                    <button class="btn btn-info mt-5 mb-5" style="width: 150px; height: 50px;background: linear-gradient(96.34deg, #F78867 0%, #FFD64E 100%);
                    border-radius: 10px; border: none; box-shadow: 0px 4px 40px rgba(0, 0, 0, 0.15);">See More</button>
                </center>

            </div>
            <div class="col-md-6" style="margin-top: 66px;">
                <div class="map" style="position: sticky; top: 100px;">
                    <div class="mapouter">
                        <div class="gmap_canvas"><iframe style="border-radius: 10px; box-shadow: 0px 4px 40px rgba(0, 0, 0, 0.15);" width="441" height="441" id="gmap_canvas" src="https://maps.google.com/maps?q=C-308%20New%20Delhi&t=&z=11&ie=UTF8&iwloc=&output=embed" frameborder="0"
                                scrolling="no" marginheight="0" marginwidth="0"></iframe><br>
                            <style>
                                .mapouter {
                                    position: relative;
                                    text-align: right;
                                    height: 500px;
                                    width: 100%;
                                }
                            </style>
                            <style>
                                .gmap_canvas {
                                    overflow: hidden;
                                    background: none !important;
                                    height: 500px;
                                    width: 100%;
                                }
                            </style>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>



    <!-- footer starts -->
    <x-footer/>
    <!-- footer ends -->







    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
    <!-- Range Slider -->
    <script>
        var slider = document.getElementById("myRange");
        var output = document.getElementById("demo");
        output.innerHTML = slider.value; // Display the default slider value

        // Update the current slider value (each time you drag the slider handle)
        slider.oninput = function() {
            output.innerHTML = this.value;
        }
    </script>
    <!-- Second Slider -->
    <script>
        var slider = document.getElementById("myRange1");
        var output1 = document.getElementById("demo1");
        output1.innerHTML = slider.value; // Display the default slider value

        // Update the current slider value (each time you drag the slider handle)
        slider.oninput = function() {
            output1.innerHTML = this.value;
        }
    </script>
    <!-- Toggle dropdown -->
    <script>
        const targetDiv = document.getElementById("open");
        const btn = document.getElementById("toggle");
        btn.onclick = function() {
            if (targetDiv.style.display !== "block") {
                targetDiv.style.display = "block";
            } else {
                targetDiv.style.display = "none";
            }
        };
    </script>
    <!-- getting the values of rangesliders -->
    <script>
        $(document).ready(function() {
   $("#button1").click(function() {
         var res = $('#demo').text();
         $('#input').val(res);
     var res1 = $('#demo1').text();
     $('#input1').val(res1);


   });
});

    </script>
</body>

</html>