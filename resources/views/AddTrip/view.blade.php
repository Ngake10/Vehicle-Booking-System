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
        <a class="navbar-brand logo-image" href="/home"><img src="images/logo.png" alt="alternative" style="width: 220px;height: 160px;"></a>
        
        <!-- Mobile Menu Toggle Button -->
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarsExampleDefault" aria-controls="navbarsExampleDefault" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-awesome fas fa-bars"></span>
            <span class="navbar-toggler-awesome fas fa-times"></span>
        </button>
        <!-- end of mobile menu toggle button -->

        <div class="collapse navbar-collapse" id="navbarsExampleDefault" style="margin-left: -120px;">
            <ul class="navbar-nav ml-auto" >
                <li class="nav-item" >
                    <a class="nav-link page-scroll" href="/home">Home</a>
                </li>
                
                <li class="nav-item" >
                    <a class="nav-link page-scroll" href="/Department.view" >Department Account</a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle page-scroll" href="#about" id="navbarDropdown" style="color: orange;"  role="button" aria-haspopup="true" aria-expanded="false" >Trips</a>
                    <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                        <a class="dropdown-item" href="AddTrip.view"><span class="item-text">Create Request</span></a>
                        <div class="dropdown-items-divide-hr"></div>
                        <a class="dropdown-item" href="/ManageTrips.view"><span class="item-text">Manage Requests</span></a>
                        
                    </div>
                </li>

                <li class="nav-item" >
                    <a class="nav-link page-scroll" href="VehicleSuggestions.view" >View Vehicle Allocated</a>
                </li>

                <li class="nav-item" >
                    <a class="nav-link page-scroll" href="ContactUs.view" >Contact Us</a>
                </li>
      
               
                <!-- end of dropdown menu -->
                <!-- end of dropdown menu -->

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
                            <h1><span class="turquoise">Create New</span> Trip Request </h1>
                            <p class="p-large">Fill in all the fields below</p>
                           
                        </div> <!-- end of text-container -->

                          <!-- Actually form being used -->
                    <!-- Actually form being used -->
                    <form method="POST" action="{{ route('trip_request') }}" style="border-radius: 20px;">
                        @csrf
                        <div class="row">
                            <!-- Supervisor ID -->
                            <div class="col-md-6 mb-3">
                                <label><small>Supervisor Email</small></label>
                                <input class="form-control" type="email" name="supervisor_id" value="{{ Auth::user()->email }}" readonly>
                            </div>

                            <!-- Department ID -->
                            <div class="col-md-6 mb-3">
                                <label><small>Department ID</small></label>
                                <input class="form-control" type="number" name="department_id" required>
                            </div>

                            <!-- Trip Purpose -->
                            <div class="col-md-6 mb-3">
                                <label><small>Trip Purpose</small></label>
                                <input class="form-control" type="text" name="trip_purpose" required>
                                <input class="form-control" type="hidden" name="logged_user" value="{{Auth::user()->email}}">
                            </div>

                            <!-- Departure Location -->
                            <div class="col-md-6 mb-3">
                                <label><small>Departure Location</small></label>
                                <input class="form-control" type="text" name="from_location" required>
                            </div>

                            <!-- Vehicle Description -->
                            <div class="col-md-6 mb-3">
                                <label><small>Vehicle Description</small></label>
                                <select name="vehicle_description" id="vehicle_description" class="form-control" required>
                                    <option value="" disabled selected>Select vehicle type</option>
                                    <option value="Sedan">Sedan</option>
                                    <option value="SUV Off-Road">SUV Off-Road</option>
                                    <option value="Mini Bus">Mini Bus</option>
                                    <option value="Bus">Bus</option>
                                </select>
                            </div>

                            <!-- Destination -->
                            <div class="col-md-6 mb-3">
                                <label><small>Destination</small></label>
                                <input class="form-control" type="text" name="destination" required>
                            </div>

                            <!-- Passenger Count -->
                            <div class="col-md-6 mb-3">
                                <label><small>Passenger Count</small></label>
                                <input class="form-control" type="number" name="passenger_count" min="1" required>
                            </div>

                            <!-- Distance -->
                            <div class="col-md-6 mb-3">
                                <label><small>Distance (km)</small></label>
                                <input class="form-control" type="number" name="distance_km" step="0.01" required>
                            </div>

                            <!-- Request Date -->
                            <div class="col-md-6 mb-3">
                                <label><small>Departure Date</small></label>
                                <input class="form-control" type="date" name="request_date" required>
                            </div>

                            <!-- Return Date -->
                            <div class="col-md-6 mb-3">
                                <label><small>Return Date</small></label>
                                <input class="form-control" type="date" name="return_date" required>
                            </div>

                            <!-- Submit Button (full width) -->
                            <div class="col-12 mt-4">
                                <button type="submit" class="btn btn-primary btn-block">Submit Trip Request</button>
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