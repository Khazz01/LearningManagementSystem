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
								<li class="breadcrumb-item active" aria-current="page">All Roles</li>
							</ol>
						</nav>
					</div>
					<div class="ms-auto">
					<a href="#" data-bs-toggle="modal" data-bs-target="#AddRolesModal" class="btn btn-primary">Add Roles</a>
					
					<!-- &nbsp;Trigger button -->
					<!-- <a href="#" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#EditRolesModal">Import</a>
					
					&nbsp; 
					<a href="{{route('export.permission')}}" class="btn btn-success">Export</a> -->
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
										<th>Role Name</th>
										<th>Action</th>
									</tr>
								</thead>
								<tbody>
                                    @foreach ($allRoles as $key=> $item)
									<tr>
                                    <td>{{$key+1}}</td>
										<td>{{$item->name}}</td>
										
                                        <td><a href="#" data-bs-toggle="modal" data-bs-target="#EditRolesModal{{$item->id}}" class="btn btn-info px-5">Edit</a>
                                        <a href="{{route('delete.role', $item->id)}}" class="btn btn-danger px-5" id='delete'>Delete</a></td>
                                    	
									</tr>
                                    @endforeach
								</tbody>
							</table>
						</div>
					</div>
				</div>
				
			</div>


<!-- Modal -->
<div class="modal fade" id="AddRolesModal" tabindex="-1" aria-labelledby="AddRolesModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
    
      <div class="modal-header">
        <h5 class="modal-title" id="importModalLabel">Add Role</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      
      <div class="modal-body">
        <form id="myForm" class="row g-3" method="post" action="{{route('add.roles')}}">
          @csrf
          <div class="col-md-12 form-group">
            <label for="input1" class="form-label">Role Name</label>
            <input type="text" class="form-control" name="name" id="input1">
          </div>
        </form>
      </div>
      
      <div class="modal-footer">
        <button type="submit" form="myForm" class="btn btn-primary">Add</button>
      </div>
      
    </div>
  </div>
</div>

@foreach($allRoles as $key=> $item)
<div class="modal fade" id="EditRolesModal{{$item->id}}" tabindex="-1" aria-labelledby="EditRolesModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
    
      <div class="modal-header">
        <h5 class="modal-title" id="importModalLabel">Edit Role</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      
      <div class="modal-body">
        <form class="row g-3" method="post" action="{{route('update.role')}}">
          @csrf
          
          <input type="hidden" name="id" value="{{$item->id}}">
          <div class="col-md-12 form-group">
            <label for="input1" class="form-label">Role Name</label>
            <input type="text" class="form-control" name="name" value="{{$item->name}}" id="input1">
          </div>
      </div>
      
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Update</button>
      </div>
      </form>
    </div>
  </div>
</div>
@endforeach

@endsection

