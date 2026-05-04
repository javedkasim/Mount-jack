@extends('admin.components.layouts')
@section('content')


     <div class="main-panel">
     <div class="content-wrapper">

     <div class="row">
      

     <div class="col-lg-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
  <span style="display:flex; justify-content:space-between">
                <h4 class="card-title">About us Page</h4>
  <!-- <i class="fa-solid fa-plus" 
  style="background: red;color: white;padding: 4px;border-radius: 50%;font-size: 26px;" 
  data-toggle="modal" data-target="#exampleModal"></i> -->
        </span>          <div class="table-responsive">
                    <table class="table">
                      <thead>
                        <tr>
                          <th>Edit</th>
                          <th>Heading</th>
                          <th>Description</th>
                          <th>Image</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr>
                          <td><i class="fa-regular fa-pen-to-square" style="color:red; font-size:24px"
                          data-toggle="modal" data-target="#exampleModalCenter"></i></td>
                          <td>Wrap Text Around a Circle</td>
                          <td>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</td>
                          <td>Image</tr>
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
                  <h4 class="card-title">About us Form Edit</h4>
                   <form class="forms-sample">
                    <div class="form-group">
                      <label for="exampleInputName1">Heading</label>
                      <input type="text" class="form-control" id="exampleInputName1" placeholder="Heading">
                    </div>
                    <div class="form-group">
                      <label for="exampleInputEmail3">Description</label>
                      <input type="text" class="form-control" id="exampleInputEmail3" placeholder="Description">
                    </div>
                   
                    
                   
                     <div class="form-group">
                      <label for="exampleInputCity1">Image</label>
                      <input type="file" class="form-control" id="exampleInputCity1">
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