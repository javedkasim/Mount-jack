@extends('admin.components.layouts')
@section('content')


     <div class="main-panel">
     <div class="content-wrapper">

     <div class="row">
      

     <div class="col-lg-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
  <span style="display:flex; justify-content:space-between">
                <h4 class="card-title">Contact Page</h4>
  <!-- <i class="fa-solid fa-plus" 
  style="background: red;color: white;padding: 4px;border-radius: 50%;font-size: 26px;" 
  data-toggle="modal" data-target="#exampleModal"></i> -->
        </span>          <div class="table-responsive">
                    <table class="table">
                      <thead>
                        <tr>
                          <th>Edit</th>
                          <th>Heading</th>
                          <th>Sub-Heading</th>
                          <th>Address</th>
                          <th>E-Mail</th>
                          <th>Phone</th>
                          <th>Map</th>

                        </tr>
                      </thead>
                      <tbody>
                        <tr>
                          <td><i class="fa-regular fa-pen-to-square" style="color:red; font-size:24px"
                          data-toggle="modal" data-target="#exampleModalCenter"></i></td>
                          <td>Contact Info</td>
                          <td>Send a Message</td>
                          <td>No.63, MhavishnuNagar, Near FCI Godown,Angerplayam Road, Tirupur, 641602</td>
                          <td>support@mountjack.com</td>
                          <td>+91-96299-92434</td>
                          <td>https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3914.675443900055!2d77.33103197481046!3d11.137531789034025!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ba907001b251b05%3A0x38fcb026fecd8e75!2sSDS%20EXPORTS%20MOUNT%20JACK!5e0!3m2!1sen!2sin!4v1776148384395!5m2!1sen!2sin</td>
                          </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>     
</div>


<!-- Edit Item -->
<div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      
      <div class="modal-body">
       <div class="col-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title">Contact Form Edit</h4>
                   <form class="forms-sample">
                    <div class="form-group">
                      <label for="exampleInputName1">Heading</label>
                      <input type="text" class="form-control" id="exampleInputName1" placeholder="Heading">
                    </div>
                    <div class="form-group">
                      <label for="exampleInputEmail3">Sub-Heading</label>
                      <input type="text" class="form-control" id="exampleInputEmail3" placeholder="Sub-Heading">
                    </div>
                    <div class="form-group">
                      <label for="exampleInputPassword4">Address</label>
                      <input type="text" class="form-control" id="exampleInputPassword4" placeholder="Address">
                    </div>
                    
                   
                    <div class="form-group">
                      <label for="exampleInputCity1">E-Mail</label>
                      <input type="mail" class="form-control" id="exampleInputCity1" placeholder="Code">
                    </div>

                     <div class="form-group">
                      <label for="exampleInputCity1">Phone</label>
                      <input type="text" class="form-control" id="exampleInputCity1" placeholder="Phone">
                    </div>

                     <div class="form-group">
                      <label for="exampleInputCity1">Map</label>
                      <input type="text" class="form-control" id="exampleInputCity1" placeholder="Map">
                    </div>

                     <div class="form-group">
                      <label for="exampleInputCity1">Facebook</label>
                      <input type="text" class="form-control" id="exampleInputCity1" placeholder="Facebook">
                    </div>

                     <div class="form-group">
                      <label for="exampleInputCity1">Instagram</label>
                      <input type="text" class="form-control" id="exampleInputCity1" placeholder="Instagram">
                    </div>

                     <div class="form-group">
                      <label for="exampleInputCity1">Whatsapp</label>
                      <input type="text" class="form-control" id="exampleInputCity1" placeholder="Whatsapp">
                    </div>

                     <div class="form-group">
                      <label for="exampleInputCity1">Youtube</label>
                      <input type="text" class="form-control" id="exampleInputCity1" placeholder="Youtube">
                    </div>

                     <div class="form-group">
                      <label for="exampleInputCity1">Linkedin</label>
                      <input type="text" class="form-control" id="exampleInputCity1" placeholder="Linkedin">
                    </div>
                   
                    <button type="submit" class="btn btn-primary mr-2">Save</button>
                    <button class="btn btn-light">Cancel</button>
                  </form>
                </div>
              </div>
            </div>
      </div>
      
    </div>
  </div>
</div>
            @endsection