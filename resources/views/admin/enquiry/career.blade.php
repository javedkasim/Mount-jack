@extends('admin.components.layouts')
@section('content')


     <div class="main-panel">
     <div class="content-wrapper">

     <div class="row">
       <h1 style="font-size:17px; font-weight:900; margin-left:3%">Select Date</h1>
   <div class="col-lg-12 grid-margin stretch-card">
    <div class="col-md-5">
    <input type="date" class="form-control" style="border-radius:10px">
    </div>
    <div class="col-md-5">
    <input type="date" class="form-control" style="border-radius:10px">
    </div>
    <div class="col-md-2">
<button type="submit" class="btn mb-2" style="background:black;color:white; font-weight:900">Search</button>      </div>
      </div>

     <div class="col-lg-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title">Career Enquiry</h4>
                  <div class="table-responsive">
                    <table class="table">
                      <thead>
                        <tr>
                          <th>S. No.</th>
                          <th>Name</th>
                          <th>E-Mail</th>
                          <th>Phone Number</th>
                          <th>Resume</th>
                          <th>Message</th>

                        </tr>
                      </thead>
                      <tbody>
                        <tr>
                          <td>1</td>
                          <td>Test</td>
                          <td>Test@gmail.com</td>
                          <td>0123456789</td>
                          <td>File.pdf</td>
                          <td>Test Purpose</td>
                        </tr>

                         <tr>
                          <td>2</td>
                          <td>Test</td>
                          <td>Test@gmail.com</td>
                          <td>0123456789</td>
                          <td>File.pdf</td>
                          <td>Test Purpose</td>
                        </tr>
                      

                         <tr>
                          <td>3</td>
                          <td>Test</td>
                          <td>Test@gmail.com</td>
                          <td>0123456789</td>
                          <td>File.pdf</td>
                          <td>Test Purpose</td>
                        </tr> 
                        <tr>
                          <td>4</td>
                          <td>Test</td>
                          <td>Test@gmail.com</td>
                          <td>0123456789</td>
                          <td>File.pdf</td>
                          <td>Test Purpose</td>
                        </tr>

                         <tr>
                          <td>5</td>
                          <td>Test</td>
                          <td>Test@gmail.com</td>
                          <td>0123456789</td>
                          <td>File.pdf</td>
                          <td>Test Purpose</td>
                        </tr>

                         <tr>
                          <td>6</td>
                          <td>Test</td>
                          <td>Test@gmail.com</td>
                          <td>0123456789</td>
                          <td>File.pdf</td>
                          <td>Test Purpose</td>
                        </tr>

                         <tr>
                          <td>7</td>
                          <td>Test</td>
                          <td>Test@gmail.com</td>
                          <td>0123456789</td>
                          <td>File.pdf</td>
                          <td>Test Purpose</td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>     
</div>
            @endsection