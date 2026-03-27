<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Course;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class AdminController extends Controller
{
    Public function AdminDashboard(){
        return view('admin.index');
    }

    public function AdminLogout(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

         $notification = array(
            'message' => 'Logout successful',
            'alert-type'=> 'success'
        );

        return redirect('/admin/login')->with($notification);
    }

    public function AdminLogin(){
        return view('admin.admin_login');
    }
    public function AdminProfile(){
        $id = Auth::user()->id;
        $profileData = User::find($id);
        return view('admin.admin_profile_view', compact('profileData'));
    }

    public function AdminProfileStore(Request $request){
        $id = Auth::user()->id;
        $data = User::find($id);
        $data->name = $request->name;
        $data->email = $request->email;
        $data->username = $request->username;
        $data->phone = $request->phone;
        $data->address = $request->address;

        if ($request->file('photo')) {
            $file = $request->file('photo');
            @unlink(public_path('upload/admin_images/'.$data->photo));
            $filename = date('YmdHi').$file->getClientOriginalName();
            $file->move(public_path('upload/admin_images'),$filename);
            $data['photo']= $filename;
        }

        $data->save();

        $notification = array(
            'message'=> 'Admin Profile Updated Successfully',
            'alert-type'=> 'success'
        );
        return redirect()->back()->with($notification);
    }

    public function AdminPassword(){
        $id = Auth::user()->id;
        $profileData = User::find($id);
        return view('admin.admin_password', compact('profileData'));
    }

    public function AdminChangePass(Request $request){
        $id = Auth::user()->id;
        $data = User::find($id);
        $request->validate([
            'currentPassword' => 'required',
            'newPassword' => 'required|confirmed'
        ]);

        if (!Hash::check($request->currentPassword, $data->password)) {
            $notification = array(
                'message'=> 'Current password does not match!',
                'alert-type'=> 'error'
            );
            return back()->with($notification);
        }
        
        $data->update([
            'password' => Hash::make($request->newPassword)
        ]);
        $notification = array(
            'message'=> 'Password changed successfully',
            'alert-type'=> 'success'
        );
        return back()->with($notification);
    
    }

    //staff
    public function BecomestaffView(){
        return view('frontend.staff.become_staff');
    }

    public function Registerstaff(Request $request){
        $request->validate([
            'name' =>['required', 'string', 'max:255'],
            'username' =>['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            
        ]);

        User::insert([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' =>  Hash::make($request->password),
            'address' => $request->address,
            'phone' => $request->phone,
            'role' => 'staff',
            'status' => '0',
        ]);

        $notification = array(
            'message' => 'staff registered successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('staff.login')->with($notification);
    }

    public function allInstructor(){
        $instructorData = User::where('role', 'staff')->latest()->get();
        return view('admin.backend.staff.all_staff', compact('instructorData'));
    }

    public function UpdateStaffStatus(Request $request){
        $userId = $request->input('user_id');
        $isChecked = $request->input('is_checked', 0);

        $user = User::find($userId);
        if($user){
            $user->status = $isChecked;
            $user->save();
        }

        return response()->json(['message'=> 'Staff Status Updated Successfully']);
    }

    public function allCoursesView(){
        $courses = Course::latest()->get();
        return view('admin.Backend.course.allCourses', compact('courses'));
    }

    public function courseDetails($id){
        $course = Course::find($id);
        return view('admin.Backend.course.courseDetails', compact('course'));
    }

    public function UpdateCourseStatus(Request $request){
        $courseId = $request->input('course_id');
        $isChecked = $request->input('is_checked', 0);

        $course = Course::find($courseId);
        if($course){
            $course->status = $isChecked;
            $course->save();
        }

        return response()->json([
            'message'=> 'Course Status Updated Successfully',
            'items' => $course->status,
            'course_id' => $course->id,
        ]);
    }

    public function AllAdminView(){
        $allAdmin = User::where('role', 'admin')->get();
        return view('admin.Backend.rolesNpermissions.admins.all_admins', compact('allAdmin'));
    }

    public function AddAdminView(){
        $roles = Role::all();
        return view('admin.Backend.rolesNpermissions.admins.add_admin', compact('roles'));
    }

    public function AddNewAdmin(Request $request){
     
            $request->validate([
            'name'=> 'string|required|max:255',
            'password' => 'required|min:8',
            'email'=> 'string|required|email|unique:users',
        ]);

        $admin = new User;
        $admin->name = $request->name;
        $admin->email = $request->email;
        $admin->password = Hash::make($request->password);
        $admin->phone = $request->phone;
        $admin->username = $request->username;
        $admin->role = 'admin';
        $admin->status = '1';

        $admin->save();

        if ($request->role) {
            $admin->assignRole($request->role);
        }

        $notification = array(
            'message' => 'Admin added successfully',
            'alert-type' => 'success',
        );

        return redirect('all/admins/view')->with($notification);
        

    }

    public function EditAdmin($id){
        $admin = User::find($id);
        $roles = Role::all();
        return view('admin.Backend.rolesNpermissions.admins.edit_admin', compact('roles', 'admin'));
    }

    public function UpdateAdmin(Request $request){

         $request->validate([
            'name'=> 'string|required|max:255',
            'email'=> 'string|required|email',
        ]);

            $admin = User::findOrFail($request->id);

        // 2️⃣ Update fields
        $admin->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'username' => $request->username,
            'role' => 'admin',
            'status' => '1',
        ]);

        // 3️⃣ Update role if provided
        if ($request->role) {
            $admin->syncRoles([$request->role]); // syncRoles removes old roles and assigns new
        }

        $notification = array(
            'message' => 'Admin updated successfully',
            'alert-type' => 'success',
        );

        return redirect('all/admins/view')->with($notification);
    }
    
    public function DeleteAdmin($id){
        $user = User::findOrFail($id);

        $user->delete(); // this removes the user AND cleans up roles

        $notification = [
            'message' => 'Admin deleted successfully',
            'alert-type' => 'success',
        ];

        return redirect()->route('all.admins.view')->with($notification);
    }
  
}
