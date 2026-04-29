<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<!-- animate.css -->
<link
rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"
/>
    <!-- slick -->
<link rel="stylesheet" type="text/css" href="{{ asset('homepagecss/css/slick-theme.css') }}">
  <link rel="stylesheet" type="text/css" href="{{ asset('homepagecss/css/slick.css') }}">
 <!-- fontawesome cdn -->
 <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" integrity="sha384-AYmEC3Yw5cVb3ZcuHtOA93w35dYTsvhLPVnYs9eStHfGJvOvKxVfELGroGkvsg+p" crossorigin="anonymous" />
    
 
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <!--  scrol animation  -->
 <script src="https://unpkg.com/scrollreveal/dist/scrollreveal.min.js"></script>
 <script src="scrollax.min"></script>
    <!-- custom css -->
   <link rel="stylesheet" href="{{ asset('homepagecss/css/style.css') }}">
   <link rel="stylesheet" href="{{ asset('homepagecss/css/media_query.css') }}">
   
    <title>Homepage - One Care </title>
    <link rel="icon" src="{{ asset('homepagecss/img/Logo.png')}}" size="26*16">
  </head>
  <body onload="myFunction()">
    <div id="loading"></div>
    <!-- navbar starts -->
    <x-navbar/>

    <!-- navbar ends  -->












<!-- section 1  starts-->

<div class="container-fluid section1">
  <div class="row section1_p">
    <!-- left section -->
    <div class="col-sm-12 col-md-4 col-lg-4 section1_left">
      <span>Do you need help getting fit?</span>
      <h1>Be active<br /> at any age! </h1>
      <p>Regular exercise can help you reduce the risk of
        cardiovascular disease, diabetes, and household
        injury. It increases mobility, strength, and
        endurance. It even boosts immunity and increases
        energy so that you can participate in the things
        you love. 
         </p>
        <h2>Get Started</h2>
         <button onclick="location.href='/booking'" class="btn btu">FIND A TRAINER</button>

    </div>

    <!-- right section  -->
    <div class="col-sm-12 col-md-8 col-lg-8 section1_right">
      <!-- card 1 -->
     <a href=""> <div class="card1">
        <img src="{{ asset('homepagecss/img/arrow.png')}}" class="img-fluid arrow" alt="arrow">
        <img src="{{ asset('homepagecss/img/Avatar.png')}}" class="img-fluid avatar" alt="avatar">
        <h2>Chat with your trainer!</h2>
        <span>100k Followrs</span>
      </div></a>
      <!-- card2 -->
      <a href="">
      <div class="shadow-sm rounded card2 ">
        <img src="{{ asset('homepagecss/img/arrow1.png')}}" href="#"  class="img-fluid arrow" alt="arrow">
        <img src="{{ asset('homepagecss/img/Avatar1.png')}}" class="img-fluid avatar" alt="avatar">
        <h2>Special
          diet program</h2>
        <span>100k Followrs</span>
      </div>
      </a>
      <!-- image -->
      <img src="{{ asset('homepagecss/img/1111 1.png')}}" class="img-fluid image1" alt="illustration image">
      <!-- comment  -->
      <p class="p1 shadow-sm rounded rounded-bottom">Hi, how R U?</p>
      <p class="p2 shadow-sm rounded ">Hi Coach!</p>
      <p class="p3 shadow-sm rounded ">Can you help me?</p>


    </div>
  </div>
</div>



<!-- section1 ends -->


<!-- section2 starst-->
<div class="container-fluid section2 pb-4">
  <h1 class="text-center pb-5 pt-5">HOW ITS WORKS?</h1>
  <div class="container section2_part">
    <div class="row">
        <div class="col-sm-12 col-md-6 col-lg-4 trainer" >
          <div class="card p-2 w-100 shadow" tabindex="1">
            <div class="card-body">
              <div class="card-avatar text-center  rounded-circle"><img src="{{ asset('homepagecss/img/Coach.png')}}" class="img-fluid" alt="coach"></div>
              <h5 class="card-title">Search for a trainer</h5>
              <p class="card-text">Get started and let us know what you’re
                looking for! We will match you with the
                best personal trainers based on your
                location and preferences. First time
                looking for fitness help and don’t know
                where to start? No problem! Contact
                us at Support@onecare.co.uk , and one
                of our team members will assist you.</p>
              
            </div>
          </div>
        </div>

        <div class="col-sm-12 col-md-6 col-lg-4 calender">
          <div class="card p-2 w-100 shadow"  tabindex="1">
            <div class="card-body">
              <div class="card-avatar text-center  rounded-circle"><img src="{{ asset('homepagecss/img/Calender.png')}}" class="img-fluid" alt="coach"></div>
              <h5 class="card-title">Choose time, date, and recurrence</h5>
              <p class="card-text">After finding a trainer that fits your
                goals, schedule your first visit by
                choosing a date and time 
                that works 
                for you. You’re even able to schedule
                recurring sessions by clicking the
                “recurrence box” if availability allows. </p>
              
            </div>
          </div>
        </div>

        <div class="col-sm-12 col-md-6 col-lg-4 calender">
          <div class="card p-2 w-100 shadow"  tabindex="1">
            <div class="card-body">
              <div class="card-avatar text-center rounded-circle"><img src="{{ asset('homepagecss/img/Check.png')}}" class="img-fluid" alt="coach"></div>
              <h5 class="card-title">Confirm your selection 
                and a trainer will in
                contact shortly</h5>
              <p class="card-text">When you are happy with your
                selection, simply click the confirmation
                button.The personal trainer notified
                and will get in contact with you to begin
                your new active adventure. </p>
              
            </div>
          </div>
        </div>
    </div>
  </div>
