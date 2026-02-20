<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- OG Meta Tags to improve the way the post looks when you share the page on LinkedIn, Facebook, Google+ -->
    <meta property="og:site_name" content="" /> <!-- website name -->
    <meta property="og:site" content="" /> <!-- website link -->
    <meta property="og:title" content=""/> <!-- title shown in the actual shared post -->
    <meta property="og:description" content="" /> <!-- description shown in the actual shared post -->
    <meta property="og:image" content="" /> <!-- image link, make sure it's jpg -->
    <meta property="og:url" content="" /> <!-- where do you want your post to link to -->
    <meta property="og:type" content="article" />

    <!-- Website Title -->
    <title>VBS</title>
    
    <!-- Styles -->
    <link href="https://fonts.googleapis.com/css?family=Raleway:400,400i,600,700,700i&amp;subset=latin-ext" rel="stylesheet">
    <link href="css/bootstrap.css" rel="stylesheet">
    <link href="css/fontawesome-all.css" rel="stylesheet">
    <link href="css/swiper.css" rel="stylesheet">
    <link href="css/magnific-popup.css" rel="stylesheet">
    <link href="css/styles.css" rel="stylesheet">
    
    <!-- Favicon  -->
    <link rel="icon" href="images/favicon.png">
</head>
<body data-spy="scroll" data-target=".fixed-top">
    
    <!-- Preloader -->
    <div class="spinner-wrapper">
        <div class="spinner">
            <div class="bounce1"></div>
            <div class="bounce2"></div>
            <div class="bounce3"></div>
        </div>
    </div>
    <!-- end of preloader -->
    

     <!-- Navigation -->
     <nav class="navbar navbar-expand-lg navbar-dark navbar-custom fixed-top">
        <!-- Text Logo - Use this if you don't have a graphic logo -->
        <!-- <a class="navbar-brand logo-text page-scroll" href="index.html">Evolo</a> -->

        <!-- Image Logo -->
        <a class="navbar-brand logo-image" href="/home"><img src="images/logo.png" alt="alternative" style="width: 210px;height: 160px;"></a>
        
        <!-- Mobile Menu Toggle Button -->
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarsExampleDefault" aria-controls="navbarsExampleDefault" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-awesome fas fa-bars"></span>
            <span class="navbar-toggler-awesome fas fa-times"></span>
        </button>
        <!-- end of mobile menu toggle button -->

        <div class="collapse navbar-collapse" id="navbarsExampleDefault" style="margin-left: -120px;">
        <ul class="navbar-nav ml-auto" >
                <li class="nav-item" >
                    <a class="nav-link page-scroll" href="/home" >Home </a>
                </li>
                
                <!-- Dropdown user Menu -->          
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle page-scroll" href="#about" id="navbarDropdown"  role="button" aria-haspopup="true" aria-expanded="false" >Trip Bookings</a>
                    <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                        <a class="dropdown-item" href="ViewTripRequests.view"><span class="item-text">Trip Requests</span></a>

                        <div class="dropdown-items-divide-hr"></div>
                        <a class="dropdown-item" href="ApprovedTripRequests.view"><span class="item-text">Approved Trips</span></a>
                        <div class="dropdown-items-divide-hr"></div>
                        <a class="dropdown-item" href="RejectedTripRequests.view"><span class="item-text">Rejected Trips</span></a>
                    </div>
                </li>
                <!-- end of dropdown menu -->

               <!-- Dropdown user Menu -->          
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle page-scroll" style="color: orange;" href="#about" id="navbarDropdown" role="button" aria-haspopup="true" aria-expanded="false">System Users</a>
                    <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                        <a class="dropdown-item" href="users.create"><span class="item-text">Create Supervisor</span></a>
                        <div class="dropdown-items-divide-hr"></div>
                        <a class="dropdown-item" href="ManageUser.manageUser"><span class="item-text">Manage Supervisors</span></a>
                    </div>
                </li>
                <!-- end of dropdown menu -->

                <!-- Dropdown department Menu -->          
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle page-scroll" href="#about" id="navbarDropdown" role="button" aria-haspopup="true" aria-expanded="false">Departments</a>
                    <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                        <a class="dropdown-item" href="AddDepartment.view"><span class="item-text">Create department</span></a>
                        <div class="dropdown-items-divide-hr"></div>
                        <a class="dropdown-item" href="ManageDepartments.view"><span class="item-text">Manage departments</span></a>
                    </div>
                </li>
                <!-- end of dropdown menu -->

                <!-- Dropdown supplier Menu -->          
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle page-scroll" href="#about" id="navbarDropdown" role="button" aria-haspopup="true" aria-expanded="false">Vehicles</a>
                    <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                        <a class="dropdown-item" href="AddVehicle.view"><span class="item-text">Create Vehicle</span></a>
                        <div class="dropdown-items-divide-hr"></div>
                        <a class="dropdown-item" href="ManageVehicles.view"><span class="item-text">Manage Vehicles</span></a>
                        <div class="dropdown-items-divide-hr"></div>
                        <a class="dropdown-item" href="ViewVehicleBookings.view"><span class="item-text">Vehicle Bookings</span></a>
                    </div>
                </li>
                <!-- end of dropdown menu -->

                <li class="nav-item" >
                    <a class="nav-link page-scroll" href="/Enqueries.view" >Enqueries </a>
                </li>

               

                <li class="nav-item">
                    <a class="nav-link page-scroll" class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();"><i class="fa fa-power-off"></i></a>
                     <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                        @csrf
                                    </form>
                </li>
            </ul>
          
        </div>
    </nav> <!-- end of navbar -->
    <!-- end of navigation -->


    <!-- Header -->
    <header id="header" class="header">
        <div class="header-content">
            <div class="container">

                 @if($message = Session::get('success'))
                    <div class="alert alert-success" role="alert">
                        <div class="alert alert-success" role="alert">
                        <center><img src="images/mark.png" alt="gallery img" style="border-radius: 6px;width: 120px;height: 120px;"></center><br>
                        <center><p>{{$message}}</p></center>
                    </div>
                
                    @endif
                     @if($message = Session::get('danger'))
                    <div class="alert alert-success" role="alert">
                        <div class="alert alert-success" role="alert">
                        <center><img src="images/error.png" alt="gallery img" style="border-radius: 6px;width: 120px;height: 120px;"></center><br>
                        <center><p>{{$message}}</p></center>
                    </div>
                
                    @endif
                <div class="row">
                    <div class="col-lg-6">
                        <div class="text-container">
                            <h1><span class="turquoise">Create Supervisor</span> </h1>
                            <p class="p-large">Fill in all the fields below to create staff member record</p>
                           
                        </div> <!-- end of text-container -->

                          <!-- Actually form being used -->
                    <!-- Actually form being used -->
                     <form method="POST" action="{{ route('users.store') }}" style="border-radius: 20px;" enctype="multipart/form-data">
                                 @csrf
                                <div class="row">

                                     <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12"><small>First Name</small>
                                        <input class="form-control"  type="text" name="f_name" required>
                                    </div>

                                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12"><small>Last Name</small>
                                        <input class="form-control"  type="text" name="l_name" required>
                                    </div>

                                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12"><small>Email</small>
                                        <input class="form-control"  type="email" name="email" required>
                                    </div>

                                     <input class="form-control"  type="hidden" name="user_role" value="supervisor">

                                   

                                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12"><small>Gender</small>
                                        <select class="form-control" id="rselect" name="gender" required>
                                    <option class="select-option" value="" disabled selected>-- Select Gender --</option>
                                    <option class="select-option" value="male">Male </option>
                                    <option class="select-option" value="female">Female</option>
                                    <option class="select-option" value="other">Other</option>
                                    
                                </select>
                                    </div>

                                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12"><small>Counsil Name</small>
                                <select class="form-control" id="rselect" name="company_name" required>
                                        <option class="select-option" value="" disabled selected>-- Select Counsil --</option>
                                        <option class="select-option" value="Gaborone City Council">Gaborone City Council</option>
                                        <option class="select-option" value="Francistown City Council">Francistown City Council</option>
                                        <option class="select-option" value="Lobatse Town Council">Lobatse Town Council</option>
                                        <option class="select-option" value="Selibe Phikwe Town Council">Selibe Phikwe Town Council</option>
                                        <option class="select-option" value="Orapa Town Council">Orapa Town Council</option>
                                        <option class="select-option" value="Jwaneng Town Council">Jwaneng Town Council</option>
                                        <option class="select-option" value="Sowa Town Council">Sowa Town Council</option>

                                        <option class="select-option" value="Kweneng District Council">Kweneng District Council</option>
                                        <option class="select-option" value="Kgatleng District Council">Kgatleng District Council</option>
                                        <option class="select-option" value="Southern District Council">Southern District Council</option>
                                        <option class="select-option" value="South East District Council">South East District Council</option>
                                        <option class="select-option" value="Central District Council">Central District Council</option>
                                        <option class="select-option" value="North East District Council">North East District Council</option>
                                        <option class="select-option" value="North West District Council">North West District Council</option>
                                        <option class="select-option" value="Kgalagadi District Council">Kgalagadi District Council</option>
                                        <option class="select-option" value="Ghanzi District Council">Ghanzi District Council</option>
                                    </select>
                                </div>
                                <br>

                                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12"><small>Department Name</small>
                                        <input class="form-control"  type="text" name="dept" required>
                                    </div>
                                    
                                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12"><small>Profile Photo/logo </small>
                                        <input class="form-control" type="file" name="file" >
                                    </div>
                                   <br><br>

                                   <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12"><small>Password</small>
                                        <input class="form-control"  type="password" name="password" required>
                                    </div>

                                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12"><small>Confirm Password</small>
                                        <input class="form-control"  type="password" name="con_password" required>
                                    </div>
                                    
                                    
                                     <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12" style="margin-top: 30px;">
                                        <button type="submit" class="form-control-submit-button">Upload information</button>
                                    </div>
                                </div>
                            </form>

                    </div> <!-- end of col -->
                    <div class="col-lg-6">
                        <div class="image-container">
                            <img class="img-fluid" src="images/header-teamwork.svg" alt="alternative">
                        </div> <!-- end of image-container -->
                    </div> <!-- end of col -->
                </div> <!-- end of row -->
            </div> <!-- end of container -->
        </div> <!-- end of header-content -->
    </header> <!-- end of header -->
    <!-- end of header -->

  
    <!-- Footer -->
    <div class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <div class="footer-col">
                        <h4>About Us</h4>
                        <p>We're passionate about offering some of the best vehicle booking services to our clients.</p>
                    </div>
                </div> <!-- end of col -->
                <div class="col-md-4">
                    <div class="footer-col middle">
                        <h4>Important Links</h4>
                        <ul class="list-unstyled li-space-lg">
                            <li class="media">
                                <i class="fas fa-square"></i>
                                <div class="media-body">Our business partners <a class="turquoise" href="#your-link">www.bw.gov.org</a></div>
                            </li>
                            <li class="media">
                                <i class="fas fa-square"></i>
                                <div class="media-body">Read our <a class="turquoise" href="#">Terms & Conditions</a>, <a class="turquoise" href="#">Privacy Policy</a></div>
                            </li>
                        </ul>
                    </div>
                </div> <!-- end of col -->
                <div class="col-md-4">
                    <div class="footer-col last">
                        <h4>Social Media</h4>
                        <span class="fa-stack">
                            <a href="#your-link">
                                <i class="fas fa-circle fa-stack-2x"></i>
                                <i class="fab fa-facebook-f fa-stack-1x"></i>
                            </a>
                        </span>
                        <span class="fa-stack">
                            <a href="#your-link">
                                <i class="fas fa-circle fa-stack-2x"></i>
                                <i class="fab fa-twitter fa-stack-1x"></i>
                            </a>
                        </span>
                        <span class="fa-stack">
                            <a href="#your-link">
                                <i class="fas fa-circle fa-stack-2x"></i>
                                <i class="fab fa-google-plus-g fa-stack-1x"></i>
                            </a>
                        </span>
                        <span class="fa-stack">
                            <a href="#your-link">
                                <i class="fas fa-circle fa-stack-2x"></i>
                                <i class="fab fa-instagram fa-stack-1x"></i>
                            </a>
                        </span>
                        <span class="fa-stack">
                            <a href="#your-link">
                                <i class="fas fa-circle fa-stack-2x"></i>
                                <i class="fab fa-linkedin-in fa-stack-1x"></i>
                            </a>
                        </span>
                    </div> 
                </div> <!-- end of col -->
            </div> <!-- end of row -->
        </div> <!-- end of container -->
    </div> <!-- end of footer -->  
    <!-- end of footer -->


    <!-- Copyright -->
    <div class="copyright">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <p class="p-small">Copyright © 2025 <a href="#">Developer: Alisha</a> - All rights reserved</p>
                </div> <!-- end of col -->
            </div> <!-- enf of row -->
        </div> <!-- end of container -->
    </div> <!-- end of copyright --> 
    <!-- end of copyright -->
    
    
    
        
    <!-- Scripts -->
    <script src="js/jquery.min.js"></script> <!-- jQuery for Bootstrap's JavaScript plugins -->
    <script src="js/popper.min.js"></script> <!-- Popper tooltip library for Bootstrap -->
    <script src="js/bootstrap.min.js"></script> <!-- Bootstrap framework -->
    <script src="js/jquery.easing.min.js"></script> <!-- jQuery Easing for smooth scrolling between anchors -->
    <script src="js/swiper.min.js"></script> <!-- Swiper for image and text sliders -->
    <script src="js/jquery.magnific-popup.js"></script> <!-- Magnific Popup for lightboxes -->
    <script src="js/validator.min.js"></script> <!-- Validator.js - Bootstrap plugin that validates forms -->
    <script src="js/scripts.js"></script> <!-- Custom scripts -->
</body>
</html>