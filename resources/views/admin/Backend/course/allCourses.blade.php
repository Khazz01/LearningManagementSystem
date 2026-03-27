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
								<li class="breadcrumb-item active" aria-current="page">All Courses</li>
							</ol>
						</nav>
					</div>
					<!-- <div class="ms-auto">
					<a href="{{route('add.Category')}}" class="btn btn-primary px-5">Add Category</a>
					</div> -->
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
                                        <th> Image</th>
										<th> Name</th>
                                        <th> Instructor</th>
                                        <th> Category</th>
                                        <th> Price</th>
                                        <th> Details</th>
                                        <th>Status</th>
							            <th>Action</th>
										
									</tr>
								</thead>
								<tbody>
                                    @foreach ($courses as $key=> $item)
                                <tr>
                                    <td>{{$key+1}}</td>
                                    <td><img src="{{asset($item->course_image)}}" style="width: 70px; height:40px;" alt=""></td>
                                    <td>{{$item->course_name}}</td>
                                    <td>
                                    {{$item->staff->name}}</td>
                                    <td>{{$item->category->name}}</td>	
                                    <td>{{ $item->discount_price ? $item->discount_price : $item->selling_price }}</td>
                                    <td><a href="{{route('details.course', $item->id)}}" class="btn btn-info "><i class="lni x3 lni-eye"></i></a></td>
							        <td>
                           
                                    <div class="course-status" data-course-id="{{ $item->id }}"> 
                                        @if ($item->status == 1)
                                            <span class="btn btn-success">Active</span>
                                        @else
                                            <span class="btn btn-danger">InActive</span>
                                        @endif
                                    </div>

                                   
                                    </td>		
							        <td>
                                    <div class="form-check-danger form-check form-switch">
									<input class="form-check-input status-toggle large-checkbox" type="checkbox" id="flexSwitchCheckCheckedDanger" data-course-id="{{$item->id}}" {{$item->status ? 'checked': ''}}>
									<label class="form-check-label" for="flexSwitchCheckCheckedDanger"></label>
								    </div>
                                </td>				  
							    </tr>
		  					@endforeach
						
								</tbody>
							</table>
						</div>
					</div>
				</div>
				
</div>

<script>
    
	$(document).ready(function(){
		$('.status-toggle').on('change', function(){
			var courseId = $(this).data('course-id');
			var isChecked = $(this).is(':checked');

        console.log("Course ID:", courseId); 
        console.log("Checked:", isChecked);

			$.ajax({
				url: "{{route('update.course.status')}}",
				method: "POST",
				data: {
					course_id : courseId,
					is_checked : isChecked ? 1: 0,
					_token : "{{ csrf_token() }}"
				},
				success: function(response){
					toastr.success(response.message);
                    let statusHtml = response.items == 1
                        ? `<span class="btn btn-success">Active</span>`
                        : `<span class="btn btn-danger">InActive</span>`;

                    // 🔥 Update ONLY the matching row (no refresh needed)
                    $('.course-status[data-course-id="' + response.course_id + '"]').html(statusHtml);
                },

				error: function(){
					toastr.error('An error occurred while updating the status.');
				}
			})
		})
	})
</script>
@endsection