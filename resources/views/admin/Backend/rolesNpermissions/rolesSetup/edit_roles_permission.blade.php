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
								<form class="row g-3" method="post" action="{{route('update.role.permissions')}}">

								@csrf

                                    <input type="hidden" value="{{$role->id}}"  name="roleId">

                                    <div class="col-md-6 form-group">
                                    <label for="input1" class="form-label">Role Name</label>
                                    <input type="text" value="{{$role->name}}" disabled  class="form-control" name="role_id" id="input1" placeholder="">
									</div>

                                    <div class="form-check">
                                            <input class="form-check-input allpermission" type="checkbox" value="" id="flexCheckDefault">
                                            <label class="form-check-label" for="flexCheckDefault">Permission All</label>
                                    </div>

                                    <hr>

                                    @foreach($getPermissionsGroups as $key=> $group)

                                    @php
$groupPermissions = $permissions->where('group_name', $group->group_name);
$groupPermission = App\Models\User::roleHasPermission($role, $groupPermissions);
@endphp
                                    <div class="row">
                                         <div class="col-3">

                                         

                                            <div class="form-check">
                                                <input class="form-check-input permission permissionGroup" type="checkbox" value="" id="flexCheckDefault{{$key}}" {{$groupPermission ? 'checked': ''}} data-id="{{$group->group_name}}">
                                                <label class="form-check-label" for="flexCheckDefault{{$key}}">{{$group->group_name}}</label>
                                            </div>

                                         </div> 

                                        

                                         <div class="col-9">
                                                @foreach($permissions->where('group_name', $group->group_name) as $permission)
                                            <div class="form-check">
                                                <input {{in_array($permission->id, $roleHasPermission)? 'checked': ''}} class="form-check-input permission" type="checkbox" value="{{$permission->name}}" name="permission_id[]" id="CheckDefault{{$permission->id}}" data-id="{{$permission->group_name}}">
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