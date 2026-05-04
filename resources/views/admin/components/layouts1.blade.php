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
 
 
    @yield('content')


         
  <!-- plugins:js -->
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



    