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
								<li class="breadcrumb-item active" aria-current="page">Add Admin</li>
							</ol>
						</nav>
					</div>
				</div>
				<!--end breadcrumb-->
                
                <div class="card">
							<div class="card-body p-4">
								<h5 class="mb-4">Add Admin</h5>
								<form id="myForm"  class="row g-3" method="post" action="{{route('add.new.admin')}}">

								@csrf

                                <div class="col-md-6 form-group">
                                    <label for="input1" class="form-label">Full Name</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" id="input1" placeholder="">
                                    @error('name')
                                    <span class="text-danger">{{$message}}</span>
                                    @enderror
								</div>

                                 <div class="col-md-6 form-group">
                                    <label for="input1" class="form-label"> Email</label>
                                     <input type="text" class="form-control @error('email') is-invalid @enderror" name="email" id="input1" placeholder="">
                                    @error('email')
                                    <span class="text-danger">{{$message}}</span>
                                    @enderror
								</div>

                                 <div class="col-md-6 form-group">
                                    <label for="input1" class="form-label"> Username</label>
                                    <input type="text" class="form-control" name="username" id="input1" placeholder="">
								</div>

                                 <div class="col-md-6 form-group">
                                    <label for="input1" class="form-label">Password</label>
                                    <input type="text" readonly class="form-control @error('password') is-invalid @enderror" name="password" value="Admin123@" id="input1" placeholder="">
                                    @error('password')
                                    <span class="text-danger">{{$message}}</span>
                                    @enderror
								</div>

                                 <div class="col-md-6 form-group">
                                    <label for="input1" class="form-label">Phone</label>
                                    <input type="text" class="form-control" name="phone" id="input1" placeholder="">
								</div>


								<div class="col-md-6 form-group">
                                    <label for="input1" class="form-label">Role Name</label>
                                    <select class="form-select mb-3" aria-label="Default select example"         name="role">
                                        <option selected="" disabled >Select Role</option>
                                        @foreach($roles as $role)
                                        <option value="{{$role->name}}">{{$role->name}}</option>
                                        @endforeach
								    </select>
								</div>

							
									<div class="col-md-12">
										<div class="d-md-flex d-grid align-items-center gap-3">
											<button type="submit" class="btn btn-primary px-4">Add Admin</button>
										</div>
									</div>
								</form>
							</div>
						</div>

</div>

@endsection