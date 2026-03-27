@extends('staff.staff_dashboard')


@section('staff')

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<!-- <script src="https://cdn.tiny.cloud/1/fgs9r0xhsisqfcsig8fk0agbsfj80rwenfmnvndbturmgqkf/tinymce/7/tinymce.min.js" referrerpolicy="origin"></script> -->
<!-- <script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/7/tinymce.min.js" referrerpolicy="origin"></script> -->
 <!-- Place the first <script> tag in your HTML's <head> -->
<script src="https://cdn.tiny.cloud/1/fgs9r0xhsisqfcsig8fk0agbsfj80rwenfmnvndbturmgqkf/tinymce/7/tinymce.min.js" referrerpolicy="origin"></script>

<!-- Place the following <script> and <textarea> tags your HTML's <body> -->






<div class="page-content">
				<!--breadcrumb-->
				<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
					<div class="ps-3">
						<nav aria-label="breadcrumb">
							<ol class="breadcrumb mb-0 p-0">
								<li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
								</li>
								<li class="breadcrumb-item active" aria-current="page">Add Courses</li>
							</ol>
						</nav>
					</div>
				</div>
				<!--end breadcrumb-->
                
                <div class="card">
                @if (session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif
							<div class="card-body p-4">
								<h5 class="mb-4">Add Courses</h5>
								<form id="myForm"  class="row g-3" method="post" action="{{route('store.course')}}" enctype="multipart/form-data">

								@csrf
									<div class="col-md-6 form-group">
										<label for="input1" class="form-label">Course Name</label>
										<input type="text" class="form-control" name="course_name" id="input1" placeholder="">
									</div>

                                    <div class="col-md-6 form-group">
										<label for="input1" class="form-label">Course Title</label>
										<input type="text" class="form-control" name="course_title" id="input1" placeholder="">
									</div>

                                    <div class="col-md-6 form-group">
										<label for="input2" class="form-label">Course Image</label>
										<input class="form-control" type="file" name="course_image" id="image">
									</div>
                                   
									<div class="col-md-6">
										<img id="showImage" src="{{url('upload/no_image.jpg')}}" alt="img" class="rounded-circle p-1 bg-primary" width="80">
									</div>

                                    <div class="col-md-6 form-group">
										<label for="input1" class="form-label">Course Intro Video</label>
										<input type="file" class="form-control" name="video" id="input1" accept="video/mp4, video/webm">
									</div>

                                    <div class="col-md-6 form-group">
									</div>

                                    <div class="col-md-6 form-group">
										<label for="input1" class="form-label">Course Category </label>
										<select class="form-select mb-3" aria-label="Default select example" name="category_id">
									<option selected="" disabled >Select Category</option>
                                    @foreach ($categories as $item)

									<option value="{{$item->id}}">{{$item->name}}</option>

                                    @endforeach
								</select>
									</div>

                                    <div class="col-md-6 form-group">
										<label for="input1" class="form-label">Course Subcategory </label>
										<select class="form-select mb-3" aria-label="Default select example" name="subcategory_id">
									<option> </option>
								</select>
									</div>

                                    <div class="col-md-6 form-group">
										<label for="input1" class="form-label">Certifications</label>
										<select class="form-select mb-3" aria-label="Default select example" name="certificate" id="">
                                            <option selected="">Open this select menu</option>
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                        </select>
									</div>

                                    <div class="col-md-6 form-group">
										<label for="input1" class="form-label">Course Label</label>
										<select class="form-select mb-3" aria-label="Default select example" name="label" id="">
                                            <option selected="">Open this select menu</option>
                                            <option value="Beginner">Beginner</option>
                                            <option value="Middle">Middle</option>
                                            <option value="Advance">Advance</option>
                                        </select>
									</div>

                                    <div class="col-md-3 form-group">
										<label for="input1" class="form-label">Resources</label>
										<input type="text" class="form-control" name="resources" id="input1" placeholder="First Name">
									</div>

                                    <div class="col-md-3 form-group">
										<label for="input1" class="form-label">Course Price </label>
										<input type="text" class="form-control" name="selling_price" id="input1" placeholder="First Name">
									</div> 

                                    <div class="col-md-3 form-group">
										<label for="input1" class="form-label">Discount Price </label>
										<input type="text" class="form-control" name="discount_price" id="input1" placeholder="First Name">
									</div>

                                    <div class="col-md-3 form-group">
										<label for="input1" class="form-label">Duration </label>
										<input type="text" class="form-control" name="duration" id="input1" placeholder="First Name">
									</div>

                                    <div class="col-md-12 form-group">
										<label for="input1" class="form-label">Course Prerequisites </label>
										<textarea name="Prerequisites" class="form-control" id="input11" rows="3"></textarea>
									</div>

                                    <div class="col-md-12 form-group">
										<label for="input1" class="form-label">Course Description </label>
										<textarea id="description" name="description" class="form-control" rows="3"></textarea>
									</div>

                                    <hr>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-check">
                                                <input type="checkbox" name="bestseller" value="1" class="form-check-input" id="flexCheckDefault">
                                                <label class="form-check-label" for="flexCheckDefault"> BestSeller</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-check">
                                                <input type="checkbox" name="featured" value="1" class="form-check-input" id="flexCheckDefault">
                                                <label class="form-check-label" for="flexCheckDefault"> Featured</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-check">
                                                <input type="checkbox" name="highestrated" value="1" class="form-check-input" id="flexCheckDefault">
                                                <label class="form-check-label" for="flexCheckDefault"> Highest Rated</label>
                                            </div>
                                        </div>

                                    </div>

									<h3> Course Goals</h3>
									<!--   //////////// Goal Option /////////////// -->

        <div class="row add_item">
        
        <div class="col-md-6">
              <div class="mb-3">
                    <label for="goals" class="form-label"> Goals </label>
                    <input type="text" name="course_goals[]" id="goals" class="form-control" placeholder="Goals ">
              </div>
        </div>
        <div class="form-group col-md-6" style="padding-top: 30px;">
              <a class="btn btn-success addeventmore"><i class="fa fa-plus-circle"></i> Add More..</a>
        </div>
 </div> <!---end row-->
									

									<div class="col-md-12">
										<div class="d-md-flex d-grid align-items-center gap-3">
											<button type="submit" class="btn btn-primary px-4">Save</button>
										</div>
									</div>
								</form>
							</div>
						</div>

</div>

 <!--========== Start of add multiple class with ajax ==============-->
 <div style="visibility: hidden">
   <div class="whole_extra_item_add" id="whole_extra_item_add">
      <div class="whole_extra_item_delete" id="whole_extra_item_delete">
         <div class="container mt-2">
            <div class="row">
              
               
               <div class="form-group col-md-6">
                  <label for="goals">Goals</label>
                  <input type="text" name="course_goals[]" id="goals" class="form-control" placeholder="Goals">
               </div>
               <div class="form-group col-md-6" style="padding-top: 20px">
                  <span class="btn btn-success btn-sm addeventmore"><i class="fa fa-plus-circle">Add</i></span>
                  <span class="btn btn-danger btn-sm removeeventmore"><i class="fa fa-minus-circle">Remove</i></span>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>      

 
<!----For Section-------->
<script type="text/javascript">
   $(document).ready(function(){
      var counter = 0;
      $(document).on("click",".addeventmore",function(){
            var whole_extra_item_add = $("#whole_extra_item_add").html();
            $(this).closest(".add_item").append(whole_extra_item_add);
            counter++;
      });
      $(document).on("click",".removeeventmore",function(event){
            $(this).closest("#whole_extra_item_delete").remove();
            counter -= 1
      });
   });
</script>
<!--========== End of add multiple class with ajax ==============-->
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
                course_name: {
                    required : true,
                }, 

				course_title: {
                    required : true,
                }, 
                
            },
            messages :{
                course_name: {
                    required : 'Please Enter Course Name',
                }, 
				course_title: {
                    required : 'Please Enter the Course Title ',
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

<script type="text/javascript">
        
        $(document).ready(function(){
            $('select[name="category_id"]').on('change', function(){
                var category_id = $(this).val();
                if (category_id) {
                    $.ajax({
                        url: "{{ url('/subcategory/ajax') }}/"+category_id,
                        type: "GET",
                        dataType:"json",
                        success:function(data){
                            $('select[name="subcategory_id"]').html('');
                            var d =$('select[name="subcategory_id"]').empty();
                            $.each(data, function(key, value){
                                $('select[name="subcategory_id"]').append('<option value="'+ value.id + '">' + value.name + '</option>');
                            });
                        },

                    });
                } else {
                    alert('danger');
                }
            });
        });

  </script>

<!-- <script>
  document.addEventListener("DOMContentLoaded", function() {
    tinymce.init({
      selector: 'textarea#description',
      api_key: 'fgs9r0xhsisqfcsig8fk0agbsfj80rwenfmnvndbturmgqkf',
      plugins: 'code table lists',
      toolbar: 'undo redo | blocks | bold italic | alignleft aligncenter alignright | indent outdent | bullist numlist | code | table'
  });
</script> -->
<script>
  tinymce.init({
    selector: 'textarea#descriptions',
    plugins: [
      // Core editing features
      'anchor', 'autolink', 'charmap', 'codesample', 'emoticons', 'image', 'link', 'lists', 'media', 'searchreplace', 'table', 'visualblocks', 'wordcount',
      // Your account includes a free trial of TinyMCE premium features
      // Try the most popular premium features until Apr 12, 2025:
      'checklist', 'mediaembed', 'casechange', 'formatpainter', 'pageembed', 'a11ychecker', 'tinymcespellchecker', 'permanentpen', 'powerpaste', 'advtable', 'advcode', 'editimage', 'advtemplate', 'ai', 'mentions', 'tinycomments', 'tableofcontents', 'footnotes', 'mergetags', 'autocorrect', 'typography', 'inlinecss', 'markdown','importword', 'exportword', 'exportpdf'
    ],
    toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | link image media table mergetags | addcomment showcomments | spellcheckdialog a11ycheck typography | align lineheight | checklist numlist bullist indent outdent | emoticons charmap | removeformat',
    tinycomments_mode: 'embedded',
    tinycomments_author: 'Author name',
    mergetags_list: [
      { value: 'First.Name', title: 'First Name' },
      { value: 'Email', title: 'Email' },
    ],
    ai_request: (request, respondWith) => respondWith.string(() => Promise.reject('See docs to implement AI Assistant')),
  });
</script>
@endsection