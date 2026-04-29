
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
                            <h5 class="mb-0">Shopcart</h5>

                            <nav aria-label="breadcrumb" class="d-inline-block mt-4 mt-sm-0">
                                <ul class="breadcrumb bg-transparent rounded mb-0 p-0">
                                    <li class="breadcrumb-item"><a href="index.html">Doctris</a></li>
                                    <li class="breadcrumb-item"><a href="shop.html">Shop</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Shopcart</li>
                                </ul>
                            </nav>
                        </div>
                        
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="table-responsive bg-white shadow rounded">
                                    <table class="table table-center table-padding mb-0">
                                        <thead>
                                            <tr>
                                                <th class="border-bottom py-3" style="min-width:20px "></th>
                                                <th class="border-bottom py-3" style="min-width: 300px;">Product</th>
                                                <th class="border-bottom text-center py-3" style="min-width: 160px;">Price</th>
                                                <th class="border-bottom text-center py-3" style="min-width: 260px;">Qty</th>
                                                <th class="border-bottom text-center py-3" style="min-width: 160px;">Total</th>
                                            </tr>
                                        </thead>
        
                                        <tbody>
                                            <tr>
                                                <td class="h6"><a href="#" class="text-danger">X</a></td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <img src="admin/images/pharmacy/shop/ashwagandha.jpg" class="img-fluid avatar avatar-small rounded shadow" style="height:auto;" alt="">
                                                        <h6 class="mb-0 ms-3">Ashwagandha Churna</h6>
                                                    </div>
                                                </td>
                                                <td class="text-center">$ 255.00</td>
                                                <td class="text-center shop-list">
                                                    <div class="qty-icons">
                                                        <button onclick="this.parentNode.querySelector('input[type=number]').stepDown()" class="btn btn-icon btn-primary minus">-</button>
                                                        <input min="0" name="quantity" value="0" type="number" class="btn btn-icon btn-primary qty-btn quantity">
                                                        <button onclick="this.parentNode.querySelector('input[type=number]').stepUp()" class="btn btn-icon btn-primary plus">+</button>
                                                    </div>
                                                </td>
                                                <td class="text-center font-weight-bold">$510.00</td>
                                            </tr>
        
                                            <tr>
                                                <td class="h6"><a href="#" class="text-danger">X</a></td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <img src="admin/images/pharmacy/shop/diabend.jpg" class="img-fluid avatar avatar-small rounded shadow" style="height:auto;" alt="">
                                                        <h6 class="mb-0 ms-3">Diabend</h6>
                                                    </div>
                                                </td>
                                                <td class="text-center">$ 520.00</td>
                                                <td class="text-center shop-list">
                                                    <div class="qty-icons">
                                                        <button onclick="this.parentNode.querySelector('input[type=number]').stepDown()" class="btn btn-icon btn-primary minus">-</button>
                                                        <input min="0" name="quantity" value="0" type="number" class="btn btn-icon btn-primary qty-btn quantity">
                                                        <button onclick="this.parentNode.querySelector('input[type=number]').stepUp()" class="btn btn-icon btn-primary plus">+</button>
                                                    </div>
                                                </td>
                                                <td class="text-center font-weight-bold">$520.00</td>
                                            </tr>
        
                                            <tr>
                                                <td class="h6"><a href="#" class="text-danger">X</a></td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <img src="admin/images/pharmacy/shop/facewash.jpg" class="img-fluid avatar avatar-small rounded shadow" style="height:auto;" alt="">
                                                        <h6 class="mb-0 ms-3">Facewash</h6>
                                                    </div>
                                                </td>
                                                <td class="text-center">$ 160.00</td>
                                                <td class="text-center shop-list">
                                                    <div class="qty-icons">
                                                        <button onclick="this.parentNode.querySelector('input[type=number]').stepDown()" class="btn btn-icon btn-primary minus">-</button>
                                                        <input min="0" name="quantity" value="0" type="number" class="btn btn-icon btn-primary qty-btn quantity">
                                                        <button onclick="this.parentNode.querySelector('input[type=number]').stepUp()" class="btn btn-icon btn-primary plus">+</button>
                                                    </div>
                                                </td>
                                                <td class="text-center font-weight-bold">$640.00</td>
                                            </tr>
        
                                            <tr>
                                                <td class="h6"><a href="#" class="text-danger">X</a></td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <img src="admin/images/pharmacy/shop/handwash.jpg" class="img-fluid avatar avatar-small rounded shadow" style="height:auto;" alt="">
                                                        <h6 class="mb-0 ms-3">Dettol handwash</h6>
                                                    </div>
                                                </td>
                                                <td class="text-center">$ 260.00</td>
                                                <td class="text-center shop-list">
                                                    <div class="qty-icons">
                                                        <button onclick="this.parentNode.querySelector('input[type=number]').stepDown()" class="btn btn-icon btn-primary minus">-</button>
                                                        <input min="0" name="quantity" value="0" type="number" class="btn btn-icon btn-primary qty-btn quantity">
                                                        <button onclick="this.parentNode.querySelector('input[type=number]').stepUp()" class="btn btn-icon btn-primary plus">+</button>
                                                    </div>
                                                </td>
                                                <td class="text-center font-weight-bold">$520.00</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div><!--end col-->
                        </div><!--end row-->

                        <div class="row">
                            <div class="col-lg-8 col-md-6 mt-4">
                                <a href="#" class="btn btn-primary">Shop More</a>
                                <a href="#" class="btn btn-soft-primary ms-2">Update Cart</a>
                            </div>
                            <div class="col-lg-4 col-md-6 ms-auto mt-4">
                                <div class="table-responsive bg-white rounded shadow">
                                    <table class="table table-center table-padding mb-0">
                                        <tbody>
                                            <tr>
                                                <td class="h6">Subtotal</td>
                                                <td class="text-center font-weight-bold">$ 2190</td>
                                            </tr>
                                            <tr>
                                                <td class="h6">Taxes</td>
                                                <td class="text-center font-weight-bold">$ 219</td>
                                            </tr>
                                            <tr>
                                                <td class="h6">Total</td>
                                                <td class="text-center font-weight-bold">$ 2409</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="mt-4 text-end">
                                    <a href="#" class="btn btn-primary">Proceed to checkout</a>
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