@extends('admin.admin_dashboard')


@section('admin')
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
								<li class="breadcrumb-item active" aria-current="page">Add Categories</li>
							</ol>
						</nav>
					</div>
				</div>
				<!--end breadcrumb-->
                
                <div class="card">
							<div class="card-body p-4">
								<h5 class="mb-4">Add Category</h5>
								<form id="myForm"  class="row g-3" method="post" action="{{route('add.New.Category')}}" enctype="multipart/form-data">

								@csrf
									<div class="col-md-6 form-group">
										<label for="input1" class="form-label">Category Name</label>
										<input type="text" class="form-control" name="category_name" id="input1" >
									</div>
									<div class="col-md-6">
									</div>

									<div class="col-md-6 form-group">
										<label for="input2" class="form-label">Category Image</label>
										<input class="form-control" type="file" name="category_image" id="image">
									</div>

									<div class="col-md-6">
										<img id="showImage" src="{{url('upload/no_image.jpg')}}" alt="img" class="rounded-circle p-1 bg-primary" width="80">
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
<script type="text/javascript">
    $(document).ready(function (){
	console.log('ready');
	
        $('#myForm').validate({
            rules: {
                category_name: {
                    required : true,
                }, 

				category_image: {
                    required : true,
                }, 
                
            },
            messages :{
                category_name: {
                    required : 'Please Enter Category Name',
                }, 
				category_image: {
                    required : 'Please add a Category Image',
                }, 
                 

            },
            errorElement : 'span', 
            errorPlacement: function (error,element) {
                error.addClass('invalid-feedback');
                element.closest('.form-group').append(error);
            },
            highlight : function(element, errorClass, validClass){
                $(element).addClass('is-invalid');
            },
            unhighlight : function(element, errorClass, validClass){
                $(element).removeClass('is-invalid');
            },
        });
    });
    
</script>
@endsection