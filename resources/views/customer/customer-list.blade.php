
<!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="utf-8" />
        <title>Doctris - Trainer Appointment Booking System</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="description" content="Premium Bootstrap 4 Landing Page Template" />
        <meta name="keywords" content="Appointment, Booking, System, Dashboard, Health" />
        <meta name="author" content="Shreethemes" />
        <meta name="email" content="shreethemes@gmail.com" />
        <meta name="website" content="http://www.shreethemes.in" />
        <meta name="Version" content="v1.0.0" />
        <!-- favicon -->
        <link rel="shortcut icon" href="customer/images/favicon.ico">
        <!-- Bootstrap -->
        <link href="customer/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
        <!-- Icons -->
        <link href="customer/css/materialdesignicons.min.css" rel="stylesheet" type="text/css" />
        <link href="customer/css/remixicon.css" rel="stylesheet" type="text/css" />
        <link rel="stylesheet" href="https://unicons.iconscout.com/release/v3.0.6/css/line.css">
        <!-- Css -->
        <link href="customer/css/style.css" rel="stylesheet" type="text/css" />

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
        
       <x-customernav/>
        <!-- Start Hero -->
        <section class="bg-dashboard">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-xl-3 col-lg-4 col-md-5 col-12">
                     <x-trainersidebar/>
                     <x-customer1sidebar/>
                     <x-customer1sidebar/>
                
                    </div><!--end col-->

                    <div class="col-xl-9 col-lg-8 col-md-7 mt-4 pt-2 mt-sm-0 pt-sm-0">
                        <h5 class="mb-0">Customer List</h5>
                        <div class="row">
                            <div class="col-xl-3 col-lg-6 col-12 mt-4 pt-2">
                                <div class="card border-0 shadow rounded p-4">
                                    <div class="d-flex justify-content-between">
                                        <img src="customer/images/client/01.jpg" class="avatar avatar-md-md rounded-pill shadow" alt="">
                                        
                                        <div class="dropdown dropdown-primary">
                                            <button type="button" class="btn btn-icon btn-pills btn-soft-primary dropdown-toggle p-0" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="uil uil-ellipsis-h icons"></i></button>
                                            <div class="dropdown-menu dd-menu dropdown-menu-end bg-white shadow border-0 mt-3 py-3">
                                                <a class="dropdown-item text-dark" href="#"><span class="mb-0 d-inline-block me-1"><i class="uil uil-user align-middle h6"></i></span> Profile</a>
                                                <!-- <a class="dropdown-item text-dark" href="#"><span class="mb-0 d-inline-block me-1"><i class="uil uil-setting align-middle h6"></i></span> Profile Settings</a> -->
                                            </div>
                                        </div>
                                    </div>

                                    <div class="card-body p-0 pt-3">
                                        <a href="#" class="text-dark h6">Howard Tanner</a>
                                        <p class="text-muted">#d00012</p>
                                        
                                        <ul class="mb-0 list-unstyled mt-2">
                                            <li class="mt-1"><span class="text-muted me-2">Gender:</span>Male</li>
                                            <li class="mt-1"><span class="text-muted me-2">Age:</span>25years</li>
                                            <li class="mt-1"><span class="text-muted me-2">Country:</span>USA</li>
                                            <li class="mt-1"><span class="text-muted me-2">Diagnosis:</span>Heart Attack</li>
                                        </ul>
                                    </div>
                                </div>
                            </div><!--end col-->

                            <div class="col-xl-3 col-lg-6 col-12 mt-4 pt-2">
                                <div class="card border-0 shadow rounded p-4">
                                    <div class="d-flex justify-content-between">
                                        <img src="customer/images/client/02.jpg" class="avatar avatar-md-md rounded-pill shadow" alt="">
                                        
                                        <div class="dropdown dropdown-primary">
                                            <button type="button" class="btn btn-icon btn-pills btn-soft-primary dropdown-toggle p-0" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="uil uil-ellipsis-h icons"></i></button>
                                            <div class="dropdown-menu dd-menu dropdown-menu-end bg-white shadow border-0 mt-3 py-3">
                                                <a class="dropdown-item text-dark" href="#"><span class="mb-0 d-inline-block me-1"><i class="uil uil-user align-middle h6"></i></span> Profile</a>
                                                <!-- <a class="dropdown-item text-dark" href="#"><span class="mb-0 d-inline-block me-1"><i class="uil uil-setting align-middle h6"></i></span> Profile Settings</a> -->
                                            </div>
                                        </div>
                                    </div>

                                    <div class="card-body p-0 pt-3">
                                        <a href="#" class="text-dark h6">Wendy Filson</a>
                                        <p class="text-muted">#d00012</p>
                                        
                                        <ul class="mb-0 list-unstyled mt-2">
                                            <li class="mt-1"><span class="text-muted me-2">Gender:</span></li>
                                            <li class="mt-1"><span class="text-muted me-2">Age:</span>25years</li>
                                            <li class="mt-1"><span class="text-muted me-2">Country:</span>USA</li>
                                            <li class="mt-1"><span class="text-muted me-2">Diagnosis:</span>Heart Attack</li>
                                        </ul>
                                    </div>
                                </div>
                            </div><!--end col-->

                            <div class="col-xl-3 col-lg-6 col-12 mt-4 pt-2">
                                <div class="card border-0 shadow rounded p-4">
                                    <div class="d-flex justify-content-between">
                                        <img src="customer/images/client/03.jpg" class="avatar avatar-md-md rounded-pill shadow" alt="">
                                        
                                        <div class="dropdown dropdown-primary">
                                            <button type="button" class="btn btn-icon btn-pills btn-soft-primary dropdown-toggle p-0" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="uil uil-ellipsis-h icons"></i></button>
                                            <div class="dropdown-menu dd-menu dropdown-menu-end bg-white shadow border-0 mt-3 py-3">
                                                <a class="dropdown-item text-dark" href="#"><span class="mb-0 d-inline-block me-1"><i class="uil uil-user align-middle h6"></i></span> Profile</a>
                                                <!-- <a class="dropdown-item text-dark" href="#"><span class="mb-0 d-inline-block me-1"><i class="uil uil-setting align-middle h6"></i></span> Profile Settings</a> -->
                                            </div>
                                        </div>
                                    </div>

                                    <div class="card-body p-0 pt-3">
                                        <a href="#" class="text-dark h6">Faye Bridger</a>
                                        <p class="text-muted">#d00012</p>
                                        
                                        <ul class="mb-0 list-unstyled mt-2">
                                            <li class="mt-1"><span class="text-muted me-2">Gender:</span></li>
                                            <li class="mt-1"><span class="text-muted me-2">Age:</span>25years</li>
                                            <li class="mt-1"><span class="text-muted me-2">Country:</span>USA</li>
                                            <li class="mt-1"><span class="text-muted me-2">Diagnosis:</span>Heart Attack</li>
                                        </ul>
                                    </div>
                                </div>
                            </div><!--end col-->

                            <div class="col-xl-3 col-lg-6 col-12 mt-4 pt-2">
                                <div class="card border-0 shadow rounded p-4">
                                    <div class="d-flex justify-content-between">
                                        <img src="customer/images/client/04.jpg" class="avatar avatar-md-md rounded-pill shadow" alt="">
                                        
                                        <div class="dropdown dropdown-primary">
                                            <button type="button" class="btn btn-icon btn-pills btn-soft-primary dropdown-toggle p-0" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="uil uil-ellipsis-h icons"></i></button>
                                            <div class="dropdown-menu dd-menu dropdown-menu-end bg-white shadow border-0 mt-3 py-3">
                                                <a class="dropdown-item text-dark" href="#"><span class="mb-0 d-inline-block me-1"><i class="uil uil-user align-middle h6"></i></span> Profile</a>
                                                <!-- <a class="dropdown-item text-dark" href="#"><span class="mb-0 d-inline-block me-1"><i class="uil uil-setting align-middle h6"></i></span> Profile Settings</a> -->
                                            </div>
                                        </div>
                                    </div>

                                    <div class="card-body p-0 pt-3">
                                        <a href="#" class="text-dark h6">Ronald Curtis</a>
                                        <p class="text-muted">#d00012</p>
                                        
                                        <ul class="mb-0 list-unstyled mt-2">
                                            <li class="mt-1"><span class="text-muted me-2">Gender:</span></li>
                                            <li class="mt-1"><span class="text-muted me-2">Age:</span>25years</li>
                                            <li class="mt-1"><span class="text-muted me-2">Country:</span>USA</li>
                                            <li class="mt-1"><span class="text-muted me-2">Diagnosis:</span>Heart Attack</li>
                                        </ul>
                                    </div>
                                </div>
                            </div><!--end col-->

                            <div class="col-xl-3 col-lg-6 col-12 mt-4 pt-2">
                                <div class="card border-0 shadow rounded p-4">
                                    <div class="d-flex justify-content-between">
                                        <img src="customer/images/client/05.jpg" class="avatar avatar-md-md rounded-pill shadow" alt="">
                                        
                                        <div class="dropdown dropdown-primary">
                                            <button type="button" class="btn btn-icon btn-pills btn-soft-primary dropdown-toggle p-0" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="uil uil-ellipsis-h icons"></i></button>
                                            <div class="dropdown-menu dd-menu dropdown-menu-end bg-white shadow border-0 mt-3 py-3">
                                                <a class="dropdown-item text-dark" href="#"><span class="mb-0 d-inline-block me-1"><i class="uil uil-user align-middle h6"></i></span> Profile</a>
                                                <!-- <a class="dropdown-item text-dark" href="#"><span class="mb-0 d-inline-block me-1"><i class="uil uil-setting align-middle h6"></i></span> Profile Settings</a> -->
                                            </div>
                                        </div>
                                    </div>

                                    <div class="card-body p-0 pt-3">
                                        <a href="#" class="text-dark h6">Melissa Hibner</a>
                                        <p class="text-muted">#d00012</p>
                                        
                                        <ul class="mb-0 list-unstyled mt-2">
                                            <li class="mt-1"><span class="text-muted me-2">Gender:</span></li>
                                            <li class="mt-1"><span class="text-muted me-2">Age:</span>25years</li>
                                            <li class="mt-1"><span class="text-muted me-2">Country:</span>USA</li>
                                            <li class="mt-1"><span class="text-muted me-2">Diagnosis:</span>Heart Attack</li>
                                        </ul>
                                    </div>
                                </div>
                            </div><!--end col-->

                            <div class="col-xl-3 col-lg-6 col-12 mt-4 pt-2">
                                <div class="card border-0 shadow rounded p-4">
                                    <div class="d-flex justify-content-between">
                                        <img src="customer/images/client/06.jpg" class="avatar avatar-md-md rounded-pill shadow" alt="">
                                        
                                        <div class="dropdown dropdown-primary">
                                            <button type="button" class="btn btn-icon btn-pills btn-soft-primary dropdown-toggle p-0" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="uil uil-ellipsis-h icons"></i></button>
                                            <div class="dropdown-menu dd-menu dropdown-menu-end bg-white shadow border-0 mt-3 py-3">
                                                <a class="dropdown-item text-dark" href="#"><span class="mb-0 d-inline-block me-1"><i class="uil uil-user align-middle h6"></i></span> Profile</a>
                                                <!-- <a class="dropdown-item text-dark" href="#"><span class="mb-0 d-inline-block me-1"><i class="uil uil-setting align-middle h6"></i></span> Profile Settings</a> -->
                                            </div>
                                        </div>
                                    </div>

                                    <div class="card-body p-0 pt-3">
                                        <a href="#" class="text-dark h6">Randall Case</a>
                                        <p class="text-muted">#d00012</p>
                                        
                                        <ul class="mb-0 list-unstyled mt-2">
                                            <li class="mt-1"><span class="text-muted me-2">Gender:</span></li>
                                            <li class="mt-1"><span class="text-muted me-2">Age:</span>25years</li>
                                            <li class="mt-1"><span class="text-muted me-2">Country:</span>USA</li>
                                            <li class="mt-1"><span class="text-muted me-2">Diagnosis:</span>Heart Attack</li>
                                        </ul>
                                    </div>
                                </div>
                            </div><!--end col-->

                            <div class="col-xl-3 col-lg-6 col-12 mt-4 pt-2">
                                <div class="card border-0 shadow rounded p-4">
                                    <div class="d-flex justify-content-between">
                                        <img src="customer/images/client/07.jpg" class="avatar avatar-md-md rounded-pill shadow" alt="">
                                        
                                        <div class="dropdown dropdown-primary">
                                            <button type="button" class="btn btn-icon btn-pills btn-soft-primary dropdown-toggle p-0" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="uil uil-ellipsis-h icons"></i></button>
                                            <div class="dropdown-menu dd-menu dropdown-menu-end bg-white shadow border-0 mt-3 py-3">
                                                <a class="dropdown-item text-dark" href="#"><span class="mb-0 d-inline-block me-1"><i class="uil uil-user align-middle h6"></i></span> Profile</a>
                                                <!-- <a class="dropdown-item text-dark" href="#"><span class="mb-0 d-inline-block me-1"><i class="uil uil-setting align-middle h6"></i></span> Profile Settings</a> -->
                                            </div>
                                        </div>
                                    </div>

                                    <div class="card-body p-0 pt-3">
                                        <a href="#" class="text-dark h6">Jerry Morena</a>
                                        <p class="text-muted">#d00012</p>
                                        
                                        <ul class="mb-0 list-unstyled mt-2">
                                            <li class="mt-1"><span class="text-muted me-2">Gender:</span></li>
                                            <li class="mt-1"><span class="text-muted me-2">Age:</span>25years</li>
                                            <li class="mt-1"><span class="text-muted me-2">Country:</span>USA</li>
                                            <li class="mt-1"><span class="text-muted me-2">Diagnosis:</span>Heart Attack</li>
                                        </ul>
                                    </div>
                                </div>
                            </div><!--end col-->

                            <div class="col-xl-3 col-lg-6 col-12 mt-4 pt-2">
                                <div class="card border-0 shadow rounded p-4">
                                    <div class="d-flex justify-content-between">
                                        <img src="customer/images/client/08.jpg" class="avatar avatar-md-md rounded-pill shadow" alt="">
                                        
                                        <div class="dropdown dropdown-primary">
                                            <button type="button" class="btn btn-icon btn-pills btn-soft-primary dropdown-toggle p-0" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="uil uil-ellipsis-h icons"></i></button>
                                            <div class="dropdown-menu dd-menu dropdown-menu-end bg-white shadow border-0 mt-3 py-3">
                                                <a class="dropdown-item text-dark" href="#"><span class="mb-0 d-inline-block me-1"><i class="uil uil-user align-middle h6"></i></span> Profile</a>
                                                <!-- <a class="dropdown-item text-dark" href="#"><span class="mb-0 d-inline-block me-1"><i class="uil uil-setting align-middle h6"></i></span> Profile Settings</a> -->
                                            </div>
                                        </div>
                                    </div>

                                    <div class="card-body p-0 pt-3">
                                        <a href="#" class="text-dark h6">Lester McNally</a>
                                        <p class="text-muted">#d00012</p>
                                        
                                        <ul class="mb-0 list-unstyled mt-2">
                                            <li class="mt-1"><span class="text-muted me-2">Gender:</span></li>
                                            <li class="mt-1"><span class="text-muted me-2">Age:</span>25years</li>
                                            <li class="mt-1"><span class="text-muted me-2">Country:</span>USA</li>
                                            <li class="mt-1"><span class="text-muted me-2">Diagnosis:</span>Heart Attack</li>
                                        </ul>
                                    </div>
                                </div>
                            </div><!--end col-->

                            <div class="col-xl-3 col-lg-6 col-12 mt-4 pt-2">
                                <div class="card border-0 shadow rounded p-4">
                                    <div class="d-flex justify-content-between">
                                        <img src="customer/images/client/09.jpg" class="avatar avatar-md-md rounded-pill shadow" alt="">
                                        
                                        <div class="dropdown dropdown-primary">
                                            <button type="button" class="btn btn-icon btn-pills btn-soft-primary dropdown-toggle p-0" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="uil uil-ellipsis-h icons"></i></button>
                                            <div class="dropdown-menu dd-menu dropdown-menu-end bg-white shadow border-0 mt-3 py-3">
                                                <a class="dropdown-item text-dark" href="#"><span class="mb-0 d-inline-block me-1"><i class="uil uil-user align-middle h6"></i></span> Profile</a>
                                                <!-- <a class="dropdown-item text-dark" href="#"><span class="mb-0 d-inline-block me-1"><i class="uil uil-setting align-middle h6"></i></span> Profile Settings</a> -->
                                            </div>
                                        </div>
                                    </div>

                                    <div class="card-body p-0 pt-3">
                                        <a href="#" class="text-dark h6">Christopher Burrell</a>
                                        <p class="text-muted">#d00012</p>
                                        
                                        <ul class="mb-0 list-unstyled mt-2">
                                            <li class="mt-1"><span class="text-muted me-2">Gender:</span></li>
                                            <li class="mt-1"><span class="text-muted me-2">Age:</span>25years</li>
                                            <li class="mt-1"><span class="text-muted me-2">Country:</span>USA</li>
                                            <li class="mt-1"><span class="text-muted me-2">Diagnosis:</span>Heart Attack</li>
                                        </ul>
                                    </div>
                                </div>
                            </div><!--end col-->

                            <div class="col-xl-3 col-lg-6 col-12 mt-4 pt-2">
                                <div class="card border-0 shadow rounded p-4">
                                    <div class="d-flex justify-content-between">
                                        <img src="customer/images/client/10.jpg" class="avatar avatar-md-md rounded-pill shadow" alt="">
                                        
                                        <div class="dropdown dropdown-primary">
                                            <button type="button" class="btn btn-icon btn-pills btn-soft-primary dropdown-toggle p-0" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="uil uil-ellipsis-h icons"></i></button>
                                            <div class="dropdown-menu dd-menu dropdown-menu-end bg-white shadow border-0 mt-3 py-3">
                                                <a class="dropdown-item text-dark" href="#"><span class="mb-0 d-inline-block me-1"><i class="uil uil-user align-middle h6"></i></span> Profile</a>
                                                <!-- <a class="dropdown-item text-dark" href="#"><span class="mb-0 d-inline-block me-1"><i class="uil uil-setting align-middle h6"></i></span> Profile Settings</a> -->
                                                 </div>
                                        </div>
                                    </div>

                                    <div class="card-body p-0 pt-3">
                                        <a href="#" class="text-dark h6">Mary Skeens</a>
                                        <p class="text-muted">#d00012</p>
                                        
                                        <ul class="mb-0 list-unstyled mt-2">
                                            <li class="mt-1"><span class="text-muted me-2">Gender:</span></li>
                                            <li class="mt-1"><span class="text-muted me-2">Age:</span>25years</li>
                                            <li class="mt-1"><span class="text-muted me-2">Country:</span>USA</li>
                                            <li class="mt-1"><span class="text-muted me-2">Diagnosis:</span>Heart Attack</li>
                                        </ul>
                                    </div>
                                </div>
                            </div><!--end col-->
                        </div><!--end row-->

                        <div class="row text-center">
                            <div class="col-12 mt-4 pt-2">
                                <ul class="pagination justify-content-center mb-0 list-unstyled">
                                    <li><a href="#" class="pe-3 ps-3 pt-2 pb-2 border"> Prev</a></li>
                                    <li class="active"><a href="#" class="pe-3 ps-3 pt-2 pb-2 border">1</a></li>
                                    <li><a href="#" class="pe-3 ps-3 pt-2 pb-2 border">2</a></li>
                                    <li><a href="#" class="pe-3 ps-3 pt-2 pb-2 border">Next </a></li>
                                </ul><!--end pagination-->
                            </div><!--end col-->
                        </div><!--end row-->
                    </div><!--end col-->
                </div><!--end row-->
            </div><!--end container-->
        </section><!--end section-->
        <!-- End Hero -->

        <x-customerfooter/>

        <!-- Back to top -->
        <a href="#" onclick="topFunction()" id="back-to-top" class="btn btn-icon btn-pills btn-primary back-to-top"><i data-feather="arrow-up" class="icons"></i></a>
        <!-- Back to top -->
        
        <!-- javascript -->
        <script src="customer/js/bootstrap.bundle.min.js"></script>
        <!-- Icons -->
        <script src="customer/js/feather.min.js"></script>
        <!-- Main Js -->
        <script src="customer/js/app.js"></script>
    </body>

</html>