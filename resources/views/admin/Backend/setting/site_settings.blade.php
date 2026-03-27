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
								<li class="breadcrumb-item active" aria-current="page">Update SMTP settings</li>
							</ol>
						</nav>
					</div>
				</div>
				<!--end breadcrumb-->
                
                <div class="card">
							<div class="card-body p-4">
								<h5 class="mb-4">Edit Website Settings</h5>
							    <form id="myForm" enctype="multipart/form-data" class="row g-3" method="post" action="{{route('update.siteSettings')}}">

								    @csrf

									<div class="col-md-6 form-group">
										<label for="input1" class="form-label">Phone number </label>
										<input type="text" class="form-control" name="phone" id="input1" value = "{{$siteSettings?->phone}}">
									</div>

                                    <div class="col-md-6 form-group">
										<label for="input1" class="form-label">Email </label>
										<input type="text" class="form-control" name="email" id="input1" value = "{{$siteSettings?->email}}">
									</div>
                                    
                                    <div class="col-md-6 form-group">
										<label for="input1" class="form-label">Facebook Link </label>
										<input type="text" class="form-control" name="facebook" id="input1" value = "{{$siteSettings?->facebook}}">
									</div>
                                    
                                    <div class="col-md-6 form-group">
										<label for="input1" class="form-label">X link </label>
										<input type="text" class="form-control" name="twitter" id="input1" value = "{{$siteSettings?->X}}">
									</div>

                                    <div class="col-md-6 form-group">
										<label for="input1" class="form-label">Instagram link </label>
										<input type="text" class="form-control" name="instagram" id="input1" value = "{{$siteSettings?->instagram}}">
									</div>
                                    
                                    <div class="col-md-6 form-group">
										<label for="input1" class="form-label">Copyright </label>
										<input type="text" class="form-control" name="copyright" id="input1" value = "{{$siteSettings?->copyright}}">
									</div>

                                    <div class="col-md-6 form-group">
										<label for="input2" class="form-label">Logo</label>
										<input class="form-control" type="file" name="logo" id="image">
									</div>

									<div class="col-md-6">
                                        <img id="showImage"
                                        src="{{ $siteSettings?->logo ? asset($siteSettings->logo) : asset('upload/no_image.jpg') }}"
                                        alt="Logo"
                                        class="rounded-circle p-1 bg-primary"
                                        width="80">
									</div>

                                    
                                     <div class="col-md-12 form-group">
										<label for="input1" class="form-label">Address </label>
										<input type="text" class="form-control" name="address" id="input1" value = "{{$siteSettings?->address}}">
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

    <script type="text/javascript">
        $(document).ready(function(){
            $('#image').change(function(e){
                var profileImg = new FileReader();
                profileImg.onload = function(e){
                    $('#showImage').attr('src', e.target.result)
                    console.log(e.target.result)
                }
                profileImg.readAsDataURL(e.target.files['0']);
            })
        })
    </script>
@endsection