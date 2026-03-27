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
								<li class="breadcrumb-item active" aria-current="page">All Permissions</li>
							</ol>
						</nav>
					</div>
					<div class="ms-auto">
					<a href="{{route('add.permission')}}" class="btn btn-primary">Add Permission</a>
					
					&nbsp;<!-- Trigger button -->
					<a href="#" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#importModal">Import</a>
					
					&nbsp; 
					<a href="{{route('export.permission')}}" class="btn btn-success">Export</a>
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
										<th>Permission Name</th>
										<th>Group Name</th>
										<th>Action</th>
									</tr>
								</thead>
								<tbody>
                                    @foreach ($allPermissions as $key=> $item)
									<tr>
                                    <td>{{$key+1}}</td>
										<td>{{$item->name}}</td>
										
										<td>{{$item->group_name}}</td>
										
                                        <td><a href="{{route('edit.permission', $item->id)}}" class="btn btn-info px-5">Edit</a>
                                <a href="{{route('delete.permission', $item->id)}}" class="btn btn-danger px-5" id='delete'>Delete</a></td>
                                    	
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

