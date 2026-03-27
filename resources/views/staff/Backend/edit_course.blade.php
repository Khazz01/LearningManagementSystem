@extends('staff.staff_dashboard')


@section('staff')

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>


<div class="page-content">
				<!--breadcrumb-->
				<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
					<div class="ps-3">
						<nav aria-label="breadcrumb">
							<ol class="breadcrumb mb-0 p-0">
								<li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
								</li>
								<li class="breadcrumb-item active" aria-current="page">Edit Course</li>
							</ol>
						</nav>
					</div>
				</div>
				<!--end breadcrumb-->
                
                <div class="card">
							<div class="card-body p-4">
								<h5 class="mb-4">Edit Course</h5>
								<form id="myForm"  class="row g-3" method="post" action="{{route('update.course')}}" enctype="multipart/form-data">

								@csrf

                                <input type="hidden" name="id" value="{{$course->id}}">
                                
									<div class="col-md-6 form-group">
										<label for="input1" class="form-label">Course Name</label>
										<input type="text" class="form-control" name="name" id="input1" value = "{{$course->course_name}}">
									</div>

                                    <div class="col-md-6 form-group">
										<label for="input1" class="form-label">Course Title</label>
										<input type="text" class="form-control" name="title" id="input1" value = "{{$course->course_title}}">
									</div>

                                    <div class="col-md-6">
                                    <label for="input1" class="form-label">Course Category</label>               
                                    <select class="form-select mb-3" aria-label="Default select example" name="category_id" id="" name="cat_id" id="">
                                    @foreach ($category as $item)
                                    <option value="{{$item->id}}" {{$course->category_id == $item->id? "selected": "" }}>{{$item->name}}</option>
                                    @endforeach
                                    </select> 
									</div>

                                    <div class="col-md-6">
                                    <label for="input1" class="form-label">Sub Category Name</label>
                                    <select class="form-select mb-3" aria-label="Default select example" id="" name="subcategory_id" id="">
                                    @foreach ($subcategory as $item)
                                    <option value="{{$item->id}}" {{$course->subcategory_id == $item->id? "selected": "" }}>{{$item->name}}</option>
                                    @endforeach
                                    </select> 
									</div>

                                    <div class="col-md-6 form-group">
										<label for="input1" class="form-label">Certifications</label>
										<select class="form-select mb-3" aria-label="Default select example" name="certificate" id="">
                                            <option disabled="">Open this select menu</option>
                                            <option value="Yes" {{$course->certificate === "Yes" ? 'selected': ''}}>Yes</option>
                                            <option value="No" {{$course->certificate === "No" ? 'selected': ''}}>No</option>
                                        </select>
									</div>

                                    <div class="col-md-6 form-group">
										<label for="input1" class="form-label">Course Label</label>
										<select class="form-select mb-3" aria-label="Default select example" name="label" id="">
                                            <option>Open this select menu</option>
                                            <option value="Beginner"{{$course->label === "Beginner" ? 'selected': ''}}>Beginner</option>
                                            <option value="Middle" {{$course->label === "Middle" ? 'selected': ''}}>Middle</option>
                                            <option value="Advance" {{$course->label === "Advance" ? 'selected': ''}}>Advance</option>
                                        </select>
									</div>

                                    <div class="col-md-3 form-group">
										<label for="input1" class="form-label">Resources</label>
										<input type="text" class="form-control" name="resources" id="input1" placeholder=""  value ="{{$course->resources}}">
									</div>

                                    <div class="col-md-3 form-group">
										<label for="input1" class="form-label">Course Price </label>
										<input type="text" class="form-control" name="selling_price" id="input1" placeholder=""  value ="{{$course->selling_price}}">
									</div> 

                                    <div class="col-md-3 form-group">
										<label for="input1" class="form-label">Discount Price </label>
										<input type="text" class="form-control" name="discount_price" id="input1" placeholder="" value ="{{$course->discount_price}}">
									</div>

                                    <div class="col-md-3 form-group">
										<label for="input1" class="form-label">Duration </label>
										<input type="text" class="form-control" name="duration" id="input1" placeholder="First Name">
									</div>

                                    <div class="col-md-12 form-group">
										<label for="input1" class="form-label">Course Prerequisites </label>
										<textarea name="prerequisites" class="form-control" id="input11" rows="3">{{$course->prerequisites}}</textarea>
									</div>

                                    <div class="col-md-12 form-group">
										<label for="input1" class="form-label">Course Description </label>
										<textarea name="description" class="form-control" value="$course->description" id="myeditorinstance" rows="3"></textarea>
									</div>

                                    <hr>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-check">
                                                <input type="checkbox" name="bestseller" value="1" class="form-check-input" id="flexCheckDefault" {{$course->bestseller == "1" ? 'checked': ''}}>
                                                <label class="form-check-label" for="flexCheckDefault"> BestSeller</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-check">
                                                <input type="checkbox" name="featured" value="1" class="form-check-input" id="flexCheckDefault" {{$course->featured == "1" ? 'checked': ''}}>
                                                <label class="form-check-label" for="flexCheckDefault"> Featured</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-check">
                                                <input type="checkbox" name="highestrated" value="1" class="form-check-input" id="flexCheckDefault" {{$course->highestrated == "1" ? 'checked': ''}}>
                                                <label class="form-check-label" for="flexCheckDefault"> Highest Rated</label>
                                            </div>
                                        </div>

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