</div> 

<!-- section3 starts -->

<div class="container-fluid section3 ">

  <div class="container pb-5">
    <div class="row">
      <div class="col-md-6 pl-0 section3_left">
        <h1 class="section3_h1">WHY IS IT GOOD TO
          EXERCISE?</h1>

          <div class="vertical_timeline">
            <ul>
              <li>
                <span class="book"> <i class="fas fa-check"></i></span>
                <div class="data-section">Exercise dramatically reduces your risk of heart disease, diabetes, and cancer. It also decreases pain and prevents falls and injuries as we age.</div>
              </li>
              <li>
                <span><i class="fas fa-check"></i></span>
                <div>Exercise increases the quality of life by
                  improving mobility, flexibility, balance, and 
                  strength.</div>
              </li>
              <li class="selected">
                <span><i class="fas fa-check"></i></span>
                <div>Exercise boosts energy levels and
                  strengthens your immune system. 
                  </div>
              </li>
              <li>
                <span><i class="fas fa-check"></i></span>
                <div>Exercise releases endorphins which decrease
                  stress and promote a more positive 
                  mood. 
                  </div>
              </li>
            </ul>
          </div>


      </div>

      <div class="col-md-6 section3_right">
        <img src="{{ asset('homepagecss/img/depositphotos_9192233-stock-photo-elderly-cartoon-couple-on-bench 1.png')}}"  class="img-fluid" alt="male and female sit on the bench ">
      </div>
    </div>
  </div>
</div>




<!-- section 4  -->

<div class="container-fluid section4 " style="margin-top:65px; margin-bottom: 65px">
  <div class="container">
    <div class="row">
      <div class="col-md-12 col-lg-6 order-2 order-sm-2 order-md-2 order-lg-1 section4_first">
        <div class="card mb-3">
          <div class="row no-gutters">
            <div class="col-sm-4 col-md-4 ">
              <img src="{{ asset('homepagecss/img/007   Vegan Certified.png')}}" class="card-img img-fluid" alt="vegan certificate">
            </div>
            <div class="col-sm-8 col-md-8">
              <div class="card-body">
                <h5 class="card-title">Qualified Trainers</h5>
                <p class="card-text">We work with qualified trainers from
                  the best institutions to ensure
                  training quality</p>
                
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-md-12 col-lg-6  order-1 order-sm-1 order-md-1 order-lg-2 section4_second">
          <h1 >WHY SHOULD YOU
            JOIN US?</h1>
      </div>
      
      <div class="col-md-12 col-lg-6  order-3 order-sm-3 order-md-3 order-lg-3 section4_first1">
        <div class="card mb-3">
          <div class="row no-gutters">
            <div class="col-md-4">
              <img src="{{ asset('homepagecss/img/icon.png')}}" class="card-img img-fluid" alt="icon">
            </div>
            <div class="col-md-8">
              <div class="card-body">
                <h5 class="card-title">We Care for you</h5>
                <p class="card-text pt-2">Customers like you are the reason behind
                  everything we do. Our priority is your health, 
                  happiness, and satisfaction, and we are
                  always available for questions. </p>
              </div>
            </div>
          </div>
        </div>
      </div>
      
      <div class="col-md-12 col-lg-6  order-4 order-sm-4 order-md-4 order-lg-4 section4_first1">
        <div class="card mb-3">
          <div class="row no-gutters">
            <div class="col-md-4">
              <img src="{{ asset('homepagecss/img/icon (1).png')}}" class="card-img img-fluid" alt="icon 2">
            </div>
            <div class="col-md-8">
              <div class="card-body">
                <h5 class="card-title">Community Support</h5>
                <p class="card-text">We created a community of like-minded
                  individuals who want to live a fuller and
                  more active life. We are all here to support
                  each other become our best selves. </p>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<!-- sectoin 5 -->

