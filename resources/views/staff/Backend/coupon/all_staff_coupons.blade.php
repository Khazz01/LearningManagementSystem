@extends('staff.staff_dashboard')


@section('staff')

<div class="page-content">
				<!--breadcrumb-->
				<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
					<div class="ps-3">
						<nav aria-label="breadcrumb">
							<ol class="breadcrumb mb-0 p-0">
								<li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
								</li>
								<li class="breadcrumb-item active" aria-current="page">All Staff Coupon</li>
							</ol>
						</nav>
					</div>
					<div class="ms-auto">
					<a href="{{route('staff.add.coupon')}}" class="btn btn-primary px-5">Add Coupon</a>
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
										<th>Coupon Name</th>
                                        <th>Course Name</th>
										<th>Coupon Discount</th>
										<th>Coupon Validity</th>
                                        <th>Status</th>
                                        <th>Activate</th>
                                        <th>Action</th>
									</tr>
								</thead>
								<tbody>
                                    @foreach ($coupon as $key=> $item)
									<tr>
                                    <td>{{$key+1}}</td>
										<td>{{$item->coupon_name}}</td>
                                        <td>{{$item->couponCourse->course_name}}</td>
										<td>{{$item->coupon_discount}}</td>
										<td>{{Carbon\Carbon::parse($item->coupon_validity)->format('D, d F Y')}}</td>

                                        <td>
                                            <div class="course-status" data-course-id="{{ $item->id }}"> 
                                                @if ($item->coupon_validity >= Carbon\Carbon::now()->format('Y-m-d'))
                                                    <span class="badge btn-success">Valid</span>
                                                @else
                                                    <span class="badge btn-danger">Invalid</span>
                                                @endif
                                            </div>
                                        </td>		
                                        <td>
                                            <div class="form-check-danger form-check form-switch">
                                                <input class="form-check-input status-toggle large-checkbox" type="checkbox" id="flexSwitchCheckCheckedDanger" data-course-id="{{$item->id}}" {{$item->status ? 'checked': ''}}>
                                                <label class="form-check-label" for="flexSwitchCheckCheckedDanger"></label>
                                            </div>
                                        </td>				  

                                        <td><a href="{{route('edit.staff.Coupon', $item->id)}}" class="btn btn-sm btn-info px-5">Edit</a>
                                        <a href="{{route('delete.staff.Coupon', $item->id)}}" class="btn btn-sm btn-danger px-5" id='delete'>Delete</a></td>
                                    	
									</tr>
                                    @endforeach
								</tbody>
							</table>
						</div>
					</div>
				</div>
				
			</div>



@endsection