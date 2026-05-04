<!DOCTYPE html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Mount Jack</title>
  <!-- plugins:css -->
  <link rel="stylesheet" href="{{asset('public/Backend/vendors/feather/feather.css')}}">
  <link rel="stylesheet" href="{{asset('public/Backend/vendors/ti-icons/css/themify-icons.css')}}">
  <link rel="stylesheet" href="{{asset('public/Backend/vendors/css/vendor.bundle.base.css')}}">
  <!-- endinject -->
  <!-- Plugin css for this page -->
  <link rel="stylesheet" href="{{asset('public/Backend/vendors/datatables.net-bs4/dataTables.bootstrap4.css')}}">
  <link rel="stylesheet" href="{{asset('public/Backend/vendors/ti-icons/css/themify-icons.css')}}">
  <link rel="stylesheet" type="text/css" href="{{asset('public/Backend/js/select.dataTables.min.css')}}">
  <!-- End plugin css for this page -->
  <!-- inject:css -->
  <link rel="stylesheet" href="{{asset('public/Backend/css/vertical-layout-light/style.css')}}">
  <!-- endinject -->
  <link rel="shortcut icon" href="{{asset('public/front/img/logo/icon.png')}}" />
</head>
<body>
  <div class="container-scroller">
    <!-- partial:partials/_navbar.html -->
    <nav class="navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
      <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-center">
        <a class="navbar-brand brand-logo mr-5" href="index.html"><img src="{{asset('public/front/img/logo/icon.png')}}" style="width:150px; height:53px" class="mr-2" alt="logo"/></a>
        <a class="navbar-brand brand-logo-mini" href="index.html"><img src="{{asset('public/front/img/logo/icon.png')}}" style="width:60px; height:45px" alt="logo"/></a>
      </div>
      <div class="navbar-menu-wrapper d-flex align-items-center justify-content-end">
        <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
          <span class="icon-menu"></span>
        </button>
        <ul class="navbar-nav mr-lg-2">
          <li class="nav-item nav-search d-none d-lg-block">
         
          </li>
        </ul>
        <ul class="navbar-nav navbar-nav-right">
          <li class="nav-item nav-profile dropdown">
            <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" id="profileDropdown">
              <img src="{{asset('public/Backend/images/profile.jpg')}}" alt="profile"/>
            </a>
            <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="profileDropdown">
              <a class="dropdown-item">
                <i class="ti-key text-primary"></i>
                Password
              </a>
              <a href="admin_panel" class="dropdown-item">
                <i class="ti-power-off text-primary"></i>
                Log Out
              </a>
            </div>
          </li>
         
        </ul>
        <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas">
          <span class="icon-menu"></span>
        </button>
      </div>
    </nav>
    <!-- partial -->
    <div class="container-fluid page-body-wrapper">
      <!-- partial:partials/_settings-panel.html -->
  
      <!-- partial -->
      <!-- partial:partials/_sidebar.html -->
      <nav class="sidebar sidebar-offcanvas" id="sidebar">
        <ul class="nav">
          <li class="nav-item">
            <a class="nav-link" href="Dashboard">
              <i class="icon-grid menu-icon"></i>
              <span class="menu-title">Dashboard</span>
            </a>
          </li>
          <!-- <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#ui-basic2" aria-expanded="false" aria-controls="ui-basic">
             <i class="fa-solid fa-shirt"></i>&nbsp;
              <span class="menu-title">Product</span>
              <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="ui-basic2">
              <ul class="nav flex-column sub-menu">
                <li class="nav-item"> <a class="nav-link" href="pages/ui-features/buttons.html">Add Product</a></li>
                <li class="nav-item"> <a class="nav-link" href="pages/ui-features/dropdowns.html">List Product</a></li>
                <li class="nav-item"> <a class="nav-link" href="pages/ui-features/typography.html">Remove Product</a></li>
              </ul>
            </div>
          </li> -->

           <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#ui-basic3" aria-expanded="false" aria-controls="ui-basic">
             <i class="fa-solid fa-code"></i> &nbsp;
              <span class="menu-title">Website</span>
              <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="ui-basic3">
              <ul class="nav flex-column sub-menu">
                <li class="nav-item"> <a class="nav-link" href="track-add">Track Order</a></li>
                <li class="nav-item"> <a class="nav-link" href="about-add">About</a></li>
                <li class="nav-item"> <a class="nav-link" href="faq-add">Faq</a></li>
                <li class="nav-item"> <a class="nav-link" href="contact-add">Contact</a></li>
                <li class="nav-item"> <a class="nav-link" href="offer-add">Offer</a></li>
                <li class="nav-item"> <a class="nav-link" href="blog-add">Blog</a></li>
                <li class="nav-item"> <a class="nav-link" href="career-add">Career</a></li>
              </ul>
            </div>
          </li>
          <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#ui-basic4" aria-expanded="false" aria-controls="ui-basic">
             <i class="fa-brands fa-wpforms"></i> &nbsp;
              <span class="menu-title">Enquiry</span>
              <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="ui-basic4">
              <ul class="nav flex-column sub-menu">
                <li class="nav-item"> <a class="nav-link" href="home-form">Home</a></li>
                <li class="nav-item"> <a class="nav-link" href="contact-form">Contact Us</a></li>
                <li class="nav-item"> <a class="nav-link" href="blog-form">Blog</a></li>
                <li class="nav-item"> <a class="nav-link" href="career-form">Career</a></li>
              </ul>
            </div>
          </li>

        </ul>
      </nav>
      <!-- partial -->

    @yield('content')


            <!-- partial:partials/_footer.html -->
        <footer class="footer">
          <div class="d-sm-flex justify-content-center justify-content-sm-between">
            <span class="text-muted text-center text-sm-left d-block d-sm-inline-block">Copyright © 2026.  Premium <a href="/" target="_blank" style="color:black;font-weight:900">Mount Jack</a> from <span style="color:#8B0000;font-weight:900">kkphotostudio.com</span>. All rights reserved.
