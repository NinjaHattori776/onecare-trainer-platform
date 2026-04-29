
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
                            <h5 class="mb-0">Checkout</h5>

                            <nav aria-label="breadcrumb" class="d-inline-block mt-4 mt-sm-0">
                                <ul class="breadcrumb bg-transparent rounded mb-0 p-0">
                                    <li class="breadcrumb-item"><a href="index.html">Doctris</a></li>
                                    <li class="breadcrumb-item"><a href="shop.html">Shop</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Checkout</li>
                                </ul>
                            </nav>
                        </div>
                        
                        <div class="row">
                            <div class="col-lg-7 col-md-6 mt-4">
                                <div class="card border-0 rounded shadow p-4">
                                    <h5 class="mb-0">Billing Details :</h5>
        
                                    <form class="mt-4">
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="mb-3">
                                                    <label class="form-label">Your Name <span class="text-danger">*</span></label>
                                                    <input name="name" id="firstname" type="text" class="form-control" placeholder="First Name :">
                                                </div>
                                            </div><!--end col-->
                                            <div class="col-12">
                                                <div class="mb-3">
                                                    <label class="form-label">Last Name <span class="text-danger">*</span></label>
                                                    <input name="name" id="lastname" type="text" class="form-control" placeholder="Last Name :">
                                                </div>
                                            </div><!--end col-->
                                            <div class="col-12">
                                                <div class="mb-3">
                                                    <label class="form-label">Company Name <span class="text-muted">(Optional)</span></label>
                                                    <input name="name" id="companyname" type="text" class="form-control" placeholder="Company Name :">
                                                </div>
                                            </div><!--end col-->
                                            <div class="col-12">
                                                <div class="mb-3">
                                                    <label class="form-label">Street address <span class="text-danger">*</span></label>
                                                    <input type="text" name="address1" id="address1" class="form-control" placeholder="House number and street name :">
                                                </div>
                                            </div><!--end col-->
                                            <div class="col-12">
                                                <div class="mb-3">
                                                    <label class="form-label">Apartment, suite, unit etc. <span class="text-muted">(Optional)</span></label>
                                                    <input type="text" name="address2" id="address2" class="form-control" placeholder="Apartment, suite, unit etc. :">
                                                </div>
                                            </div><!--end col-->
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">Town / City <span class="text-danger">*</span></label>
                                                    <input type="text" name="city" id="city" class="form-control" placeholder="City Name :">
                                                </div>
                                            </div><!--end col-->
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">Postal Code <span class="text-danger">*</span></label>
                                                    <input type="text" name="postcode" id="postcode" class="form-control" placeholder="Zip :">
                                                </div>
                                            </div><!--end col-->
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">State <span class="text-danger">*</span></label>
                                                    <input type="text" name="state" id="state" class="form-control" placeholder="State Name :">
                                                </div>
                                            </div><!--end col-->
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">Country <span class="text-danger">*</span></label>
                                                    <select class="form-control custom-select">
                                                        <option selected="">India</option>
                                                        <option value="AF">Afghanistan</option>
                                                        <option value="AX">&Aring;land Islands</option>
                                                        <option value="AL">Albania</option>
                                                        <option value="DZ">Algeria</option>
                                                        <option value="AS">American Samoa</option>
                                                        <option value="AD">Andorra</option>
                                                        <option value="AO">Angola</option>
                                                        <option value="AI">Anguilla</option>
                                                        <option value="AQ">Antarctica</option>
                                                    </select>
                                                </div>
                                            </div><!--end col-->
                                            <div class="col-12">
                                                <div class="mb-3">
                                                    <label class="form-label">Phone <span class="text-danger">*</span></label>
                                                    <input type="text" name="phone" id="phone" class="form-control" placeholder="State Name :">
                                                </div>
                                            </div><!--end col-->
                                            <div class="col-12">
                                                <div class="mb-3">
                                                    <label class="form-label">Your Email <span class="text-danger">*</span></label>
                                                    <input name="email" id="email" type="email" class="form-control" placeholder="Your email :">
                                                </div> 
                                            </div><!--end col-->
                                        </div><!--end row-->
                                    </form><!--end form-->
                                </div>
        
                                <div class="my-4">
                                    <div class="mb-3 mb-0">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value="" id="create-account">
                                            <label class="form-check-label" for="create-account">Create an account ?</label>
                                        </div>
                                    </div>
                                </div>
        
                                <div class="card border-0 rounded shadow p-4">
                                    <div class="mb-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value="" id="addnewaddress">
                                            <label class="form-check-label" for="addnewaddress">Ship to a different address ?</label>
                                        </div>
                                    </div>
        
                                    <div class="mb-3">
                                        <label class="form-label">Comments</label>
                                        <textarea name="comments" id="comments" rows="4" class="form-control" placeholder="Notes about your order :"></textarea>
                                    </div> 
                                </div>
                            </div><!--end col-->
        
                            <div class="col-lg-5 col-md-6 mt-4">
                                <div class="card border-0 rounded shadow p-4">
                                    <div class="d-flex mb-4 justify-content-between">
                                        <h5>4 Items</h5>
                                        <a href="shop-cart.html" class="text-muted h6">Show Details</a>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-center table-padding mb-0">
                                            <tbody>
                                                <tr>
                                                    <td class="h6 border-0">Subtotal</td>
                                                    <td class="text-end font-weight-bold border-0">$ 2409</td>
                                                </tr>
                                                <tr>
                                                    <td class="h6">Shipping Charge</td>
                                                    <td class="text-end font-weight-bold">$ 0.00</td>
                                                </tr>
                                                <tr class="bg-light">
                                                    <td class="h5 font-weight-bold">Total</td>
                                                    <td class="text-end text-primary h5 font-weight-bold">$ 2409</td>
                                                </tr>
                                            </tbody>
                                        </table>
        
                                        <ul class="list-unstyled mt-4 mb-0">
                                            <li>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="flexRadioDefault" id="bank-transfer" checked>
                                                    <label class="form-check-label h6" for="bank-transfer">Bank Transfer</label>
                                                </div>
                                            </li>
        
                                            <li class="mt-3">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="flexRadioDefault" id="cheque-payment">
                                                    <label class="form-check-label h6" for="cheque-payment">Cheque Payment</label>
                                                </div>
                                            </li>
        
                                            <li class="mt-3">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="flexRadioDefault" id="cash-delivery">
                                                    <label class="form-check-label h6" for="cash-delivery">Cash on Delivery</label>
                                                </div>
                                            </li>
        
                                            <li class="mt-3">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="flexRadioDefault" id="paypal">
                                                    <label class="form-check-label h6" for="paypal">Paypal <a href="https://www.paypal.com/uk/webapps/mpp/paypal-popup" target="_blank" class="ms-2 text-primary">What is paypal?</a></label>
                                                </div>
                                            </li>
                                        </ul>
        
                                        <div class="mt-4 pt-2">
                                            <div class="d-grid">
                                                <a href="#" class="btn btn-primary">Place Order</a>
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
        <script src="admin/js/bootstrap.bundle.min.js"></script>
        <!-- simplebar -->
        <script src="admin/js/simplebar.min.js"></script>
        <!-- Icons -->
        <script src="admin/js/feather.min.js"></script>
        <!-- Main Js -->
        <script src="admin/js/app-admin.js"></script>
        
    </body>

</html>