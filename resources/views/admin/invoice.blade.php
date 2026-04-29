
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
                        <div class="d-md-flex justify-content-between d-print-none">
                            <h5 class="mb-0">Invoice</h5>

                            <nav aria-label="breadcrumb" class="d-inline-block mt-4 mt-sm-0">
                                <ul class="breadcrumb bg-transparent rounded mb-0 p-0">
                                    <li class="breadcrumb-item"><a href="index.html">Doctris</a></li>
                                    <li class="breadcrumb-item"><a href="invoice-list.html">Invoice List</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Invoice</li>
                                </ul>
                            </nav>
                        </div>
                        
                        <div class="row mt-4 justify-content-center">
                            <div class="col-lg-7">
                                <div class="card bg-white border-0 rounded shadow px-4 py-5">
                                    <div class="row mb-4">
                                        <div class="col-lg-8 col-md-6">
                                            <img src="admin/images/logo-dark.png" height="24" alt="">
                                            <h6 class="mt-4">Address :</h6>
                                            <small class="text-muted mb-0">1419 Riverwood Drive, <br>Redding, CA 96001</small>
                                        </div><!--end col-->
            
                                        <div class="col-lg-4 col-md-6 mt-4 mt-sm-0 pt-2 pt-sm-0">
                                            <ul class="list-unstyled">
                                                <li class="d-flex">
                                                    <small class="mb-0 text-muted">Invoice no. : </small>
                                                    <small class="mb-0 text-dark">&nbsp;&nbsp;#54638990jnn</small>
                                                </li>
                                                <li class="d-flex mt-2">
                                                    <small class="mb-0 text-muted">Email : </small>
                                                    <small class="mb-0">&nbsp;&nbsp;<a href="mailto:contact@example.com" class="text-dark">info@doctris.com</a></small>
                                                </li>
                                                <li class="d-flex mt-2">
                                                    <small class="mb-0 text-muted">Phone : </small>
                                                    <small class="mb-0">&nbsp;&nbsp;<a href="tel:+152534-468-854" class="text-dark">(+12) 1546-456-856</a></small>
                                                </li>
                                                <li class="d-flex mt-2">
                                                    <small class="mb-0 text-muted">Website : </small>
                                                    <small class="mb-0">&nbsp;&nbsp;<a href="javascript:void(0)" class="text-dark">www.doctris.com</a></small>
                                                </li>
                                                <li class="d-flex mt-2">
                                                    <small class="mb-0 text-muted">Patient Name : </small>
                                                    <small class="mb-0">&nbsp;&nbsp;Mary Skeens</small>
                                                </li>
                                            </ul>
                                        </div><!--end col-->
                                    </div><!--end row-->
            
                                    <div class="pt-4 border-top">
                                        <div class="row">
                                            <div class="col-lg-8 col-md-6">
                                                <h5 class="text-muted fw-bold">Invoice <span class="badge badge-pill badge-soft-success fw-normal ms-2">Paid</span></h5>
                                                <h6>Surgery (Gynecology)</h6>
                                            </div><!--end col-->
            
                                            <div class="col-lg-4 col-md-6 mt-4 mt-sm-0 pt-2 pt-sm-0">
                                                <ul class="list-unstyled">
                                                    <li class="d-flex mt-2">
                                                        <small class="mb-0 text-muted">Issue Dt. : </small>
                                                        <small class="mb-0 text-dark">&nbsp;&nbsp;25th Sep. 2020</small>
                                                    </li>
            
                                                    <li class="d-flex mt-2">
                                                        <small class="mb-0 text-muted">Due Dt. : </small>
                                                        <small class="mb-0 text-dark">&nbsp;&nbsp;11th Oct. 2020</small>
                                                    </li>
            
                                                    <li class="d-flex mt-2">
                                                        <small class="mb-0 text-muted">Dr. Name : </small>
                                                        <small class="mb-0 text-dark">&nbsp;&nbsp;Dr. Calvin Carlo</small>
                                                    </li>
                                                </ul>
                                            </div><!--end col-->
                                        </div><!--end row-->
                                        
                                        <div class="invoice-table pb-4">
                                            <div class="table-responsive shadow rounded mt-4">
                                                <table class="table table-center invoice-tb mb-0">
                                                    <thead>
                                                        <tr>
                                                            <th scope="col" class="border-bottom text-start" style="min-width: 60px;">No.</th>
                                                            <th scope="col" class="border-bottom text-start" style="min-width: 220px;">Item</th>
                                                            <th scope="col" class="border-bottom text-center" style="min-width: 60px;">Qty</th>
                                                            <th scope="col" class="border-bottom" style="min-width: 130px;">Rate</th>
                                                            <th scope="col" class="border-bottom" style="min-width: 130px;">Total</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <th scope="row" class="text-start">1</th>
                                                            <td class="text-start">Hospital Charges</td>
                                                            <td class="text-center">1</td>
                                                            <td>$ 125</td>
                                                            <td>$ 125</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row" class="text-start">2</th>
                                                            <td class="text-start">Medicine</td>
                                                            <td class="text-center">1</td>
                                                            <td>$ 245</td>
                                                            <td>$ 245</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row" class="text-start">3</th>
                                                            <td class="text-start">Special Visit Fee(Doctor)</td>
                                                            <td class="text-center">1</td>
                                                            <td>$ 150</td>
                                                            <td>$ 150</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
            
                                            <div class="row">
                                                <div class="col-lg-4 col-md-5 ms-auto">
                                                    <ul class="list-unstyled h6 fw-normal mt-4 mb-0 ms-md-5 ms-lg-4">
                                                        <li class="text-muted d-flex justify-content-between">Subtotal :<span>$ 520</span></li>
                                                        <li class="text-muted d-flex justify-content-between">Taxes :<span> 0</span></li>
                                                        <li class="d-flex justify-content-between">Total :<span>$ 520</span></li>
                                                    </ul>
                                                </div><!--end col-->
                                            </div><!--end row-->
                                        </div>
            
                                        <div class="border-top pt-4">
                                            <div class="row">
                                                <div class="col-sm-6">
                                                    <div class="text-sm-start text-muted text-center">
                                                        <small class="mb-0">Customer Services : <a href="tel:+152534-468-854" class="text-warning">(+12) 1546-456-856</a></small>
                                                    </div>
                                                </div><!--end col-->
            
                                                <div class="col-sm-6">
                                                    <div class="text-sm-end text-muted text-center">
                                                        <small class="mb-0"><a href="javascript:void(0)" class="text-primary">Terms & Conditions</a></small>
                                                    </div>
                                                </div><!--end col-->
                                            </div><!--end row-->
                                        </div>
                                    </div>
                                </div>
        
                                <div class="text-end mt-4">
                                    <a href="javascript:window.print()" class="btn btn-soft-primary d-print-none"><i class="uil uil-print"></i> Print</a>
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