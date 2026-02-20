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
                <div class="row" style="margin-top: -100px;">
                    <div class="col-lg-6">

                        <div class="text-container">
                            <h1><span class="turquoise">List of</span> Trips</h1>
                            <p class="p-large">Below is a list of all vehicle suggestion that the user can either approved or deny.</p>

                          <!-- Actually form being used -->
                    <!-- Actually form being used -->
                    

                    </div> <!-- end of col -->
                   
                    <table class="table table-hover table-bordered" style="border-radius: 9px; background-color: white; width: 100%;">
                        <thead style="background-color: brown;">
                            <tr style="color: white;">
                                <th>No.</th>
                                <th>Trip_ID</th>
                                <th>Purpose</th>
                                <th>Destination</th>
                                <th>Passenger_Count</th>
                                <th>Vehicle_ID</th>
                                <th>Make</th>
                                <th>Model</th>
                                <th>Plate_No.</th>
                                <th>Distance(km)</th>
                                <th>Total_Cost(BWP)</th>
                                <th>Approve</th>
                                <th>Deny</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $i = 1; @endphp
                            @foreach ($trip_costs as $cost)
                            @if($cost->manager_email == $logged_user)
                            <tr>
                                <td>{{ $i++ }}</td>
                                <td>{{ $cost->trip_id }}</td>
                                <td>{{ $cost->trip_purpose }}</td>
                                <td>{{ $cost->destination }}</td>
                                <td>{{ $cost->passenger_count }}</td>
                                <td>{{ $cost->vehicle_id }}</td>
                                <td>{{ $cost->make }}</td>
                                <td>{{ $cost->model }}</td>
                                <td>{{ $cost->registration_number }}</td>
                                <td>{{ $cost->distance_km }}</td>
                                <td style="font-weight: bold;">{{ number_format($cost->total_cost, 2) }}</td>

                                <!-- Approve -->
                                <td>
                                    <a class="nav-link page-scroll" title="Click to approve" 
                                    onclick="event.preventDefault(); document.getElementById('approve_{{ $cost->trip_id }}').submit();">
                                        <i class="fa fa-check" style="color:green"></i>
                                    </a>
                                    <form id="approve_{{ $cost->trip_id }}" action="{{ route('trip_response') }}" method="POST" style="display: none;">
                                        @csrf
                                        <input type="hidden" name="trip_id" value="{{ $cost->trip_id }}">
                                        <input type="hidden" name="supervisor_decision" value="approved">
                                        <input type="hidden" name="approve_status" value="approved">
                                    </form>
                                </td>

                                <!-- Deny -->
                                <td>
                                    <a class="nav-link page-scroll" title="Click to deny" href="{{ route('trip_response') }}"
                                    onclick="event.preventDefault(); document.getElementById('deny_{{ $cost->trip_id }}').submit();">
                                        <i class="fa fa-ban" style="color:red"></i>
                                    </a>
                                    <form id="deny_{{ $cost->trip_id }}" action="{{ route('trip_response') }}" method="POST" style="display: none;">
                                        @csrf
                                        <input type="hidden" name="trip_id" value="{{ $cost->trip_id }}">
                                        <input type="hidden" name="supervisor_decision" value="rejected">
                                        <input type="hidden" name="deny_status" value="denied">
                                    </form>
                                </td>
                            </tr>
                            @endif
                            @endforeach
                        </tbody>
                    </table>


                        <div class="text-container">

                            <p class="p-large">Below is a list of all trip requests in the company.</p>
                           
                        </div> <!-- end of text-container -->

                          <!-- Actually form being used -->
                    <!-- Actually form being used -->
                    

                    </div> <!-- end of col -->
                   
                    <table class="table table-hover table-bordered" style="border-radius: 9px; background-color: white; width: 100%;">
                        <thead style="background-color: brown;">
                            <tr style="color: white;">
                                <th>No.</th>
                                <th>Supervisor ID</th>
                              
                                <th>Trip Purpose</th>
                                <th>Vehicle</th>
                                <th>From</th>
                                <th>Destination</th>
                                <th>Passengers</th>
                                <th>Distance (km)</th>
                                <th>Departure Date</th>
                                <th>Return Date</th>
                                <th>Vehicle Acceptance</th>
                                <th>Final Decision</th>
                                <th>Cost (BWP)</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $i = 1; @endphp
                            @foreach ($trip_requests as $request)
                            @if($request->supervisor_id == $logged_user)
                            <tr>
                                <td>{{ $i++ }}</td>
                                <td>{{ $request->supervisor_id }}</td>
                                <td>{{ $request->trip_purpose }}</td>
                                <td>{{ $request->vehicle_description }}</td>
                                <td>{{ $request->from_location }}</td>
                                <td>{{ $request->destination }}</td>
                                <td>{{ $request->passenger_count }}</td>
                                <td>{{ $request->distance_km }}</td>
                                <td>{{ \Carbon\Carbon::parse($request->request_date)->format('d M Y') }}</td>
                                <td>{{ \Carbon\Carbon::parse($request->return_date)->format('d M Y') }}</td>
                                <td>
                                    <span class="badge 
                                        @if($request->supervisor_decision == 'approved') bg-success
                                        @elseif($request->supervisor_decision == 'pending') bg-warning
                                        @elseif($request->supervisor_decision == 'rejected') bg-danger
                                        @else bg-secondary
                                        @endif">
                                        {{ ucfirst($request->supervisor_decision) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge 
                                        @if($request->status == 'approved') bg-success
                                        @elseif($request->status == 'pending') bg-warning
                                        @elseif($request->status == 'rejected') bg-danger
                                        @else bg-secondary
                                        @endif">
                                        {{ ucfirst($request->status) }}
                                    </span>
                                </td>
                                <td>P{{ number_format($request->cost, 2) }}</td>
                                <td width="180">

                                    <form action="{{ route('delete_trip', $request->trip_id) }}" method="POST" style="display: inline;">
                                        @csrf
                                        <input name="status" value="{{ ucfirst($request->status) }}" type="hidden">
                                        <input name="trip_id" value="{{ $request->trip_id }}" type="hidden">
                                        <button class="btn btn-sm btn-danger" title="Delete">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endif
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

    <script>
    function confirmDelete(status) {
        if (status.toLowerCase() !== 'pending') {
            alert("You can only delete requests with 'pending' status.");
            return false;
        }

        return confirm("Are you sure you want to delete this trip request?");
    }
</script>
</body>
</html>