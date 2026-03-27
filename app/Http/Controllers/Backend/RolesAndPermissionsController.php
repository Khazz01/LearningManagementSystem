<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Carbon\Carbon;
use App\Exports\PermissionExport;
use App\Imports\PermissionImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\User;
use DB;

class RolesAndPermissionsController extends Controller
{
    //
     public function AllPermissionsView(){
     $allPermissions = Permission::all();
     return view('admin.Backend.rolesNpermissions.permissions.all_permissions', compact('allPermissions'));
    }

    public function AddPemissionView(){
        $groupName = Permission::all();
        return view('admin.Backend.rolesNpermissions.permissions.add_permission');
    }

    public function AddPermission(Request $request){
        Permission::insert([
            'name' => $request->name,
            'group_name' => $request->group_name, 
            'guard_name' => 'web',
            'created_at' => Carbon::now()  
        ]);
        $notifications = array(
            'message' => 'Permission added successfully',
            'alert-type' => 'success',
        );
        return redirect('/all/permissions')->with($notifications);
    }

    public function EditPermissionView($id){
        $permission = Permission::find($id);
        return view('admin.Backend.rolesNpermissions.permissions.edit_permission', compact('permission'));
    }

    public function UpdatePermission(Request $request){
        Permission::find($request->id)->update([
            'name' => $request->name,
            'group_name' => $request->group_name,
        ]);
           $notifications = array(
            'message' => 'Permission updated successfully',
            'alert-type' => 'success',
        );
        return redirect('/all/permissions')->with($notifications);
    }

     public function DeletePermission($id){
        $permission = Permission::find($id)->delete();
           $notifications = array(
            'message' => 'Permission deleted successfully',
            'alert-type' => 'success',
        );
        return redirect('/all/permissions')->with($notifications);
    }

    public function ImportPermission(Request $request){
          $notifications = array(
            'message' => 'Permission imported successfully',
            'alert-type' => 'success',
        );
        Excel::import(new PermissionImport, $request->import_name);
        return back()->with($notifications);
    }

    public function ExportPermission(){
         return Excel::download(new PermissionExport, 'permissions.xlsx');
    }

    public function AllRolesView(){
        $allRoles = Role::all();
        return view('admin.Backend.rolesNpermissions.roles.all_roles', compact('allRoles'));
    }

    public function AddNewRoles(Request $request){
        Role::create([
            'name' => $request->name,
            'guard_name' => 'web',
            'created_at' => Carbon::now(),
        ]);

        $notifications = array(
            'message' => 'Role added successfully',
            'alert-type' => 'success',
        );
        return back()->with($notifications);

    }

    public function UpdateRole(Request $request){

        Role::find($request->id)->update([
            'name' => $request->name,
        ]);

        $notifications = array(
            'message' => 'Role updated successfully',
            'alert-type' => 'success',
        );
        return back()->with($notifications);

    }

    public function DeleteRole($id){
        Role::find($id)->delete();
           $notifications = array(
            'message' => 'Role deleted successfully',
            'alert-type' => 'success',
        );
        return back()->with($notifications);
    }

    public function AllRolesPermission(Request $request){
        $roles = Role::has('permissions')->get();
        return view('admin.Backend.rolesNpermissions.rolesSetup.all_roles_permissions',compact('roles'));
    }

    public function AddRolePermissionView(){
        $allRoles = Role::all();
        $roleHasPermission = DB::table('role_has_permissions')->pluck('role_id')->toArray();
        $getPermissionsGroups = User::getPermissionsGroup();
        $permissions = Permission::orderBy('id','desc')->get();
        return view('admin.Backend.rolesNpermissions.rolesSetup.add_roles_permission', compact('allRoles', 'getPermissionsGroups', 'permissions', 'roleHasPermission'));
    }

    public function AddNewRolePermission(Request $request){

        $data = array();
        $permission = $request->permission_id;

        foreach ($permission as $key => $item) {
            $data['role_id'] = $request->role_id;
            $data['permission_id'] = $item;

            DB::table('role_has_permissions')->insert($data);
        }

         $notifications = array(
            'message' => 'Roles Permission added successfully',
            'alert-type' => 'success',
        );
        return redirect('all/roles/permission')->with($notifications);
    }

    public function EditRolePermission($id){
        $role = Role::find($id);
        $role_id = $role->id;
        $roleHasPermission = DB::table('role_has_permissions')->where('role_id', $role_id)->pluck('permission_id')->toArray();
        $getPermissionsGroups = User::getPermissionsGroup();
        $permissions = Permission::orderBy('id','desc')->get();
        return view('admin.Backend.rolesNpermissions.rolesSetup.edit_roles_permission', compact('role', 'getPermissionsGroups', 'permissions', 'roleHasPermission'));

    }

    public function UpdateRolePermission(Request $request){
        $role = Role::find($request->roleId);
        $role->syncPermissions($request->permission_id); // replaces old permissions with new ones

         $notifications = array(
            'message' => 'Roles Permission updated successfully',
            'alert-type' => 'success',
        );
        return redirect('all/roles/permission')->with($notifications);
    }

    public function DeleteRolePermission($id){
        $role = Role::find($id);
        DB::table('role_has_permissions')->where('role_id', $role->id)->delete();

        $notifications = array(
            'message' => 'Roles Permission deleted successfully',
            'alert-type' => 'success',
        );
        return redirect('all/roles/permission')->with($notifications);
    }
    
}
