@extends('admin.admin_dashboard')


@section('admin')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<style>
	.large-checkbox{
		transform: scale(1.5);
	}
</style>
<div class="page-content">
				<!--breadcrumb-->
				<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
					<div class="ps-3">
						<nav aria-label="breadcrumb">
							<ol class="breadcrumb mb-0 p-0">
								<li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
								</li>
								<li class="breadcrumb-item active" aria-current="page">All Students</li>
							</ol>
						</nav>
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
                                        <th> Profile Picture</th>
										<th> Name</th>
                                        <th> Email</th>
                                        <th> Phone</th>
                                        <th>Status</th>
									</tr>
								</thead>
								<tbody>
                                    @foreach ($students as $key=> $item)
									<tr>
                                    <td>{{$key+1}}</td>
                                    <td><img src="{{ (!empty($item->photo))? url('upload/student_images/'.$item->photo) : url('upload/no_image.jpg')  }}" alt="student" class="rounded-circle p-1 bg-primary" width="70"></td>
										<td>{{$item->name}}</td>
                                        <td>
                                        {{$item->email}}</td>
                                     
							  <td>{{$item->phone}}</td>	
                                    <td>
                                        @if($item->UserOnline())
										<span class="badge badge-pill bg-success">Active</span>
										@else
										<span class="badge badge-pill bg-danger">{{ Carbon\Carbon::parse($item->last_seen)->diffForHumans() }}</span>
										@endif
                                    </td>						  
							 </tr>
		  					@endforeach
						
								</tbody>
							</table>
						</div>
					</div>
				</div>
				
</div>



@endsection