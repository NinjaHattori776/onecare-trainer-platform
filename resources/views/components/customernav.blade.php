<div>
    <!-- Happiness is not something readymade. It comes from your own actions. - Dalai Lama -->
      <!-- Navbar STart -->
      <header id="topnav" class="defaultscroll sticky">
            <div class="container-fluid">
                <!-- Logo container-->
                <div>
                    <a class="logo" href="/trainer-dashboard">

                        <img src="customer/images/horizontal_black_type.png" height="22"  alt="" width="100%">

                        

                    </a>
                </div>
                <!-- End Logo container-->
                <ul class="dropdowns list-inline mb-0">
                    <li class="list-inline-item mb-0">
                        <div class="dropdown dropdown-primary">
                            <button type="button" class="btn btn-icon btn-pills btn-primary dropdown-toggle p-0" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="mdi mdi-magnify icons"></i></button>
                            <div class="dropdown-menu dd-menu dropdown-menu-end bg-white shadow rounded border-0 mt-3 py-0" style="width: 200px;">
                                <form>
                                    <input type="text" id="text" name="name" class="form-control border bg-white" placeholder="Search...">
                                </form>
                            </div>
                        </div>
                    </li>

                    <li class="list-inline-item mb-0 ms-1">
                        <div class="dropdown dropdown-primary">
                            <button type="button" class="btn btn-pills btn-soft-primary dropdown-toggle p-0" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><img src="customer/images/doctors/01.jpg" class="avatar avatar-ex-small rounded-circle" alt=""></button>
                            <div class="dropdown-menu dd-menu dropdown-menu-end bg-white shadow border-0 mt-3 py-3" style="min-width: 200px;">
                                <a class="dropdown-item d-flex align-items-center text-dark" href="/trainer-profile">
                                    <img src="customer/images/doctors/01.jpg" class="avatar avatar-md-sm rounded-circle border shadow" alt="">
                                    <div class="flex-1 ms-2">
                                        <span class="d-block mb-1">Calvin Carlo</span>
                                    </div>
                                </a>
                                <a class="dropdown-item text-dark" href="/trainer-dashboard"><span class="mb-0 d-inline-block me-1"><i class="uil uil-dashboard align-middle h6"></i></span> Dashboard</a>
                                <a class="dropdown-item text-dark" href="/trainer-profile-setting"><span class="mb-0 d-inline-block me-1"><i class="uil uil-setting align-middle h6"></i></span> Profile Settings</a>
                                <div class="dropdown-divider border-top"></div>
                                <a class="dropdown-item text-dark" href="/login"><span class="mb-0 d-inline-block me-1"><i class="uil uil-sign-out-alt align-middle h6"></i></span> Logout</a>
                            </div>
                        </div>
                    </li>
                </ul>
                <div class="menu-extras">
                    <div class="menu-item">
                        <!-- Mobile menu toggle-->
                        <a class="navbar-toggle" id="isToggle" onclick="toggleMenu()">
                            <div class="lines">
                                <span></span>
                                <span></span>
                                <span></span>
                            </div>
                        </a>
                        <!-- End mobile menu toggle-->
                    </div>
                </div>
        
                <div id="navigation">
                    <!-- Navigation Menu-->   
                    <ul class="navigation-menu nav-left">
                    <li class="has-submenu parent-menu-item">
                            <a href="javascript:void(0)">Customer</a><span class="menu-arrow"></span>
                            <ul class="submenu">
                                <li><a href="/customer-dashboard" class="sub-menu-item">Dashboard</a></li>
                                <li><a href="/customer-profile" class="sub-menu-item">Profile</a></li>
                                <li><a href="index-three.html" class="sub-menu-item">Booking</a></li>
                                <li><a href="/customer-invoice" class="sub-menu-item">Invoice</a></li>

                            </ul>
                        </li>
                        <!-- home section remove -->
                        <!-- <li class="has-submenu parent-menu-item">
                            <a href="javascript:void(0)">Home</a><span class="menu-arrow"></span>
                            <ul class="submenu">
                                <li><a href="index.html" class="sub-menu-item">Index One</a></li>
                                <li><a href="index-two.html" class="sub-menu-item">Index Two</a></li>
                                <li><a href="index-three.html" class="sub-menu-item">Index Three</a></li>
                            </ul>
                        </li> -->


                        <!-- <li class="has-submenu parent-parent-menu-item">

                        <li class="has-submenu parent-parent-menu-item">

                        <li class="has-submenu parent-parent-menu-item">

                            <a href="javascript:void(0)">Trainers</a><span class="menu-arrow"></span>
                            <ul class="submenu">
                               
                                        <li><a href="/trainer-dashboard" class="sub-menu-item">Dashboard</a></li>
                                        <li><a href="/trainer-appointment" class="sub-menu-item">Booking</a></li>
                                        <li><a href="/customer-list" class="sub-menu-item">customer list</a></li>
                                        <li><a href="doctor-schedule.html" class="sub-menu-item">Schedule Timing</a></li>
                                        <li><a href="/invoices" class="sub-menu-item">Invoices</a></li>
                                        <li><a href="/customer-review" class="sub-menu-item">Reviews</a></li>

                                        message remove 
                                         <li><a href="doctor-messages.html" class="sub-menu-item">Messages</a></li>
                                       

                                        <!-- message remove -->
                                        <!-- <li><a href="doctor-messages.html" class="sub-menu-item">Messages</a></li>
                                         -->


                                        <!-- message remove -->
                                        <!-- <li><a href="doctor-messages.html" class="sub-menu-item">Messages</a></li>
                                         -->
                                        <!-- <li><a href="/trainer-profile" class="sub-menu-item">Profile</a></li>
                                        <li><a href="/trainer-profile-setting" class="sub-menu-item">Profile Settings</a></li>
                                        <li><a href="/trainer-chat" class="sub-menu-item">Chat</a></li>
                                        <li><a href="/login" class="sub-menu-item">Login</a></li>
                                        <li><a href="/signup" class="sub-menu-item">Sign Up</a></li>
                                        <li><a href="/forgot-password" class="sub-menu-item">Forgot Password</a></li>
                                    </ul> -->
                                    
                                


                            
                     

                            <!-- <a href="javascript:void(0)">Customer</a><span class="menu-arrow"></span>


                            <!-- <a href="javascript:void(0)">Customer</a><span class="menu-arrow"></span>

                            <ul class="submenu">
                                <li><a href="patient-dashboard.html" class="sub-menu-item">Dashboard</a></li>
                                 <li><a href="patient-profile.html" class="sub-menu-item">Profile</a></li>
                                <li><a href="booking-appointment.html" class="sub-menu-item">Book Appointment</a></li>
                                <li><a href="patient-invoice.html" class="sub-menu-item">Invoice</a></li> 

                            </ul> 
                        </li>

                       
                        <li><a href="/index" class="sub-menu-item" target="_blank">Admin</a></li> -->

                            </ul>
                        </li>

                       

                    </ul><!--end navigation menu-->
                </div><!--end navigation-->
            </div><!--end container-->
        </header><!--end header-->
        <!-- Navbar End -->
</div>