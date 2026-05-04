@extends('admin.components.layouts')
@section('content')


     <div class="main-panel">
     <div class="content-wrapper">

     <div class="row">
      

     <div class="col-lg-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
  <span style="display:flex; justify-content:space-between">
                <h4 class="card-title">Track Order Page</h4>
        </span>          <div class="table-responsive">
                    <table class="table">
                      <thead>
                        <tr>
                          <th>Edit</th>
                          <th>Image</th>
                          <th>Button</th>
                          <th>Heading</th>
                          <th>Sub-Heading</th>
                          <th>Form-Heading</th>
                          <th>Button-1</th>
                          <th>Final Heading</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr>
                          <td><i class="fa-regular fa-pen-to-square" style="color:red; font-size:24px"
                          data-toggle="modal" data-target="#exampleModalCenter"></i></td>
                          <td>Image</td>
                          <td>Enter Order Id</td>
                          <td>Right on! Send another? Please Enter your Order Id and check Where is your order right now</td>
                          <td>Order Id</td>
                          <td>Enter your Order Id</td>
                          <td>Search</td>
                          <td>Right on! Send another?</td>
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
                  <h4 class="card-title">Track Order Form Edit</h4>
                   <form class="forms-sample">
                    <div class="form-group">
                      <label for="exampleInputName1">Image</label>
                      <input type="file" class="form-control" id="exampleInputName1">
                    </div>
                    <div class="form-group">
                      <label for="exampleInputEmail3">Button</label>
                      <input type="text" class="form-control" id="exampleInputEmail3" placeholder="Button">
                    </div>
                    <div class="form-group">
                      <label for="exampleInputPassword4">Heading</label>
                      <input type="text" class="form-control" id="exampleInputPassword4" placeholder="Heading">
                    </div>
                    
                   
                    <div class="form-group">
                      <label for="exampleInputCity1">Sub-Heading</label>
                      <input type="text" class="form-control" id="exampleInputCity1" placeholder="Sub-Heading">
                    </div>

                     <div class="form-group">
                      <label for="exampleInputCity1">Form-Heading</label>
                      <input type="text" class="form-control" id="exampleInputCity1" placeholder="Form-Heading">
                    </div>

                     <div class="form-group">
                      <label for="exampleInputCity1">Button-1</label>
                      <input type="text" class="form-control" id="exampleInputCity1" placeholder="Button-1">
                    </div>

                     <div class="form-group">
                      <label for="exampleInputCity1">Final Heading</label>
                      <input type="text" class="form-control" id="exampleInputCity1" placeholder="Final Heading">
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