<div class= 'page-content'>
    <div class="card">
        <div class= 'card-body'>
            <form action="{{route('update.course.image')}}" enctype="multipart/form-data" method="post">                
            
            @csrf

            <div class='row'>
                <input type="hidden" name="id" value="{{$course->id}}">
                <input type="hidden" name="old_image" value="{{$course->course_image}}">
           <div class="col-md-6 form-group">
										<label for="input2" class="form-label">Course Image</label>
										<input class="form-control" type="file" name="course_image" id="image">
									</div>
                                    
									<div class="col-md-6">
                                    <img id="showImage" 
     src="{{ $course->course_image ? url($course->course_image) : url('upload/no_image.jpg') }}" 
     alt="img" 
     class="rounded-circle p-1 bg-primary" 
     width="80">

     
									</div>
</div>
                                    <br> <br>
                                    <div class="d-md-flex d-grid align-items-center gap-3">
											<button type="submit" class="btn btn-primary px-4">Save Changes</button>
										</div>
                                    </form>
           </div>            
           </div>
           </div>    

           <div class= 'page-content'>
    <div class="card">
        <div class= 'card-body'>
            <form action="{{route('update.course.video')}}" enctype="multipart/form-data" method="post">                
            
            @csrf

            <div class='row'>
                <input type="hidden" name="id" value="{{$course->id}}">
                <input type="hidden" name="old_video" value="{{$course->video}}">
         <div class="col-md-6 form-group">
										<label for="input1" class="form-label">Course Intro Video</label>
										<input type="file" class="form-control" name="video" id="input1" accept="video/mp4, video/webm">
									</div>
                <div class="col-md-6 form-group">
                    <video width="300" height='150' controls>
                        <source src="{{asset($course->video)}}">
                    </video>
                </div>

</div>
                                    <br>
                                    <div class="d-md-flex d-grid align-items-center gap-3">
											<button type="submit" class="btn btn-primary px-4">Save Changes</button>
										</div>
                                    </form>
           </div>            
           </div>
           </div>

<div class="page-content">
    <div class="card">
        <div class="card-body">
            <form action="{{route('update.course.goals')}}" method="post">                
                @csrf
                <div class="row add_item">
              <div class="form-group col-md-6" style="padding-top: 20px">
              <h3 style="float:left;" >Course Goals</h3>  
              <p style="float:right; visibility:{{  $course_goals->isEmpty() ? 'visible': 'hidden'}}" class="btn btn-success btn-sm addeventmore"><i class="fa fa-plus-circle">Add</i></p>
                 
                

                </div>
<input type="hidden" name="id" value="{{ $course->id }}">
                    @foreach ($course_goals as $key => $item)
                        <div class="whole_extra_item_delete" id="whole_extra_item_delete">
                            <div class="container mt-2">
                                <div class="row">
                                    <!-- Course Goals Input -->
                                    <div class="col-md-6 form-group">
                                        <label for="input1" class="form-label">Goals</label>
                                        <div class="mb-3">
                                            <input type="text" name="course_goals[]" id="goals" class="form-control" value="{{ $item->goal_name }}">
                                        </div>
                                    </div>

                                    <!-- Add/Remove Buttons -->
                                    <div class="form-group col-md-6" style="padding-top: 30px;">
                                        <a class="btn btn-success addeventmore">
                                            <i class="fa fa-plus-circle"></i> Add More..
                                        </a>
                                        <span class="btn btn-danger btn-sm removeeventmore">
                                            <i class="fa fa-minus-circle"></i> Remove
                                        </span>
                                    </div> 
                                </div>
                            </div>
                        </div>  
                    @endforeach
                </div>

                <br>
                <div class="col-md-12">
                    <div class="d-md-flex d-grid align-items-center gap-3">
                        <button type="submit" class="btn btn-primary px-4">Save Changes</button>
                    </div>
                </div>
            </form>
        </div>            
    </div>
</div>

<div style="visibility: hidden">
   <div class="whole_extra_item_add" id="whole_extra_item_add">
      <div class="whole_extra_item_delete" id="whole_extra_item_delete">
         <div class="container mt-2">
            <div class="row">
              
               
               <div class="form-group col-md-6">
                  <label for="goals">Goals</label>
                  <input type="text" name="course_goals[]" id="goals" class="form-control" placeholder="Goals  ">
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

<!-- JavaScript for Adding/Removing Course Goals -->
<script type="text/javascript">
   $(document).ready(function() {
      var counter = 0;

      $(document).on("click", ".addeventmore", function() {
          var whole_extra_item_add = $("#whole_extra_item_add").html();
          $(this).closest(".add_item").append(whole_extra_item_add);
          counter++;
      });

      $(document).on("click", ".removeeventmore", function(event) {
          $(this).closest("#whole_extra_item_delete").remove();
          counter -= 1;
      });
   });
</script>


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

@endsection