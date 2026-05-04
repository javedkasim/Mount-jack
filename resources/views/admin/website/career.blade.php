@extends('admin.components.layouts')
@section('content')


     <div class="main-panel">
     <div class="content-wrapper">

     <div class="row">

     <div class="col-lg-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
  <span style="display:flex; justify-content:space-between">
                <h4 class="card-title">Career Page</h4>
  <i class="fa-solid fa-plus" 
  style="background: red;color: white;padding: 4px;border-radius: 50%;font-size: 26px;" 
  data-toggle="modal" data-target="#exampleModal"></i>
        </span>          <div class="table-responsive">
                    <table class="table">
                      <thead>
                        <tr>
                          <th>S. No.</th>
                          <th>Edit</th>
                          <th>Post Name</th>
                          <th>Duration</th>
                          <th>Experience</th>
                          <th>Position</th>
                          <th>Action</th>

                        </tr>
                      </thead>
                      <tbody>
                        <tr>
                          <td>1</td>
                          <td><i class="fa-regular fa-pen-to-square" style="color:red; font-size:24px"
                          data-toggle="modal" data-target="#exampleModalCenter"></i></td>
                          <td>UI / UX Designer</td>
                          <td>Full Time</td>
                          <td>Min. 1 Year</td>
                          <td>Senior Level</td>
                          <td><i class="fa-regular fa-trash-can" style="color:red; font-size:24px"></i></td>
                        </tr>

                         <tr>
                          <td>2</td>
                          <td><i class="fa-regular fa-pen-to-square" style="color:red; font-size:24px"
                          data-toggle="modal" data-target="#exampleModalCenter"></i></td>
                          <td>Sr. Product Designer</td>
                          <td>Full Time</td>
                          <td>Min. 1 Year</td>
                          <td>Senior Level</td>
                          <td><i class="fa-regular fa-trash-can" style="color:red; font-size:24px"></i></td>
                        </tr>

<tr>
                          <td>3</td>
                          <td><i class="fa-regular fa-pen-to-square" style="color:red; font-size:24px"
                          data-toggle="modal" data-target="#exampleModalCenter"></i></td>
                          <td>User Experience Designer</td>
                          <td>Full Time</td>
                          <td>Min. 1 Year</td>
                          <td>Senior Level</td>
                          <td><i class="fa-regular fa-trash-can" style="color:red; font-size:24px"></i></td>
                        </tr>
                        
                        <tr>
                          <td>4</td>
                          <td><i class="fa-regular fa-pen-to-square" style="color:red; font-size:24px"
                          data-toggle="modal" data-target="#exampleModalCenter"></i></td>
                          <td>Product Designer</td>
                          <td>Full Time</td>
                          <td>Min. 1 Year</td>
                          <td>Senior Level</td>
                          <td><i class="fa-regular fa-trash-can" style="color:red; font-size:24px"></i></td>
                        </tr>

                        <tr>
                          <td>5</td>
                          <td><i class="fa-regular fa-pen-to-square" style="color:red; font-size:24px"
                          data-toggle="modal" data-target="#exampleModalCenter"></i></td>
                          <td>UI Designer</td>
                          <td>Full Time</td>
                          <td>Min. 1 Year</td>
                          <td>Senior Level</td>
                          <td><i class="fa-regular fa-trash-can" style="color:red; font-size:24px"></i></td>
                        </tr>

                        <tr>
                          <td>6</td>
                          <td><i class="fa-regular fa-pen-to-square" style="color:red; font-size:24px"
                          data-toggle="modal" data-target="#exampleModalCenter"></i></td>
                          <td>User Interface Designer</td>
                          <td>Full Time</td>
                          <td>Min. 1 Year</td>
                          <td>Senior Level</td>
                          <td><i class="fa-regular fa-trash-can" style="color:red; font-size:24px"></i></td>
                        </tr>

                        <tr>
                          <td>7</td>
                          <td><i class="fa-regular fa-pen-to-square" style="color:red; font-size:24px"
                          data-toggle="modal" data-target="#exampleModalCenter"></i></td>
                          <td>UI / UX Designer</td>
                          <td>Full Time</td>
                          <td>Min. 1 Year</td>
                          <td>Senior Level</td>
                          <td><i class="fa-regular fa-trash-can" style="color:red; font-size:24px"></i></td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>     
</div>


<!-- Add Item -->
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-body">
       <div class="col-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title">Career Form</h4>
                  <form class="forms-sample">
                    <div class="form-group">
                      <label for="exampleInputName1">Post Name</label>
                      <input type="text" class="form-control" id="exampleInputName1" placeholder="Post Name">
                    </div>
                    <div class="form-group">
                      <label for="exampleInputEmail3">Duration</label>
                      <input type="text" class="form-control" id="exampleInputEmail3" placeholder="Duration">
                    </div>
                    <div class="form-group">
                      <label for="exampleInputPassword4">Experience</label>
                      <input type="text" class="form-control" id="exampleInputPassword4" placeholder="Experience">
                    </div>
                    
                   
                    <div class="form-group">
                      <label for="exampleInputCity1">Position</label>
                      <input type="text" class="form-control" id="exampleInputCity1" placeholder="Position">
                    </div>
                    <div class="form-group">
                      <label for="exampleTextarea1">Description</label>
                      <textarea class="form-control" id="exampleTextarea1" rows="4"></textarea>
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


<!-- Edit Item -->
<div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      
      <div class="modal-body">
       <div class="col-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title">Career Form Edit</h4>
                  <form class="forms-sample">
                    <div class="form-group">
                      <label for="exampleInputName1">Post Name</label>
                      <input type="text" class="form-control" id="exampleInputName1" placeholder="Post Name">
                    </div>
                    <div class="form-group">
                      <label for="exampleInputEmail3">Duration</label>
                      <input type="text" class="form-control" id="exampleInputEmail3" placeholder="Duration">
                    </div>
                    <div class="form-group">
                      <label for="exampleInputPassword4">Experience</label>
                      <input type="text" class="form-control" id="exampleInputPassword4" placeholder="Experience">
                    </div>
                    
                   
                    <div class="form-group">
                      <label for="exampleInputCity1">Position</label>
                      <input type="text" class="form-control" id="exampleInputCity1" placeholder="Position">
                    </div>
                    <div class="form-group">
                      <label for="exampleTextarea1">Description</label>
                      <textarea class="form-control" id="exampleTextarea1" rows="4"></textarea>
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