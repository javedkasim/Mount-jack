@extends('admin.components.layouts')
@section('content')


     <div class="main-panel">
     <div class="content-wrapper">

     <div class="row">

     <div class="col-lg-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
  <span style="display:flex; justify-content:space-between">
                <h4 class="card-title">Faq Page</h4>
  <i class="fa-solid fa-plus" 
  style="background: red;color: white;padding: 4px;border-radius: 50%;font-size: 26px;" 
  data-toggle="modal" data-target="#exampleModal"></i>
        </span>          <div class="table-responsive">
                    <table class="table">
                      <thead>
                        <tr>
                          <th>S. No.</th>
                          <th>Edit</th>
                          <th>Heading</th>
                          <th>Description</th>
                          <th>Action</th>

                        </tr>
                      </thead>
                      <tbody>
                        <tr>
                          <td>1</td>
                          <td><i class="fa-regular fa-pen-to-square" style="color:red; font-size:24px"
                          data-toggle="modal" data-target="#exampleModalCenter"></i></td>
                          <td>How do I verify my email?</td>
                          <td>Click the link in the verification email from verify@codepen.io (be sure to check your spam folder or other email tabs if it's not in your inbox). Or, send an email with the subject "Verify" to verify@codepen.io from the email address you use for your CodePen account.</td>
                          <td><i class="fa-regular fa-trash-can" style="color:red; font-size:24px"></i></td>
                        </tr>
<tr>
                          <td>2</td>
                          <td><i class="fa-regular fa-pen-to-square" style="color:red; font-size:24px"
                          data-toggle="modal" data-target="#exampleModalCenter"></i></td>
                          <td>How do I verify my email?</td>
                          <td>Click the link in the verification email from verify@codepen.io (be sure to check your spam folder or other email tabs if it's not in your inbox). Or, send an email with the subject "Verify" to verify@codepen.io from the email address you use for your CodePen account.</td>
                          <td><i class="fa-regular fa-trash-can" style="color:red; font-size:24px"></i></td>
                        </tr>
<tr>
                          <td>3</td>
                          <td><i class="fa-regular fa-pen-to-square" style="color:red; font-size:24px"
                          data-toggle="modal" data-target="#exampleModalCenter"></i></td>
                          <td>How do I verify my email?</td>
                          <td>Click the link in the verification email from verify@codepen.io (be sure to check your spam folder or other email tabs if it's not in your inbox). Or, send an email with the subject "Verify" to verify@codepen.io from the email address you use for your CodePen account.</td>
                          <td><i class="fa-regular fa-trash-can" style="color:red; font-size:24px"></i></td>
                        </tr>

                        <tr>
                          <td>4</td>
                          <td><i class="fa-regular fa-pen-to-square" style="color:red; font-size:24px"
                          data-toggle="modal" data-target="#exampleModalCenter"></i></td>
                          <td>How do I verify my email?</td>
                          <td>Click the link in the verification email from verify@codepen.io (be sure to check your spam folder or other email tabs if it's not in your inbox). Or, send an email with the subject "Verify" to verify@codepen.io from the email address you use for your CodePen account.</td>
                          <td><i class="fa-regular fa-trash-can" style="color:red; font-size:24px"></i></td>
                        </tr>

                        <tr>
                          <td>5</td>
                          <td><i class="fa-regular fa-pen-to-square" style="color:red; font-size:24px"
                          data-toggle="modal" data-target="#exampleModalCenter"></i></td>
                          <td>How do I verify my email?</td>
                          <td>Click the link in the verification email from verify@codepen.io (be sure to check your spam folder or other email tabs if it's not in your inbox). Or, send an email with the subject "Verify" to verify@codepen.io from the email address you use for your CodePen account.</td>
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
                  <h4 class="card-title">Faq Form</h4>
                  <form class="forms-sample">
                    <div class="form-group">
                      <label for="exampleInputName1">Heading</label>
                      <input type="text" class="form-control" id="exampleInputName1" placeholder="Heading">
                    </div>
                    <div class="form-group">
                      <label for="exampleInputEmail3">Description</label>
                      <input type="text" class="form-control" id="exampleInputEmail3" placeholder="Description">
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
                      <label for="exampleInputName1">Heading</label>
                      <input type="text" class="form-control" id="exampleInputName1" placeholder="Heading">
                    </div>
                    <div class="form-group">
                      <label for="exampleInputEmail3">Description</label>
                      <input type="text" class="form-control" id="exampleInputEmail3" placeholder="Description">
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