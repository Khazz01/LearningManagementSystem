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
								<li class="breadcrumb-item active" aria-current="page">All Staffs</li>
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
                                        <th> Course</th>
                                        <th> Student</th>
                                        <th> Rating</th>
                                        <th> Review</th>
                                        <th>Status</th>
							            <th>Action</th>
									</tr>
								</thead>
								<tbody>
                                    @foreach ($reviews as $key=> $item)
									<tr>
                                    <td>{{$key+1}}</td>
                                        <td>
                                        {{$item->course->course_title}}</td>
                                        <td>{{$item->userReview->name}}</td>




							        <td class="review-stars">
    @for ($i = 1; $i <= 5; $i++)
        @if ($i <= $item->rating)
            <span class="bx bxs-star text-warning"></span>
        @else
            <span class="bx bxs-star text-secondary"></span>
        @endif
    @endfor
</td>



                                <td style="max-width:200px; word-wrap: break-word; white-space: normal;">
                                  {{ $item->comment }}
                                </td>
							  <td class="status-toggled{{$item->id}}">
								@if ($item->status == 1)
									<span class="btn btn-success">Active</span>
									@else
									<span class="btn btn-danger">InActive</span>
								@endif
							  </td>		
							  <td><div class="form-check-danger form-check form-switch">
									<input class="form-check-input status-toggle large-checkbox" type="checkbox" id="flexSwitchCheckCheckedDanger" data-user-id="{{$item->id}}" {{$item->status ? 'checked': ''}}>
									<label class="form-check-label" for="flexSwitchCheckCheckedDanger"></label>
								</div></td>				  
							 </tr>
		  					@endforeach
						
								</tbody>
							</table>
						</div>
					</div>
				</div>
				
</div>

<script type="text/javascript">
	$(document).ready(function(){
		$('.status-toggle').on('change', function(){
			var reviewId = $(this).data('user-id');
			var isChecked = $(this).is(':checked');
            var active = $('.status-toggled'+reviewId);

        console.log("review ID:", reviewId); 
        console.log("Checked:", isChecked);

			$.ajax({
				url: "{{route('update.reviews.status')}}",
				method: "POST",
				data: {
					review_id : reviewId,
					is_checked : isChecked ? 1: 0,
					_token : "{{ csrf_token() }}"
				},
				success: function(response){
					toastr.success(response.message);
                    if (isChecked == true) {
                        active.html('<span class="btn btn-success">Active</span>')
                    }else{
                        active.html('<span class="btn btn-danger">InActive</span>')
                    }
				},
				error: function(){
					toastr.error('An error occurred while updating the status.');
				}
			})
		})
	})
</script>


@endsection