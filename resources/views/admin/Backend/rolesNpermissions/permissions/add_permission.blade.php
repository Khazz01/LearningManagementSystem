@extends('admin.admin_dashboard')


@section('admin')

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>


<div class="page-content">
				<!--breadcrumb-->
				<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
					<div class="ps-3">
						<nav aria-label="breadcrumb">
							<ol class="breadcrumb mb-0 p-0">
								<li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
								</li>
								<li class="breadcrumb-item active" aria-current="page">Add Permission</li>
							</ol>
						</nav>
					</div>
				</div>
				<!--end breadcrumb-->
                
                <div class="card">
							<div class="card-body p-4">
								<h5 class="mb-4">Add Permission</h5>
								<form id="myForm"  class="row g-3" method="post" action="{{route('add.New.permission')}}">

								@csrf

                                <div class="col-md-6 form-group">
                                    <label for="input1" class="form-label">Permission Name</label>
                                    <input type="text" class="form-control" name="name" id="input1" placeholder="">
									</div>


									<div class="col-md-6 form-group">
										<label for="input1" class="form-label">Group Name</label>
										<select class="form-select mb-3" aria-label="Default select example" name="group_name">
									<option selected="" disabled >Select Group Name</option>
                                    <option value="Category">Category</option>
                                    <option value="Staff">Staff</option>
                                    <option value="Coupon">Coupon</option>
                                    <option value="Setting">Setting</option>
                                    <option value="Orders">Orders</option>
                                    <option value="Report">Report</option>
                                    <option value="Review">Review</option>
                                    <option value="All Users">All Users</option>
                                    <option value="Blog">Blog</option>
                                    <option value="Role and Permission">Role and Permission</option>

								</select>
									</div>

							
									<div class="col-md-12">
										<div class="d-md-flex d-grid align-items-center gap-3">
											<button type="submit" class="btn btn-primary px-4">Save Changes</button>
										</div>
									</div>
								</form>
							</div>
						</div>

</div>

@endsection