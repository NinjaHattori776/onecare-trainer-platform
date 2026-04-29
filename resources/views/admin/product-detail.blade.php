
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
        <!-- SLIDER -->
        <link rel="stylesheet" href="admin/css/tiny-slider.css"/>
        <link rel="stylesheet" href="admin/css/slick.css"/> 
        <link rel="stylesheet" href="admin/css/slick-theme.css"/>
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
                        <div class="d-md-flex justify-content-between">
                            <h5 class="mb-0">Plastic Medicine Box</h5>

                            <nav aria-label="breadcrumb" class="d-inline-block mt-4 mt-sm-0">
                                <ul class="breadcrumb bg-transparent rounded mb-0 p-0">
                                    <li class="breadcrumb-item"><a href="index.html">Doctris</a></li>
                                    <li class="breadcrumb-item"><a href="shop.html">Shop</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Product Detail</li>
                                </ul>
                            </nav>
                        </div>
                        
                        <div class="card border-0 rounded shadow p-4 mt-4">
                            <div class="row align-items-center">
                                <div class="col-lg-4 col-md-5">
                                    <div class="slider slider-for">
                                        <div><img src="admin/images/pharmacy/shop/01.jpg" class="img-fluid rounded" alt=""></div>
                                        <div><img src="admin/images/pharmacy/shop/02.jpg" class="img-fluid rounded" alt=""></div>
                                        <div><img src="admin/images/pharmacy/shop/03.jpg" class="img-fluid rounded" alt=""></div>
                                        <div><img src="admin/images/pharmacy/shop/04.jpg" class="img-fluid rounded" alt=""></div>
                                    </div>
            
                                    <div class="slider slider-nav">
                                        <div><img src="admin/images/pharmacy/shop/01.jpg" class="img-fluid" alt=""></div>
                                        <div><img src="admin/images/pharmacy/shop/02.jpg" class="img-fluid" alt=""></div>
                                        <div><img src="admin/images/pharmacy/shop/03.jpg" class="img-fluid" alt=""></div>
                                        <div><img src="admin/images/pharmacy/shop/04.jpg" class="img-fluid" alt=""></div>
                                    </div>
                                </div><!--end col-->
            
                                <div class="col-lg-8 col-md-7 mt-4 mt-sm-0">
                                    <div class="ms-md-4">
                                        <h4 class="title">Plastic Medicine Box</h4>
                                        <h5 class="text-muted">$21.00 </h5>
                                        <ul class="list-unstyled text-warning h5 mb-0">
                                            <li class="list-inline-item"><i class="mdi mdi-star"></i></li>
                                            <li class="list-inline-item"><i class="mdi mdi-star"></i></li>
                                            <li class="list-inline-item"><i class="mdi mdi-star"></i></li>
                                            <li class="list-inline-item"><i class="mdi mdi-star"></i></li>
                                            <li class="list-inline-item"><i class="mdi mdi-star"></i></li>
                                            <li class="list-inline-item me-2 h6 text-muted">(20 Ratting)</li>
                                        </ul>
                                        
                                        <h5 class="mt-4 py-2">Overview :</h5>
                                        <p class="text-muted">Lorem ipsum dolor sit amet consectetur adipisicing elit. Vero exercitationem, unde molestiae sint quae inventore atque minima natus fugiat nihil quisquam voluptates ea omnis. Modi laborum soluta tempore unde accusantium.</p>
                                    
                                        <div class="d-flex shop-list align-items-center">
                                            <h6 class="mb-0">Qty:</h6>
                                            <div class="qty-icons ms-3">
                                                <button onclick="this.parentNode.querySelector('input[type=number]').stepDown()" class="btn btn-icon btn-primary minus">-</button>
                                                <input min="0" name="quantity" value="0" type="number" class="btn btn-icon btn-primary qty-btn quantity">
                                                <button onclick="this.parentNode.querySelector('input[type=number]').stepUp()" class="btn btn-icon btn-primary plus">+</button>
                                            </div>
                                        </div>
            
                                        <div class="mt-4 pt-2">
                                            <a href="#" class="btn btn-primary">Shop Now</a>
                                            <a href="#" class="btn btn-soft-primary ms-2">Add to Cart</a>
                                        </div>
                                    </div>
                                </div><!--end col-->
                            </div><!--end row-->
                        </div>

                        <div class="row mt-4">
                            <div class="col-12">
                                <h5 class="mb-0">Related Products:</h5>
                            </div><!--end col-->
                        </div><!--end row-->
        
                        <div class="row">
                            <div class="col-lg-12 mt-4">
                                <div class="slider-range-four">
                                    <div class="tiny-slide">
                                        <div class="card shop-list border-0 overflow-hidden rounded shadow m-1">
                                            <ul class="label list-unstyled mb-0">
                                                <li><a href="javascript:void(0)" class="badge badge-pill badge-success">Featured</a></li>
                                            </ul>
                                            <div class="shop-image position-relative overflow-hidden">
                                                <a href="pharmacy-product-detail.html"><img src="admin/images/pharmacy/shop/thermometer.jpg" class="img-fluid" alt=""></a>
                                                <ul class="list-unstyled shop-icons">
                                                    <li><a href="#" class="btn btn-icon btn-pills btn-soft-danger"><i data-feather="heart" class="icons"></i></a></li>
                                                    <li class="mt-2"><a href="#" class="btn btn-icon btn-pills btn-soft-primary"><i data-feather="eye" class="icons"></i></a></li>
                                                    <li class="mt-2"><a href="#" class="btn btn-icon btn-pills btn-soft-warning"><i data-feather="shopping-cart" class="icons"></i></a></li>
                                                </ul>                                
                
                                                <div class="qty-icons">
                                                    <button onclick="this.parentNode.querySelector('input[type=number]').stepDown()" class="btn btn-pills btn-icon btn-primary minus">-</button>
                                                    <input min="0" name="quantity" value="0" type="number" class="btn btn-pills btn-icon btn-primary qty-btn quantity">
                                                    <button onclick="this.parentNode.querySelector('input[type=number]').stepUp()" class="btn btn-pills btn-icon btn-primary plus">+</button>
                                                </div>
                                            </div>
                                            <div class="card-body content pt-4 border-top">
                                                <a href="pharmacy-product-detail.html" class="text-dark product-name h6">Thermometer</a>
                                                <div class="d-flex justify-content-between mt-1">
                                                    <h6 class="text-muted small font-italic mb-0 mt-1">$16.00 </h6>
                                                    <ul class="list-unstyled text-warning mb-0">
                                                        <li class="list-inline-item"><i class="mdi mdi-star"></i></li>
                                                        <li class="list-inline-item"><i class="mdi mdi-star"></i></li>
                                                        <li class="list-inline-item"><i class="mdi mdi-star"></i></li>
                                                        <li class="list-inline-item"><i class="mdi mdi-star"></i></li>
                                                        <li class="list-inline-item"><i class="mdi mdi-star"></i></li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div><!--end col-->
                                        
                                    <div class="tiny-slide">
                                        <div class="card shop-list border-0 overflow-hidden rounded shadow m-1">
                                            <div class="shop-image position-relative overflow-hidden">
                                                <a href="pharmacy-product-detail.html"><img src="admin/images/pharmacy/shop/stethoscope.jpg" class="img-fluid" alt=""></a>
                                                <ul class="list-unstyled shop-icons">
                                                    <li><a href="#" class="btn btn-icon btn-pills btn-soft-danger"><i data-feather="heart" class="icons"></i></a></li>
                                                    <li class="mt-2"><a href="#" class="btn btn-icon btn-pills btn-soft-primary"><i data-feather="eye" class="icons"></i></a></li>
                                                    <li class="mt-2"><a href="#" class="btn btn-icon btn-pills btn-soft-warning"><i data-feather="shopping-cart" class="icons"></i></a></li>
                                                </ul>                                
                
                                                <div class="qty-icons">
                                                    <button onclick="this.parentNode.querySelector('input[type=number]').stepDown()" class="btn btn-pills btn-icon btn-primary minus">-</button>
                                                    <input min="0" name="quantity" value="0" type="number" class="btn btn-pills btn-icon btn-primary qty-btn quantity">
                                                    <button onclick="this.parentNode.querySelector('input[type=number]').stepUp()" class="btn btn-pills btn-icon btn-primary plus">+</button>
                                                </div>
                                            </div>
                                            <div class="card-body content pt-4 border-top">
                                                <a href="pharmacy-product-detail.html" class="text-dark product-name h6">Stethoscope</a>
                                                <div class="d-flex justify-content-between mt-1">
                                                    <h6 class="text-muted small font-italic mb-0 mt-1">$16.00 </h6>
                                                    <ul class="list-unstyled text-warning mb-0">
                                                        <li class="list-inline-item"><i class="mdi mdi-star"></i></li>
                                                        <li class="list-inline-item"><i class="mdi mdi-star"></i></li>
                                                        <li class="list-inline-item"><i class="mdi mdi-star"></i></li>
                                                        <li class="list-inline-item"><i class="mdi mdi-star"></i></li>
                                                        <li class="list-inline-item"><i class="mdi mdi-star"></i></li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div><!--end col-->
                                    
                                    <div class="tiny-slide">
                                        <div class="card shop-list border-0 overflow-hidden rounded shadow m-1">
                                            <div class="shop-image position-relative overflow-hidden">
                                                <a href="pharmacy-product-detail.html"><img src="admin/images/pharmacy/shop/pulse-oximeter.jpg" class="img-fluid" alt=""></a>
                                                <ul class="list-unstyled shop-icons">
                                                    <li><a href="#" class="btn btn-icon btn-pills btn-soft-danger"><i data-feather="heart" class="icons"></i></a></li>
                                                    <li class="mt-2"><a href="#" class="btn btn-icon btn-pills btn-soft-primary"><i data-feather="eye" class="icons"></i></a></li>
                                                    <li class="mt-2"><a href="#" class="btn btn-icon btn-pills btn-soft-warning"><i data-feather="shopping-cart" class="icons"></i></a></li>
                                                </ul>                                
                
                                                <div class="qty-icons">
                                                    <button onclick="this.parentNode.querySelector('input[type=number]').stepDown()" class="btn btn-pills btn-icon btn-primary minus">-</button>
                                                    <input min="0" name="quantity" value="0" type="number" class="btn btn-pills btn-icon btn-primary qty-btn quantity">
                                                    <button onclick="this.parentNode.querySelector('input[type=number]').stepUp()" class="btn btn-pills btn-icon btn-primary plus">+</button>
                                                </div>
                                            </div>
                                            <div class="card-body content pt-4 border-top">
                                                <a href="pharmacy-product-detail.html" class="text-dark product-name h6">Pulse oximeter</a>
                                                <div class="d-flex justify-content-between mt-1">
                                                    <h6 class="text-muted small font-italic mb-0 mt-1">$16.00 </h6>
                                                    <ul class="list-unstyled text-warning mb-0">
                                                        <li class="list-inline-item"><i class="mdi mdi-star"></i></li>
                                                        <li class="list-inline-item"><i class="mdi mdi-star"></i></li>
                                                        <li class="list-inline-item"><i class="mdi mdi-star"></i></li>
                                                        <li class="list-inline-item"><i class="mdi mdi-star"></i></li>
                                                        <li class="list-inline-item"><i class="mdi mdi-star"></i></li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div><!--end col-->
                                    
                                    <div class="tiny-slide">
                                        <div class="card shop-list border-0 overflow-hidden rounded shadow m-1">
                                            <div class="shop-image position-relative overflow-hidden">
                                                <a href="pharmacy-product-detail.html"><img src="admin/images/pharmacy/shop/medicine.jpg" class="img-fluid" alt=""></a>
                                                <ul class="list-unstyled shop-icons">
                                                    <li><a href="#" class="btn btn-icon btn-pills btn-soft-danger"><i data-feather="heart" class="icons"></i></a></li>
                                                    <li class="mt-2"><a href="#" class="btn btn-icon btn-pills btn-soft-primary"><i data-feather="eye" class="icons"></i></a></li>
                                                    <li class="mt-2"><a href="#" class="btn btn-icon btn-pills btn-soft-warning"><i data-feather="shopping-cart" class="icons"></i></a></li>
                                                </ul>                                
                
                                                <div class="qty-icons">
                                                    <button onclick="this.parentNode.querySelector('input[type=number]').stepDown()" class="btn btn-pills btn-icon btn-primary minus">-</button>
                                                    <input min="0" name="quantity" value="0" type="number" class="btn btn-pills btn-icon btn-primary qty-btn quantity">
                                                    <button onclick="this.parentNode.querySelector('input[type=number]').stepUp()" class="btn btn-pills btn-icon btn-primary plus">+</button>
                                                </div>
                                            </div>
                                            <div class="card-body content pt-4 border-top">
                                                <a href="pharmacy-product-detail.html" class="text-dark product-name h6">Medicine pills</a>
                                                <div class="d-flex justify-content-between mt-1">
                                                    <h6 class="text-muted small font-italic mb-0 mt-1">$16.00 </h6>
                                                    <ul class="list-unstyled text-warning mb-0">
                                                        <li class="list-inline-item"><i class="mdi mdi-star"></i></li>
                                                        <li class="list-inline-item"><i class="mdi mdi-star"></i></li>
                                                        <li class="list-inline-item"><i class="mdi mdi-star"></i></li>
                                                        <li class="list-inline-item"><i class="mdi mdi-star"></i></li>
                                                        <li class="list-inline-item"><i class="mdi mdi-star"></i></li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div><!--end col-->
                                    
                                    <div class="tiny-slide">
                                        <div class="card shop-list border-0 overflow-hidden rounded shadow m-1">
                                            <div class="shop-image position-relative overflow-hidden">
                                                <a href="pharmacy-product-detail.html"><img src="admin/images/pharmacy/shop/smoking-habit.jpg" class="img-fluid" alt=""></a>
                                                <ul class="list-unstyled shop-icons">
                                                    <li><a href="#" class="btn btn-icon btn-pills btn-soft-danger"><i data-feather="heart" class="icons"></i></a></li>
                                                    <li class="mt-2"><a href="#" class="btn btn-icon btn-pills btn-soft-primary"><i data-feather="eye" class="icons"></i></a></li>
                                                    <li class="mt-2"><a href="#" class="btn btn-icon btn-pills btn-soft-warning"><i data-feather="shopping-cart" class="icons"></i></a></li>
                                                </ul>                                
                
                                                <div class="qty-icons">
                                                    <button onclick="this.parentNode.querySelector('input[type=number]').stepDown()" class="btn btn-pills btn-icon btn-primary minus">-</button>
                                                    <input min="0" name="quantity" value="0" type="number" class="btn btn-pills btn-icon btn-primary qty-btn quantity">
                                                    <button onclick="this.parentNode.querySelector('input[type=number]').stepUp()" class="btn btn-pills btn-icon btn-primary plus">+</button>
                                                </div>
                                            </div>
                                            <div class="card-body content pt-4 border-top">
                                                <a href="pharmacy-product-detail.html" class="text-dark product-name h6">Smokill smoking habit</a>
                                                <div class="d-flex justify-content-between mt-1">
                                                    <h6 class="text-muted small font-italic mb-0 mt-1">$16.00 </h6>
                                                    <ul class="list-unstyled text-warning mb-0">
                                                        <li class="list-inline-item"><i class="mdi mdi-star"></i></li>
                                                        <li class="list-inline-item"><i class="mdi mdi-star"></i></li>
                                                        <li class="list-inline-item"><i class="mdi mdi-star"></i></li>
                                                        <li class="list-inline-item"><i class="mdi mdi-star"></i></li>
                                                        <li class="list-inline-item"><i class="mdi mdi-star"></i></li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div><!--end col-->
                                    
                                    <div class="tiny-slide">
                                        <div class="card shop-list border-0 overflow-hidden rounded shadow m-1">
                                            <div class="shop-image position-relative overflow-hidden">
                                                <a href="pharmacy-product-detail.html"><img src="admin/images/pharmacy/shop/sanitizer.jpg" class="img-fluid" alt=""></a>
                                                <ul class="list-unstyled shop-icons">
                                                    <li><a href="#" class="btn btn-icon btn-pills btn-soft-danger"><i data-feather="heart" class="icons"></i></a></li>
                                                    <li class="mt-2"><a href="#" class="btn btn-icon btn-pills btn-soft-primary"><i data-feather="eye" class="icons"></i></a></li>
                                                    <li class="mt-2"><a href="#" class="btn btn-icon btn-pills btn-soft-warning"><i data-feather="shopping-cart" class="icons"></i></a></li>
                                                </ul>                                
                
                                                <div class="qty-icons">
                                                    <button onclick="this.parentNode.querySelector('input[type=number]').stepDown()" class="btn btn-pills btn-icon btn-primary minus">-</button>
                                                    <input min="0" name="quantity" value="0" type="number" class="btn btn-pills btn-icon btn-primary qty-btn quantity">
                                                    <button onclick="this.parentNode.querySelector('input[type=number]').stepUp()" class="btn btn-pills btn-icon btn-primary plus">+</button>
                                                </div>
                                            </div>
                                            <div class="card-body content pt-4 border-top">
                                                <a href="pharmacy-product-detail.html" class="text-dark product-name h6">Sanitizer</a>
                                                <div class="d-flex justify-content-between mt-1">
                                                    <h6 class="text-muted small font-italic mb-0 mt-1">$16.00 </h6>
                                                    <ul class="list-unstyled text-warning mb-0">
                                                        <li class="list-inline-item"><i class="mdi mdi-star"></i></li>
                                                        <li class="list-inline-item"><i class="mdi mdi-star"></i></li>
                                                        <li class="list-inline-item"><i class="mdi mdi-star"></i></li>
                                                        <li class="list-inline-item"><i class="mdi mdi-star"></i></li>
                                                        <li class="list-inline-item"><i class="mdi mdi-star"></i></li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div><!--end col-->
                                    
                                    <div class="tiny-slide">
                                        <div class="card shop-list border-0 overflow-hidden rounded shadow m-1">
                                            <div class="shop-image position-relative overflow-hidden">
                                                <a href="pharmacy-product-detail.html"><img src="admin/images/pharmacy/shop/nicotex.jpg" class="img-fluid" alt=""></a>
                                                <ul class="list-unstyled shop-icons">
                                                    <li><a href="#" class="btn btn-icon btn-pills btn-soft-danger"><i data-feather="heart" class="icons"></i></a></li>
                                                    <li class="mt-2"><a href="#" class="btn btn-icon btn-pills btn-soft-primary"><i data-feather="eye" class="icons"></i></a></li>
                                                    <li class="mt-2"><a href="#" class="btn btn-icon btn-pills btn-soft-warning"><i data-feather="shopping-cart" class="icons"></i></a></li>
                                                </ul>                                
                
                                                <div class="qty-icons">
                                                    <button onclick="this.parentNode.querySelector('input[type=number]').stepDown()" class="btn btn-pills btn-icon btn-primary minus">-</button>
                                                    <input min="0" name="quantity" value="0" type="number" class="btn btn-pills btn-icon btn-primary qty-btn quantity">
                                                    <button onclick="this.parentNode.querySelector('input[type=number]').stepUp()" class="btn btn-pills btn-icon btn-primary plus">+</button>
                                                </div>
                                            </div>
                                            <div class="card-body content pt-4 border-top">
                                                <a href="pharmacy-product-detail.html" class="text-dark product-name h6">Nicotex</a>
                                                <div class="d-flex justify-content-between mt-1">
                                                    <h6 class="text-muted small font-italic mb-0 mt-1">$16.00 </h6>
                                                    <ul class="list-unstyled text-warning mb-0">
                                                        <li class="list-inline-item"><i class="mdi mdi-star"></i></li>
                                                        <li class="list-inline-item"><i class="mdi mdi-star"></i></li>
                                                        <li class="list-inline-item"><i class="mdi mdi-star"></i></li>
                                                        <li class="list-inline-item"><i class="mdi mdi-star"></i></li>
                                                        <li class="list-inline-item"><i class="mdi mdi-star"></i></li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div><!--end col-->
                                    
                                    <div class="tiny-slide">
                                        <div class="card shop-list border-0 overflow-hidden rounded shadow m-1">
                                            <div class="shop-image position-relative overflow-hidden">
                                                <a href="pharmacy-product-detail.html"><img src="admin/images/pharmacy/shop/medigrip.jpg" class="img-fluid" alt=""></a>
                                                <ul class="list-unstyled shop-icons">
                                                    <li><a href="#" class="btn btn-icon btn-pills btn-soft-danger"><i data-feather="heart" class="icons"></i></a></li>
                                                    <li class="mt-2"><a href="#" class="btn btn-icon btn-pills btn-soft-primary"><i data-feather="eye" class="icons"></i></a></li>
                                                    <li class="mt-2"><a href="#" class="btn btn-icon btn-pills btn-soft-warning"><i data-feather="shopping-cart" class="icons"></i></a></li>
                                                </ul>                                
                
                                                <div class="qty-icons">
                                                    <button onclick="this.parentNode.querySelector('input[type=number]').stepDown()" class="btn btn-pills btn-icon btn-primary minus">-</button>
                                                    <input min="0" name="quantity" value="0" type="number" class="btn btn-pills btn-icon btn-primary qty-btn quantity">
                                                    <button onclick="this.parentNode.querySelector('input[type=number]').stepUp()" class="btn btn-pills btn-icon btn-primary plus">+</button>
                                                </div>
                                            </div>
                                            <div class="card-body content pt-4 border-top">
                                                <a href="pharmacy-product-detail.html" class="text-dark product-name h6">Medigrip</a>
                                                <div class="d-flex justify-content-between mt-1">
                                                    <h6 class="text-muted small font-italic mb-0 mt-1">$16.00 </h6>
                                                    <ul class="list-unstyled text-warning mb-0">
                                                        <li class="list-inline-item"><i class="mdi mdi-star"></i></li>
                                                        <li class="list-inline-item"><i class="mdi mdi-star"></i></li>
                                                        <li class="list-inline-item"><i class="mdi mdi-star"></i></li>
                                                        <li class="list-inline-item"><i class="mdi mdi-star"></i></li>
                                                        <li class="list-inline-item"><i class="mdi mdi-star"></i></li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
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
        <script src="admin/js/jquery-3.5.1.min.js"></script>
        <script src="admin/js/bootstrap.bundle.min.js"></script>
        <!-- simplebar -->
        <script src="admin/js/simplebar.min.js"></script>
        <!-- SLIDER -->
        <script src="admin/js/tiny-slider.js "></script>
        <script src="admin/js/tiny-slider-init.js "></script>
        <script src="admin/js/slick.min.js"></script>
        <script src="admin/js/slick.init.js"></script>
        <!-- Icons -->
        <script src="admin/js/feather.min.js"></script>
        <!-- Main Js -->
        <script src="admin/js/app-admin.js"></script>
        
    </body>

</html>