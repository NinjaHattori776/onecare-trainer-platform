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
    <link rel="stylesheet" href="{{ asset('sajjalcss/css/style.css')}}">
    <!-- media query -->
    <link rel="stylesheet" href="{{ asset('sajjalcss/css/mediaquery.css')}}">
    <title>Blog - One Care </title>
</head>

<body >

      <!-- navbar starts -->
      <x-navbar/>
    <!-- navbar ends  -->

    <!-- Blog Section Start  -->
    <div class="container-fluid blog" style="margin-top:150px; margin-bottom:100px">
        <div class="container">
            <div class="row">
                <div class="col-md-7 blogdetail ">
                    <h1>Our mission is to help older adults improve the quality of their life.</h1>
                    <p style="color: rgba(0, 0, 0, 0.4)" class="startp">We have built the <span style="color: #FFC850;"> ONECARES</span> platform to bring qualified trainers closer to <br class="break"> the people who need it the most. Through providing resources about health,<br class="break">fitness,
                        and motivation, we aim to help the older community learn about the <br class="break"> benefits of active aging. In doing so, we hope to help end the tabus <br class="break"> surrounding the elderly and the stigmas of ageism. We
                        believe that anyone at <br class="break"> any age is deserving of a full, healthy, and active life.
                    </p>
                    <br>
                    <h6 style="color: rgba(0, 0, 0, 0.4)">We are advocating for …</h6>
                    <div class="row listicon">
                        <div class="col-md-1">
                            <span class="circle">&#8413;</span>
                        </div>
                        <div class="col-md-11">
                            <p class=detail> A change in attitudes towards aging and the elderly. <br> This includes fostering an age-friendly society that <br> rejects ageism and hurtful stereotypes.</p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-1">
                            <span class="circle">&#8413;</span>
                        </div>
                        <div class="col-md-11">
                            <p class=detail> Raising awareness about the benefits of Active Aging .</p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-1">
                            <span class="circle">&#8413;</span>
                        </div>
                        <div class="col-md-11">
                            <p class=detail> Providing age-friendly tools and environments that address the many needs of this demographic..</p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-1">
                            <span class="circle">&#8413;</span>
                        </div>
                        <div class="col-md-11">
                            <p class=detail> Building a healthy community that cares for the elderly and those of any age.</p>
                        </div>
                    </div>

                    <br>
                    <h6><span style="color: #FFC850;"> We value quality, trust, and consistency</span></h6>
                </div>
                <div class="col-md-5 imagepic">
                    <img src="{{ asset('sajjalcss/img/Illusteration.png')}}" alt="" class="img-fluid">
                </div>
            </div>

        </div>
    </div>

    <!-- Blog Section Ends -->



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