<div class="container-fluid section5">
  <div class="container  text-center">
    <div class="row ">
      <div class="col-md-12">
        <h1 class="text-center">We built a community to support older<br class="break">
          adults in creating a healthy lifestyle and advocate<br class="break" /> 
          for their interests</h1>
        </div>
        </div>
        <div class="row">
        <div class="col-md-12">
          <p class="section5_p1">Join us if you want to make a lasting change! Here at <a href="" style="color:#FFD64E">  ONE CARE </a>we want to help people
            just like you live active, happy, and healthy lives. We want to educate, advocate, and show real
            stories of those living by example. We believe in this program and need determined people like 
            you to make it happen and inspire others. </p>
            </div>
          </div>
          <div class="row">
            <div class="col-md-12">
            <p class="section5_p2">We are a platform that promotes an active and healthy lifestyle by connecting qualified trainers 
              with older individuals who want fitness help. </p>
              <button onclick="location.href='/trainer_register'" class="btn ">JOIN US AS A TRAINER</button>
              </div>
            </div>
      </div>
    </div>
  </div>
</div>


<!-- section6 -->


<div class=" section6 " >

    <div class="row slick_slider">

<!-- 1 -->
          <div class="col-md-3 m-2 mr-4">
            <div class="review_card_1">
                <div class="reivews text-center">
                  <img src="{{ asset('homepagecss/img/Vector.png')}}" class="img-fluid" alt="vector">
                  <img src="{{ asset('homepagecss/img/Vector.png')}}"  class="img-fluid" alt="vector">
                  <img src="{{ asset('homepagecss/img/Vector.png')}}"  class="img-fluid" alt="vector">
                  <img src="{{ asset('homepagecss/img/Vector.png')}}"  class="img-fluid" alt="vector">
                  <img src="{{ asset('homepagecss/img/Vector.png')}}"  class="img-fluid" alt="vector">
                  <br />
                </div>
                <div class="para text-center">
                  <p>Thank you so much for a 
job well done.</p>
                </div>
                <div class="port">
                  <img src="{{ asset('homepagecss/img/Ellipse 8 (1).png')}}" class="img1" alt="">
               
                <img src="{{ asset('homepagecss/img/Vector 5 (2).png')}}" class="img2"  alt="">
                  </div>
              </div>
        </div>
<!-- 2 -->

<div class=" col-md-3 m-3 mr-4">
  <div class="review_card_1">
      <div class="reivews text-center">
        <img src="{{ asset('homepagecss/img/Vector.png')}}" class="img-fluid" alt="vector">
        <img src="{{ asset('homepagecss/img/Vector.png')}}" class="img-fluid" alt="vector">
        <img src="{{ asset('homepagecss/img/Vector.png')}}" class="img-fluid" alt="vector">
        <img src="{{ asset('homepagecss/img/Vector.png')}}" class="img-fluid" alt="vector">
        <img src="{{ asset('homepagecss/img/Vector.png')}}" class="img-fluid" alt="vector">
        <br />
      </div>
      <div class="para text-center">
        <p>Thank you so much for a 
job well done.</p>
      </div>
      <div class="port">
        <img src="{{ asset('homepagecss/img/Ellipse 8.png')}}" class="img1" alt="">
     
      <img src="{{ asset('homepagecss/img/Vector 5 (1).png')}}" class="img2"  alt="">
        </div>
    </div>
</div>
<!-- 3 -->

<div class=" col-md-3 m-3 mr-4">
  <div class="review_card_1">
      <div class="reivews text-center">
        <img src="{{ asset('homepagecss/img/Vector.png')}}" class="img-fluid" alt="vector">
        <img src="{{ asset('homepagecss/img/Vector.png')}}" class="img-fluid" alt="vector">
        <img src="{{ asset('homepagecss/img/Vector.png')}}" class="img-fluid" alt="vector">
        <img src="{{ asset('homepagecss/img/Vector.png')}}" class="img-fluid" alt="vector">
        <img src="{{ asset('homepagecss/img/Vector.png')}}" class="img-fluid" alt="vector">
        <br />
      </div>
      <div class="para ">
        <p>Thank you so much for a 
job well done.</p>
      </div>
      <div class="port">
        <img src="{{ asset('homepagecss/img/Ellipse 8 (2).png')}}" class="img1" alt="">
     
      <img src="{{ asset('homepagecss/img/Vector 5 (3).png')}}" class="img2"  alt="">
        </div>
    </div>
</div>
<!-- 4 -->