Distributed by <a href="/" target="_blank" style="color:black;font-weight:900">Mount Jack</a></span> 

        </div>
          <div class="d-sm-flex justify-content-center justify-content-sm-between">
          </div>
        </footer> 
        <!-- partial -->
      </div>
      <!-- main-panel ends -->
    </div>   
    <!-- page-body-wrapper ends -->
  </div>
  <!-- container-scroller -->

  <!-- plugins:js -->
     <script src="https://kit.fontawesome.com/225391780a.js" crossorigin="anonymous"></script>

  <script src="{{asset('public/Backend/vendors/js/vendor.bundle.base.js')}}"></script>
  <!-- endinject -->
  <!-- Plugin js for this page -->
  <script src="{{asset('public/Backend/vendors/chart.js/Chart.min.js')}}"></script>
  <script src="{{asset('public/Backend/vendors/datatables.net/jquery.dataTables.js')}}"></script>
  <script src="{{asset('public/Backend/vendors/datatables.net-bs4/dataTables.bootstrap4.js')}}"></script>
  <script src="{{asset('public/Backend/js/dataTables.select.min.js')}}"></script>

  <!-- End plugin js for this page -->
  <!-- inject:js -->
  <script src="{{asset('public/Backend/js/off-canvas.js')}}"></script>
  <script src="{{asset('public/Backend/js/hoverable-collapse.js')}}"></script>
  <script src="{{asset('public/Backend/js/template.js')}}"></script>
  <script src="{{asset('public/Backend/js/settings.js')}}"></script>
  <script src="{{asset('public/Backend/js/todolist.js')}}"></script>
  <!-- endinject -->
  <!-- Custom js for this page-->
  <script src="{{asset('public/Backend/js/dashboard.js')}}"></script>
  <script src="{{asset('public/Backend/js/Chart.roundedBarCharts.js')}}"></script>
  <!-- End custom js for this page-->

@stack('footer-scripts')
</body>

</html>



    