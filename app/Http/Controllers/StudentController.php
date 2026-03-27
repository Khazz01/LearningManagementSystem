<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use app\Models\User;
use App\Models\Course;
use App\Models\Category;
use App\Models\Course_goal;
use App\Models\Wishlist;
use App\Models\Course_lecture;
use App\Models\Course_section;
use Illuminate\Support\Facades\Hash;

class StudentController extends Controller
{

    public function StudentDashboard(){
        return view('frontend.dashboard.index');
    }

    public function StudentLogout(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

         $notification = array(
            'message' => 'Logout successful',
            'alert-type'=> 'success'
        );

        return redirect('login')->with($notification);
    }

    public function StudentProfile(){
        $id = Auth::user()->id;
        $profileData = User::find($id);
        return view('frontend.dashboard.student_profile_view', compact('profileData'));
    }

    public function StudentProfileStore(Request $request){
        $id = Auth::user()->id;
        $data = User::find($id);
        $data->name = $request->name;
        $data->email = $request->email;
        $data->username = $request->username;
        $data->phone = $request->phone;
        $data->address = $request->address;

        if ($request->file('photo')) {
            $file = $request->file('photo');
            @unlink(public_path('upload/student_images/'.$data->photo));
            $filename = date('YmdHi').$file->getClientOriginalName();
            $file->move(public_path('upload/student_images'), $filename);
            $data['photo']= $filename;
        }

        $data->save();

        $notification = array(
            'message'=> 'User Profile Updated Successfully',
            'alert-type'=> 'success'
        );
        return redirect()->back()->with($notification);
    }

    public function StudentPassword(){
        $id = Auth::user()->id;
        $profileData = User::find($id);
        return view('frontend.dashboard.student_password', compact('profileData'));
    }

    public function StudentChangePass(Request $request){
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

    public function StudentWishList(){
        $wishlists = Wishlist::where('user_id', auth()->user()->id)->latest()->get();
        return view('frontend.dashboard.student_bookmarks', compact('wishlists'));

        // $wishlists = Wishlist::with('bookmarks')->where('user_id', Auth::id())->latest()->get();
        // $wishlistQty = $wishlists->count();
        // return response()->json(['wishlists'=> $wishlists, 'wishlistQty'=> $wishlistQty]);
    }

    public function removeBookmark( Request $request, $course_id){
        $wishlist = Wishlist::where('user_id', auth()->user()->id)->where('course_id', $course_id)->delete();
          // Get updated count
        $wishlistQty = Wishlist::where('user_id', auth()->id())->count();
            return response()->json(['success'=> "Course removed from bookmarks", 'wishlistQty'=> $wishlistQty]);
    }
}