<div class=" col-md-3 m-3 mr-4">
  <div class="review_card_1">
      <div class="reivews text-center">
        <img src="{{ asset('homepagecss/img/Vector.png')}}" class="img-fluid" alt="vector">
        <img src="{{ asset('homepagecss/img/Vector.png')}}" class="img-fluid" alt="vector">
        <img src="{{ asset('homepagecss/img/Vector.png')}}" class="img-fluid" alt="vector">
        <img src="{{ asset('homepagecss/img/Vector.png')}}" class="img-fluid" alt="vector">
        <img src="{{ asset('homepagecss/img/Vector.png')}}" class="img-fluid" alt="vector">
        <br>
      </div>
      <div class="para text-center">
        <p>Thank you so much for a 
job well done.</p>
      </div>
      <div class="port">
        <img src="{{ asset('homepagecss/img/Ellipse 8 (1).png')}}"  class="img1" alt="">
     
      <img src="{{ asset('homepagecss/img/Vector 5 (2).png')}}"  class="img2"  alt="">
        </div>
    </div>
</div>
<!-- 5 -->

<div class=" col-md-3 m-2 mr-4">
  <div class="review_card_1">
      <div class="reivews text-center">
        <img src="{{ asset('homepagecss/img/Vector.png')}}" class="img-fluid" alt="vector">
        <img src="{{ asset('homepagecss/img/Vector.png')}}" class="img-fluid" alt="vector">
        <img src="{{ asset('homepagecss/img/Vector.png')}}" class="img-fluid" alt="vector">
        <img src="{{ asset('homepagecss/img/Vector.png')}}" class="img-fluid" alt="vector">
        <img src="{{ asset('homepagecss/img/Vector.png')}}" class="img-fluid" alt="vector">
        <br />
      </div>
      <div class="para ">
        <p>Thank you so much for a 
job well done.</p>
      </div>
      <div class="port">
        <img src="{{ asset('homepagecss/img/Ellipse 8 (2).png')}}" class="img1" alt="">
     
      <img src="{{ asset('homepagecss/img/Vector 5 (3).png')}}" class="img2"  alt="">
        </div>
    </div>
</div>

</div>

</div>








    <!-- footer starts -->
    <x-footer/>
  <!-- footer ends -->
    <!-- footer ends -->
   

    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
  <script src="https://code.jquery.com/jquery-2.2.0.min.js" type="text/javascript"></script>
  <script src="{{ asset('homepagecss/js/slick.js') }}" type="text/javascript" charset="utf-8"></script>
  <script type="text/javascript">
   
   $('.slick_slider').slick({
  dots: true,
  infinite: true,
  speed: 300,
  autoplay:true,
  slidesToShow: 4,
  slidesToScroll: 4,
  responsive: [
    {
      breakpoint: 1024,
      settings: {
        slidesToShow: 3,
        slidesToScroll: 3,
        infinite: true,
        dots: true
      }
    },
    {
      breakpoint: 600,
      settings: {
        slidesToShow: 2,
        slidesToScroll: 2
      }
    },
    {
      breakpoint: 480,
      settings: {
        slidesToShow: 1,
        slidesToScroll: 1
      }
    }
    // You can unslick at a given breakpoint now by adding:
    // settings: "unslick"
    // instead of a settings object
  ]
});
	

				</script>
   
   
<script>
  // $(document).ready(function(){
    // 	$('div#loading').removeAttr('id');
  // });
  var preloader = document.getElementById("loading");
  // window.addEventListener('load', function(){
  // 	preloader.style.display = 'none';
  // 	})

  function myFunction(){
    preloader.style.display = 'none';
  };
</script>




      <!--=========================== bar ,  pics, alll every things animat on scrol =======================-->    
      <script>
         
         window.sr = ScrollReveal(); 
          sr.reveal('.section1_left', {
           duration: 4000,
           origin:'left',
           distance:'70px', 
         
          
         });
         sr.reveal('.section1_right', {
           duration: 4000,
           origin:'right',
           distance:'70px', 
          
          
         });
         sr.reveal('.trainer', {
           duration: 2000,
           distance:'8px', 
           
          
         });
         sr.reveal('.calender', {
           duration: 2000,
           distance:'8px', 
           
          
         });
         sr.reveal('.section3_left', {
           duration: 2000,
           origin:'left',
           distance:'30px', 
         
          
         });
         sr.reveal('.section3_right', {
           duration: 2000,
           origin:'right',
           distance:'30px', 
         
          
         });
         sr.reveal('.section4_first , .section4_second , .section4_first1', {
           duration: 2000,
           distance:'8px', 
           
          
         });
         sr.reveal('.section5 .btn', {
           duration: 2000,
           distance:'10px', 
           
          
         });
         
     </script>
 
   
  </body>
</html>