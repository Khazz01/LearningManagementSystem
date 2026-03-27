@extends('staff.staff_dashboard')


@section('staff')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>


<div class="page-content">
				<!--breadcrumb-->
				<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
					<div class="ps-3">
						<nav aria-label="breadcrumb">
							<ol class="breadcrumb mb-0 p-0">
								<li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
								</li>
								<li class="breadcrumb-item active" aria-current="page">Edit Staff Coupon</li>
							</ol>
						</nav>
					</div>
				</div>
				<!--end breadcrumb-->
                
                <div class="card">
							<div class="card-body p-4">
								<h5 class="mb-4">Edit staff Coupon</h5>
								<form id="myForm"  class="row g-3" method="post" action="{{route('update.staff.Coupon')}}">

								@csrf
									<div class="col-md-6 form-group">
										<label for="input1" class="form-label">Coupon Name</label>
										<input type="text" class="form-control" value="{{$coupon->coupon_name}}" name="coupon_name" id="input1" >
                                         @error('coupon_name')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
									</div>
                                    
                                    <div class="col-md-6 form-group">
										<label for="input1" class="form-label">Course Name</label>
										            <select name='course_id' class="form-select mb-3" aria-label="Default select example">
                                                        
                                                        @foreach($courses as $item)
                                                        <option {{$item->id== $coupon->course_id ? 'selected' : ''}}  value="{{$item->id}}">{{$item->course_name}}</option>
                                                        @endforeach
                                                    </select>
                                            @error('course_id')
                                                <span class="text-danger">{{$message}}</span>
                                            @enderror    
									</div>


									<div class="col-md-6 form-group">
										<label for="input1" class="form-label">Coupon Discount</label>
										<input type="text" class="form-control" value="{{$coupon->coupon_discount}}" name="coupon_discount" >
                                         @error('coupon_discount')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
									</div>

									<div class="col-md-6 form-group">
										<label for="input1" class="form-label">Coupon Validity</label>
										<input type="date" value="{{$coupon->coupon_validity}}" min="{{Carbon\Carbon::now()->format('Y-m-d')}}" class="form-control" name="coupon_validity" >
                                        @error('coupon_validity')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
									</div>

                                    
									<div class="col-md-6">
										<div class="d-md-flex d-grid align-items-center gap-3">
											<button type="submit" class="btn btn-primary px-4">Save Changes</button>
										</div>
									</div>

                                    <div class="col-md-6" >
                                        <input type="hidden" value="{{$coupon->id}}" name="id" >
                                    </div>
                                    
								</form>
							</div>
						</div>

</div>


@endsection