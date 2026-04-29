
<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="utf-8" />
        <title>Doctris - Doctor Appointment Booking System</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="description" content="Premium Bootstrap 4 Landing Page Template" />
        <meta name="keywords" content="Appointment, Booking, System, Dashboard, Health" />
        <meta name="author" content="Shreethemes" />
        <meta name="email" content="shreethemes@gmail.com" />
        <meta name="website" content="http://www.shreethemes.in" />
        <meta name="Version" content="v1.0.0" />
        <!-- favicon -->
        <link rel="shortcut icon" href="admin/images/favicon.ico">
        <!-- Bootstrap -->
        <link href="admin/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
        <!-- simplebar -->
        <link href="admin/css/simplebar.css" rel="stylesheet" type="text/css" />
        <!-- Select2 -->
        <link rel="stylesheet" href="admin/css/select2.min.css"/>
        <!-- Date picker -->
        <link rel="stylesheet" href="admin/css/flatpickr.min.css">
        <link href="admin/css/jquery.timepicker.min.css" rel="stylesheet" type="text/css" />
        <!-- Icons -->
        <link href="admin/css/materialdesignicons.min.css" rel="stylesheet" type="text/css" />
        <link href="admin/css/remixicon.css" rel="stylesheet" type="text/css" />
        <link rel="stylesheet" href="https://unicons.iconscout.com/release/v3.0.6/css/line.css">
        <!-- Css -->
        <link href="admin/css/style.css" rel="stylesheet" type="text/css" />

    </head>

    <body>
        <!-- Loader -->
        <div id="preloader">
            <div id="status">
                <div class="spinner">
                    <div class="double-bounce1"></div>
                    <div class="double-bounce2"></div>
                </div>
            </div>
        </div>
        <!-- Loader -->

        <div class="page-wrapper chiller-theme toggled">
            <x-adminsidebar/>
            <!-- sidebar-wrapper  -->

            <!-- Start Page Content -->
            <main class="page-content bg-light">
               <x-adminnav/>

                <div class="container-fluid">
                    <div class="layout-specing">
                        <div class="row">
                            <div class="col-xl-9 col-md-6">
                                <h5 class="mb-0">Doctors</h5>

                                <nav aria-label="breadcrumb" class="d-inline-block mt-2">
                                    <ul class="breadcrumb breadcrumb-muted bg-transparent rounded mb-0 p-0">
                                        <li class="breadcrumb-item"><a href="index.html">Doctris</a></li>
                                        <li class="breadcrumb-item active" aria-current="page">Doctors</li>
                                    </ul>
                                </nav>
                            </div><!--end col-->

                            <div class="col-xl-3 col-md-6 mt-4 mt-md-0 text-md-end">
                                <a href="/add-trainer" class="btn btn-primary">Add New Trainer</a>
                            </div><!--end col-->
                        </div><!--end row-->
                        
                        <div class="row row-cols-xl-5">
                            <div class="col-xl col-lg-4 col-md-6 mt-4">
                                <div class="card team border-0 rounded shadow overflow-hidden">
                                    <div class="team-img position-relative">
                                        <img src="admin/images/doctors/01.jpg" class="img-fluid" alt="">
                                        <ul class="list-unstyled team-social mb-0">
                                            <li><a href="#" class="btn btn-icon btn-pills btn-soft-primary"><i data-feather="facebook" class="icons"></i></a></li>
                                            <li class="mt-2"><a href="#" class="btn btn-icon btn-pills btn-soft-primary"><i data-feather="linkedin" class="icons"></i></a></li>
                                            <li class="mt-2"><a href="#" class="btn btn-icon btn-pills btn-soft-primary"><i data-feather="instagram" class="icons"></i></a></li>
                                            <li class="mt-2"><a href="#" class="btn btn-icon btn-pills btn-soft-primary"><i data-feather="twitter" class="icons"></i></a></li>
                                        </ul>
                                    </div>
                                    <div class="card-body content text-center">
                                        <a href="/dr-profile" class="title text-dark h5 d-block mb-0">Calvin Carlo</a>
                                        <small class="text-muted speciality">Eye Care</small>
                                    </div>
                                </div>
                            </div><!--end col-->
                            
                            <div class="col-xl col-lg-4 col-md-6 mt-4">
                                <div class="card team border-0 rounded shadow overflow-hidden">
                                    <div class="team-img position-relative">
                                        <img src="admin/images/doctors/02.jpg" class="img-fluid" alt="">
                                        <ul class="list-unstyled team-social mb-0">
                                            <li><a href="#" class="btn btn-icon btn-pills btn-soft-primary"><i data-feather="facebook" class="icons"></i></a></li>
                                            <li class="mt-2"><a href="#" class="btn btn-icon btn-pills btn-soft-primary"><i data-feather="linkedin" class="icons"></i></a></li>
                                            <li class="mt-2"><a href="#" class="btn btn-icon btn-pills btn-soft-primary"><i data-feather="instagram" class="icons"></i></a></li>
                                            <li class="mt-2"><a href="#" class="btn btn-icon btn-pills btn-soft-primary"><i data-feather="twitter" class="icons"></i></a></li>
                                        </ul>
                                    </div>
                                    <div class="card-body content text-center">
                                        <a href="/dr-profile" class="title text-dark h5 d-block mb-0">Cristino Murphy</a>
                                        <small class="text-muted speciality">Gynecology</small>
                                    </div>
                                </div>
                            </div><!--end col-->
                            
                            <div class="col-xl col-lg-4 col-md-6 mt-4">
                                <div class="card team border-0 rounded shadow overflow-hidden">
                                    <div class="team-img position-relative">
                                        <img src="admin/images/doctors/03.jpg" class="img-fluid" alt="">
                                        <ul class="list-unstyled team-social mb-0">
                                            <li><a href="#" class="btn btn-icon btn-pills btn-soft-primary"><i data-feather="facebook" class="icons"></i></a></li>
                                            <li class="mt-2"><a href="#" class="btn btn-icon btn-pills btn-soft-primary"><i data-feather="linkedin" class="icons"></i></a></li>
                                            <li class="mt-2"><a href="#" class="btn btn-icon btn-pills btn-soft-primary"><i data-feather="instagram" class="icons"></i></a></li>
                                            <li class="mt-2"><a href="#" class="btn btn-icon btn-pills btn-soft-primary"><i data-feather="twitter" class="icons"></i></a></li>
                                        </ul>
                                    </div>
                                    <div class="card-body content text-center">
                                        <a href="/dr-profile" class="title text-dark h5 d-block mb-0">Alia Reddy</a>
                                        <small class="text-muted speciality">Psychotherapy</small>
                                    </div>
                                </div>
                            </div><!--end col-->
                            
                            <div class="col-xl col-lg-4 col-md-6 mt-4">
                                <div class="card team border-0 rounded shadow overflow-hidden">
                                    <div class="team-img position-relative">
                                        <img src="admin/images/doctors/04.jpg" class="img-fluid" alt="">
                                        <ul class="list-unstyled team-social mb-0">
                                            <li><a href="#" class="btn btn-icon btn-pills btn-soft-primary"><i data-feather="facebook" class="icons"></i></a></li>
                                            <li class="mt-2"><a href="#" class="btn btn-icon btn-pills btn-soft-primary"><i data-feather="linkedin" class="icons"></i></a></li>
                                            <li class="mt-2"><a href="#" class="btn btn-icon btn-pills btn-soft-primary"><i data-feather="instagram" class="icons"></i></a></li>
                                            <li class="mt-2"><a href="#" class="btn btn-icon btn-pills btn-soft-primary"><i data-feather="twitter" class="icons"></i></a></li>
                                        </ul>
                                    </div>
                                    <div class="card-body content text-center">
                                        <a href="/dr-profile" class="title text-dark h5 d-block mb-0">Toni Kovar</a>
                                        <small class="text-muted speciality">Orthopedic</small>
                                    </div>
                                </div>
                            </div><!--end col-->
        
                            <div class="col-xl col-lg-4 col-md-6 mt-4">
                                <div class="card team border-0 rounded shadow overflow-hidden">
                                    <div class="team-img position-relative">
                                        <img src="admin/images/doctors/05.jpg" class="img-fluid" alt="">
                                        <ul class="list-unstyled team-social mb-0">
                                            <li><a href="#" class="btn btn-icon btn-pills btn-soft-primary"><i data-feather="facebook" class="icons"></i></a></li>
                                            <li class="mt-2"><a href="#" class="btn btn-icon btn-pills btn-soft-primary"><i data-feather="linkedin" class="icons"></i></a></li>
                                            <li class="mt-2"><a href="#" class="btn btn-icon btn-pills btn-soft-primary"><i data-feather="instagram" class="icons"></i></a></li>
                                            <li class="mt-2"><a href="#" class="btn btn-icon btn-pills btn-soft-primary"><i data-feather="twitter" class="icons"></i></a></li>
                                        </ul>
                                    </div>
                                    <div class="card-body content text-center">
                                        <a href="/dr-profile" class="title text-dark h5 d-block mb-0">Jessica McFarlane</a>
                                        <small class="text-muted speciality">Dentist</small>
                                    </div>
                                </div>
                            </div><!--end col-->
                            
                            <div class="col-xl col-lg-4 col-md-6 mt-4">
                                <div class="card team border-0 rounded shadow overflow-hidden">
                                    <div class="team-img position-relative">
                                        <img src="admin/images/doctors/06.jpg" class="img-fluid" alt="">
                                        <ul class="list-unstyled team-social mb-0">
                                            <li><a href="#" class="btn btn-icon btn-pills btn-soft-primary"><i data-feather="facebook" class="icons"></i></a></li>
                                            <li class="mt-2"><a href="#" class="btn btn-icon btn-pills btn-soft-primary"><i data-feather="linkedin" class="icons"></i></a></li>
                                            <li class="mt-2"><a href="#" class="btn btn-icon btn-pills btn-soft-primary"><i data-feather="instagram" class="icons"></i></a></li>
                                            <li class="mt-2"><a href="#" class="btn btn-icon btn-pills btn-soft-primary"><i data-feather="twitter" class="icons"></i></a></li>
                                        </ul>
                                    </div>
                                    <div class="card-body content text-center">
                                        <a href="dr-profile.html" class="title text-dark h5 d-block mb-0">Elsie Sherman</a>
                                        <small class="text-muted speciality">Gastrologist</small>
                                    </div>
                                </div>
                            </div><!--end col-->
                            
                            <div class="col-xl col-lg-4 col-md-6 mt-4">
                                <div class="card team border-0 rounded shadow overflow-hidden">
                                    <div class="team-img position-relative">
                                        <img src="admin/images/doctors/07.jpg" class="img-fluid" alt="">
                                        <ul class="list-unstyled team-social mb-0">
                                            <li><a href="#" class="btn btn-icon btn-pills btn-soft-primary"><i data-feather="facebook" class="icons"></i></a></li>
                                            <li class="mt-2"><a href="#" class="btn btn-icon btn-pills btn-soft-primary"><i data-feather="linkedin" class="icons"></i></a></li>
                                            <li class="mt-2"><a href="#" class="btn btn-icon btn-pills btn-soft-primary"><i data-feather="instagram" class="icons"></i></a></li>
                                            <li class="mt-2"><a href="#" class="btn btn-icon btn-pills btn-soft-primary"><i data-feather="twitter" class="icons"></i></a></li>
                                        </ul>
                                    </div>
                                    <div class="card-body content text-center">
                                        <a href="dr-profile.html" class="title text-dark h5 d-block mb-0">Bertha Magers</a>
                                        <small class="text-muted speciality">Urologist</small>
                                    </div>
                                </div>
                            </div><!--end col-->
                            
                            <div class="col-xl col-lg-4 col-md-6 mt-4">
                                <div class="card team border-0 rounded shadow overflow-hidden">
                                    <div class="team-img position-relative">
                                        <img src="admin/images/doctors/08.jpg" class="img-fluid" alt="">
                                        <ul class="list-unstyled team-social mb-0">
                                            <li><a href="#" class="btn btn-icon btn-pills btn-soft-primary"><i data-feather="facebook" class="icons"></i></a></li>
                                            <li class="mt-2"><a href="#" class="btn btn-icon btn-pills btn-soft-primary"><i data-feather="linkedin" class="icons"></i></a></li>
                                            <li class="mt-2"><a href="#" class="btn btn-icon btn-pills btn-soft-primary"><i data-feather="instagram" class="icons"></i></a></li>
                                            <li class="mt-2"><a href="#" class="btn btn-icon btn-pills btn-soft-primary"><i data-feather="twitter" class="icons"></i></a></li>
                                        </ul>
                                    </div>
                                    <div class="card-body content text-center">
                                        <a href="dr-profile.html" class="title text-dark h5 d-block mb-0">Louis Batey</a>
                                        <small class="text-muted speciality">Neurologist</small>
                                    </div>
                                </div>
                            </div><!--end col-->
                            
                            <div class="col-xl col-lg-4 col-md-6 mt-4">
                                <div class="card team border-0 rounded shadow overflow-hidden">
                                    <div class="team-img position-relative">
                                        <img src="admin/images/doctors/09.jpg" class="img-fluid" alt="">
                                        <ul class="list-unstyled team-social mb-0">
                                            <li><a href="#" class="btn btn-icon btn-pills btn-soft-primary"><i data-feather="facebook" class="icons"></i></a></li>
                                            <li class="mt-2"><a href="#" class="btn btn-icon btn-pills btn-soft-primary"><i data-feather="linkedin" class="icons"></i></a></li>
                                            <li class="mt-2"><a href="#" class="btn btn-icon btn-pills btn-soft-primary"><i data-feather="instagram" class="icons"></i></a></li>
                                            <li class="mt-2"><a href="#" class="btn btn-icon btn-pills btn-soft-primary"><i data-feather="twitter" class="icons"></i></a></li>
                                        </ul>
                                    </div>
                                    <div class="card-body content text-center">
                                        <a href="dr-profile.html" class="title text-dark h5 d-block mb-0">Julie Rosario</a>
                                        <small class="text-muted speciality">Psychotherapy</small>
                                    </div>
                                </div>
                            </div><!--end col-->
                            
                            <div class="col-xl col-lg-4 col-md-6 mt-4">
                                <div class="card team border-0 rounded shadow overflow-hidden">
                                    <div class="team-img position-relative">
                                        <img src="admin/images/doctors/10.jpg" class="img-fluid" alt="">
                                        <ul class="list-unstyled team-social mb-0">
                                            <li><a href="#" class="btn btn-icon btn-pills btn-soft-primary"><i data-feather="facebook" class="icons"></i></a></li>
                                            <li class="mt-2"><a href="#" class="btn btn-icon btn-pills btn-soft-primary"><i data-feather="linkedin" class="icons"></i></a></li>
                                            <li class="mt-2"><a href="#" class="btn btn-icon btn-pills btn-soft-primary"><i data-feather="instagram" class="icons"></i></a></li>
                                            <li class="mt-2"><a href="#" class="btn btn-icon btn-pills btn-soft-primary"><i data-feather="twitter" class="icons"></i></a></li>
                                        </ul>
                                    </div>
                                    <div class="card-body content text-center">
                                        <a href="dr-profile.html" class="title text-dark h5 d-block mb-0">Scott Guzman</a>
                                        <small class="text-muted speciality">Nutritionists</small>
                                    </div>
                                </div>
                            </div><!--end col-->
                        </div><!--end row-->
                    </div>
                </div><!--end container-->

              <x-adminfooter/>
            </main>
            <!--End page-content" -->
        </div>
        <!-- page-wrapper -->
        
        <!-- javascript -->
        <script src="admin/js/bootstrap.bundle.min.js"></script>
        <!-- simplebar -->
        <script src="admin/js/simplebar.min.js"></script>
        <!-- Icons -->
        <script src="admin/js/feather.min.js"></script>
        <!-- Main Js -->
        <script src="admin/js/app-admin.js"></script>
        
    </body>

</html>