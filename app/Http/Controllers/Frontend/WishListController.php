<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Course;
use App\Models\Category;
use App\Models\SubCategory;
use App\Models\WishList;
use Illuminate\Support\Facades\Hash;
use Intervention\Image\Drivers\Imagick;
use Intervention\Image\ImageManager;
use Carbon\Carbon;

class WishListController extends Controller
{
    public function AddToWishList(Request $request, $course_id){
        
        if (auth()->check()) {
            
            if(auth()->user()->role === 'student'){
                $exists = WishList::where('course_id', $course_id)->where('user_id', auth()->id())->exists();

                if(!$exists){
                    WishList::create([
                        'user_id' => auth()->user()->id,
                        'course_id' => $course_id,
                        'created_at' => Carbon::now(),
                    ]);
                return response()->json(['message' => 'Course successfully added to wishlist',
                    'alert-type' => 'success']);

                // return response()->json(['success' => "Course added successfully to Wishlist"]);
                }
                else{
                $notification = array(
                    'message' => 'Course already in wishlist',
                    'alert-type' => 'error',
                );
                return response()->json($notification);
                // return response()->json(['error' => "Course already in wishlist"]);
                }
            }
            else{
                $notification = array(
                    'message' => 'Log in with a student account',
                    'alert-type' => 'error',
                );
                return response()->json($notification);   
            }
            
        }else{
            $notification = array(
                'message' => 'You are currently not Logged in',
                'alert-type' => 'error',
            );
            return response()->json($notification);
        }
       
        
    }
}
