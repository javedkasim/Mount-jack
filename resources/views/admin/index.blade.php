@extends('admin.components.layouts')
@section('content')

      <!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">
          <div class="row">
            <div class="col-md-12 grid-margin">
              <div class="row">
                <div class="col-12 col-xl-8 mb-4 mb-xl-0">
                  <h3 class="font-weight-bold">Welcome Admin</h3>
                </div>
                <div class="col-12 col-xl-4">
                 <div class="justify-content-end d-flex">
                  <div class=" flex-md-grow-1 flex-xl-grow-0">
        <button class="btn btn-sm btn-light bg-white " type="button" id="dropdownMenuDate2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                     <i class="mdi mdi-calendar"></i> Today (20 Apr 2026)
                    </button>
                  
                  </div>
                 </div>
                </div>
              </div>
            </div>
          </div>
          <div class="row">
           
          <div class="col-lg-12 grid-margin transparent" style="text-align:center">
              <div class="row">
                <div class="col-lg-4 mb-4 stretch-card transparent">
                  <div class="card card-tale">
                    <div class="card-body">
                      <p class="mb-4">Today’s Bookings</p>
                      <p class="fs-30 mb-2">4006</p>
                    </div>
                  </div>
                </div>
                  <div class="col-lg-4 mb-4 stretch-card transparent">
                  <div class="card card-tale">
                    <div class="card-body">
                      <p class="mb-4">Today’s Bookings</p>
                      <p class="fs-30 mb-2">4006</p>
                    </div>
                  </div>
                </div>
                <div class="col-lg-4 mb-4 stretch-card transparent">
                  <div class="card card-dark-blue">
                    <div class="card-body">
                      <p class="mb-4">Total Bookings</p>
                      <p class="fs-30 mb-2">61344</p>
                    </div>
                  </div>
                </div>
              </div>
              
             
            </div>
          </div>
         
        
         
        
          <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <p class="card-title">Order Booking</p>
                  <div class="row">
                    <div class="col-12">
                      <div class="table-responsive">
                        <table id="example" class="display expandable-table" style="width:100%">
                          <thead>
                            <tr style="text-align:center">
                              <th>S. No.</th>
                              <th>Product</th>
                              <th>Date</th>
                              <th>City</th>
                              <th>Name</th>
                              <th>Contact Number</th>
                             
                            </tr>
                          </thead>
                          <tr style="text-align:center; font-weight:900">
                            <td>1</td>
                            <td>Men T-Shirt</td>
                            <td>20-Apr-26</td>
                            <td>Bengluru</td>
                            <td>Test</td>
                            <td>0123456789</td>
                          </tr>
                          <tr style="text-align:center; font-weight:900">
                            <td>2</td>
                            <td>Kids T-Shirt</td>
                            <td>22-Apr-26</td>
                            <td>Mumbai</td>
                            <td>Test</td>
                            <td>0123456789</td>
                          </tr>
                      </table>
                      </div>
                    </div>
                  </div>
                  </div>
                </div>

                
              </div>
            </div>
        </div>
        <!-- content-wrapper ends -->


@endsection