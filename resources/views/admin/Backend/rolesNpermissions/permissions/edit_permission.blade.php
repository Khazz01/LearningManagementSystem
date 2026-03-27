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
								<li class="breadcrumb-item active" aria-current="page">Edit Permission</li>
							</ol>
						</nav>
					</div>
				</div>
				<!--end breadcrumb-->
                
                <div class="card">
							<div class="card-body p-4">
								<h5 class="mb-4">Add Permission</h5>
								<form id="myForm"  class="row g-3" method="post" action="{{route('update.permission')}}">

								@csrf

                                <input type="hidden" name="id" value="{{$permission->id}}">

                                <div class="col-md-6 form-group">
                                    <label for="input1" class="form-label">Permission Name</label>
                                    <input type="text" class="form-control" name="name" id="input1" value="{{$permission->name}}">
									</div>


                            <div class="col-md-6 form-group">
                                <label for="input1" class="form-label">Group Name</label>
                                <select class="form-select mb-3" aria-label="Default select example" name="group_name">
                                    <option value="Category" @selected($permission->group_name == 'Category')>
                                        Category</option>
                                    <option value="Staff" @selected($permission->group_name == 'Staff')>Staff</option>
                                    <option value="Coupon" @selected($permission->group_name == 'Coupon')>Coupon</option>
                                    <option value="Setting" {{$permission->group_name =="Setting"? 'selected' : '' }}>Setting</option>
                                    <option value="Orders" @selected($permission->group_name =="Orders")>Orders</option>
                                    <option value="Report" @selected($permission->group_name =="Report")>Report</option>
                                    <option value="Review"@selected($permission->group_name =="Review")>Review</option>
                                    <option value="All Users" @selected($permission->group_name =="All Users")>All Users</option>
                                    <option @selected($permission->group_name =="Blog") value="Blog">Blog</option>
                                    <option @selected($permission->group_name =="Role and Permission") value="Role and Permission">Role and Permission</option>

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