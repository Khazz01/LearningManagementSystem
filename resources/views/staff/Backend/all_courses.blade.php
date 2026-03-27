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
								<li class="breadcrumb-item active" aria-current="page">All Courses</li>
							</ol>
						</nav>
					</div>
					<div class="ms-auto">	
					<a href="{{route('add.course')}}" class="btn btn-primary px-5">Add Course</a>			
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
										<th>Image</th>
										<th>Course Name</th>
										<th>Category</th>
										<th>Sub category</th>
                                        <th>Price</th>
                                        <th>Discount</th>
                                        <th>Action</th>
									</tr>
								</thead>
								<tbody>
                                    @foreach ($courseData as $key=> $item)
									<tr>
                                    <td>{{$key+1}}</td>
										
										<td>
                                            <img src="{{asset($item->course_image)}}"style="width: 70px; height:40px;" alt=""> </td>
                                            <td>{{$item->course_name}}</td>
											<td>{{$item['category']['name']}}</td>
											<td>{{$item['sucategory']['name']}}</td>
                                            <td>{{$item->selling_price}}</td>
                                            <td>{{$item->discount_price}}</td>
									
                                        <td><a href="{{route('edit.Course', $item->id)}}" class="btn btn-info" title="edit"><i class="lni lni-eraser"></i></a>
                                <a href="{{route('delete.Course', $item->id)}}" class="btn btn-danger" title="delete" id='delete'><i class="lni lni-trash"></i></a>
								<a href="{{route('course.lecture', $item->id)}}" class="btn btn-warning" title="lecture"><i class="lni lni-list"></i></a></td>
								
                                    	
									</tr>
                                    @endforeach
								</tbody>
							</table>
						</div>
					</div>
				</div>
				
			</div>

@endSection