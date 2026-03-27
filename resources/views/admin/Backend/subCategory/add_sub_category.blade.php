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
								<li class="breadcrumb-item active" aria-current="page">Add Sub Categories</li>
							</ol>
						</nav>
					</div>
				</div>
				<!--end breadcrumb-->
                
                <div class="card">
							<div class="card-body p-4">
								<h5 class="mb-4">Add Sub Category</h5>
								<form id="myForm"  class="row g-3" method="post" action="{{route('add.New.Sub.Category')}}" enctype="multipart/form-data">

								@csrf
									<div class="col-md-6 form-group">
										<label for="input1" class="form-label">Category Name</label>
										<select class="form-select mb-3" aria-label="Default select example" name="category_id">
									<option selected="" disabled >Select Category</option>
                                    @foreach ($categoryData as $item)

									<option value="{{$item->id}}">{{$item->name}}</option>

                                    @endforeach
								</select>
									</div>

									<div class="col-md-6 form-group">
                                    <label for="input1" class="form-label">Sub Category Name</label>
                                    <input type="text" class="form-control" name="subcategory_name" id="input1" placeholder="">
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
        $('#myForm').validate({
            rules: {
                category_id: {
                    required : true,
                }, 

				subcategory_name: {
                    required : true,
                }, 
                
            },
            messages :{
                category_id: {
                    required : 'Please Select a Category',
                }, 
				subcategory_name: {
                    required : 'Please Enter a Sub Category Name',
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