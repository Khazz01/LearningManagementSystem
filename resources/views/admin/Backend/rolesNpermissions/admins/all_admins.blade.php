@extends('admin.admin_dashboard')


@section('admin')

<div class="page-content">
				<!--breadcrumb-->
				<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
					<div class="ps-3">
						<nav aria-label="breadcrumb">
							<ol class="breadcrumb mb-0 p-0">
								<li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
								</li>
								<li class="breadcrumb-item active" aria-current="page">All Admins</li>
							</ol>
						</nav>
					</div>
					<div class="ms-auto">
					<a href="{{route('add.admin')}}" class="btn btn-primary">Add Admin</a>
					</div>
					
				</div>
				<!--end breadcrumb-->

				<hr/>
				<div class="card">
					<div class="card-body">
						<div class="table-responsive">
							<table id="example" class="table table-striped table-bordered" style="width:100%">
								<thead>
									<tr>
                                    <th>S/N</th>
										<th> Name</th>
										<th>Image</th>
                                        <th> Email</th>
                                        <th> Phone</th>
                                        <th> Role</th>
										<th>Action</th>
									</tr>
								</thead>
								<tbody>
                                    @foreach ($allAdmin as $key=> $item)
									<tr>
                                    <td>{{$key+1}}</td>
										<td>{{$item->name}}</td>
										
										<td><img src="{{$item->photo ? url('upload/admin_images/'.$item->photo) : url('upload/no_image.jpg')}}" style="width: 70px; height:40px;" alt=""></td>
										<td>{{$item->email}}</td>
                                        <td>{{$item->phone}}</td>
                                        
                                        <td>
                                        @foreach($item->roles as $role)
                                        <span class="badge bg-info">{{ $role->name }}</span>
                                        @endforeach
                                        </td>
                                        <td><a href="{{route('edit.admin', $item->id)}}" class="btn btn-info px-5">Edit</a>
                                <a href="{{route('delete.admin', $item->id)}}" class="btn btn-danger px-5" id='delete'>Delete</a></td>
                                    	
									</tr>
                                    @endforeach
								</tbody>
							</table>
						</div>
					</div>
				</div>
				
			</div>


<!-- Modal -->
<div class="modal fade" id="importModal" tabindex="-1" aria-labelledby="importModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
    
      <div class="modal-header">
        <h5 class="modal-title" id="importModalLabel">Import Permission</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      
      <div class="modal-body">
        <form id="myForm" class="row g-3" method="post" action="{{ route('import.permission') }}" enctype="multipart/form-data">
          @csrf
          <div class="col-md-12 form-group">
            <label for="input1" class="form-label">Select File</label>
            <input type="file" class="form-control" name="import_name" id="input1">
          </div>
        </form>
      </div>
      
      <div class="modal-footer">
        <button type="submit" form="myForm" class="btn btn-primary">Upload</button>
      </div>
      
    </div>
  </div>
</div>

@endsection

