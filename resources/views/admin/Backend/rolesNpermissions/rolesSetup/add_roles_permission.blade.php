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
								<li class="breadcrumb-item active" aria-current="page">Add Roles Permission</li>
							</ol>
						</nav>
					</div>
				</div>
				<!--end breadcrumb-->
                
                <div class="card">
							<div class="card-body p-4">
								<h5 class="mb-4">Add Roles Permission</h5>
								<form class="row g-3" method="post" action="{{route('add.new.roles.permission')}}">

								@csrf

									<div class="col-md-6 form-group">
										<label for="input1" class="form-label">Role Name</label>
										<select class="form-select mb-3" aria-label="Default select example" name="role_id">
                                        <option selected="" disabled >Select Role</option>
                                        @foreach($allRoles as $role)
                                        <option {{in_array($role->id, $roleHasPermission)? 'disabled' : ''}} value="{{$role->id}}">{{$role->name}}</option>
                                        @endforeach
                                        </select>
									</div>

                                    <div class="form-check">
                                            <input class="form-check-input allpermission" type="checkbox" value="" id="flexCheckDefault">
                                            <label class="form-check-label" for="flexCheckDefault">Permission All</label>
                                    </div>

                                    <hr>

                                    @foreach($getPermissionsGroups as $key=> $group)
                                    <div class="row">
                                         <div class="col-3">

                                            <div class="form-check">
                                                <input class="form-check-input permission permissionGroup" type="checkbox" value="" id="flexCheckDefault{{$key}}" data-id="{{$group->group_name}}">
                                                <label class="form-check-label" for="flexCheckDefault{{$key}}">{{$group->group_name}}</label>
                                            </div>

                                         </div> 

                                        

                                         <div class="col-9">
                                                @foreach($permissions->where('group_name', $group->group_name) as $permission)
                                            <div class="form-check">
                                                <input class="form-check-input permission" type="checkbox" value="{{$permission->id}}" name="permission_id[]" id="CheckDefault{{$permission->id}}" data-id="{{$permission->group_name}}">
                                                <label class="form-check-label" for="CheckDefault{{$permission->id}}">{{$permission->name}}</label>
                                            </div>
                                                @endforeach
                                                <br>

                                         </div>
                                         
                                    </div>
                                    <br><br>
                                    @endforeach



							
									<div class="col-md-12">
										<div class="d-md-flex d-grid align-items-center gap-3">
											<button type="submit" class="btn btn-primary px-4">Save Changes</button>
										</div>
									</div>
								</form>
							</div>
						</div>

</div>
<script>
   $(document).ready(function(){

    $('.allpermission').on('click', function(){

        let checked = $(this).is(':checked');

        $('.form-check-input[type="checkbox"]').prop('checked', checked);

    });

    $('.permission[type="checkbox"]').on('click', function(){
        let checked = $('.allpermission').is(':checked')

        if (checked == true) {
             $('.allpermission').prop('checked', false);
        }

    });

    // let permissionGroup = $('.permissionGroup').attr('data-id');
    // let permission = $('.permission').attr('data-id');

    
    
$('.permissionGroup').on('click', function(){

    let groupId = $(this).data('id');
    let checked = $(this).is(':checked');
    console.log(groupId + '=' + checked);

    $('.permission').each(function(){

        if($(this).data('id') == groupId){
            $(this).prop('checked', checked);
        }
         console.log($(this).data('id'));
    });

});
    

});
</script>
@endsection