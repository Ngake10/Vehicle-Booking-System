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
                    <a class="nav-link dropdown-toggle page-scroll" href="#about" id="navbarDropdown" style="color: orange;" role="button" aria-haspopup="true" aria-expanded="false" >Trip Bookings</a>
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
                    <a class="nav-link dropdown-toggle page-scroll" href="#about" id="navbarDropdown" role="button" aria-haspopup="true" aria-expanded="false">System Users</a>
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
                <div class="row" style="margin-top: -100px;">
                    <div class="col-lg-6">
                        <div class="text-container">
                            <h1><span class="turquoise">List of all</span> Received Trip Requests</h1>
                            <p class="p-large">Use the request buttons below to respond for the trip requests received in the system the tick is for approving request and x is for declining request.</p>
                           
                        </div> <!-- end of text-container -->

                          <!-- Actually form being used -->
                    <!-- Actually form being used -->
                    

                    </div> <!-- end of col -->
                   
                    <table class="table table-hover table-bordered" style="border-radius: 9px; background-color: white; width: 100%;"> 
                        <thead style="background-color: brown;">
                            <tr style="color: white;">
                                <th width="5">No.</th>
                                <th>Trip Purpose</th>
                                <th>Department</th>
                                <th>Destination</th>
                                <th>Passenger Count</th>
                                <th>Distance (km)</th>
                                <th>Request Date</th>
                                <th>Vehicle Info</th>
                                <th>Status</th>
                                <th>Approve</th>
                                <th>Deny</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 1; ?>
                            @foreach ($trip_requests as $row)
                            <tr>
                                <td>{{ $i++ }}</td>
                                <td>{{ $row->trip_purpose }}</td>
                                <td>{{ $row->department_id }}</td> <!-- Assuming relationship exists -->
                                <td>{{ $row->destination }}</td>
                                <td>{{ $row->passenger_count }}</td>
                                <td>{{ $row->distance_km }}</td>
                                <td>{{ \Carbon\Carbon::parse($row->request_date)->format('Y-m-d') }}</td>
                                <td>
                                    <span title="Reg: {{ $row->best_vehicle_registration_number? $row->best_vehicle_registration_number : 'N/A' }},Type: {{ $row->best_vehicle_type? $row->best_vehicle_type : 'N/A' }}, Make: {{ $row->best_vehicle_make? $row->best_vehicle_make : 'N/A' }}, Capacity: {{ $row->best_vehicle_capacity? $row->best_vehicle_capacity : 'N/A' }}, Cost: {{ $row->estimated_cost ? $row->estimated_cost : 'N/A' }}">
                                         
                                        {{ $row->best_vehicle_registration_number ?? 'N/A' }}
                                    </span>
                                </td>
                               <td style="font-weight:bolder;color: 
                                    {{ $row->status == 'pending' ? 'grey' : 
                                    ($row->status == 'approved' ? 'green' : 
                                    ($row->status == 'rejected' ? 'red' : 'black')) }}">
                                    {{ $row->status }}
                                </td>


                                <!-- Approve -->
                                <td>
                                    <a class="nav-link page-scroll" title="Click to approve" href="{{ route('trip_response') }}"
                                    onclick="event.preventDefault(); document.getElementById('approve_{{ $row->trip_id }}').submit();">
                                        <i class="fa fa-check"></i>
                                    </a>
                                    <form id="approve_{{ $row->trip_id }}" action="{{ route('trip_response') }}" method="POST" style="display: none;">
                                        @csrf
                                        <input type="hidden" name="trip_id" value="{{ $row->trip_id }}">
                                        <input type="hidden" name="approve_status" value="approved">
                                        <input type="hidden" name="vehicle_id" value="{{ $row->best_vehicle->vehicle_id ?? '' }}">
                                        <input type="hidden" name="estimated_cost" value="{{ $row->estimated_cost ?? '' }}">
                                    </form>
                                </td>

                                <!-- Deny -->
                                <td>
                                    <a class="nav-link page-scroll" title="Click to deny" href="{{ route('trip_response') }}"
                                    onclick="event.preventDefault(); document.getElementById('deny_{{ $row->trip_id }}').submit();">
                                        <i class="fa fa-ban"></i>
                                    </a>
                                    <form id="deny_{{ $row->trip_id }}" action="{{ route('trip_response') }}" method="POST" style="display: none;">
                                        @csrf
                                        <input type="hidden" name="trip_id" value="{{ $row->trip_id }}">
                                        <input type="hidden" name="approve_status" value="denied">
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>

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