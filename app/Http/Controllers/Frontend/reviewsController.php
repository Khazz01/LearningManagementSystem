<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Reviews;
use App\Models\Order;
use Carbon\Carbon;

class reviewsController extends Controller
{
    //
    public function AddReview(Request $request){
        
        
        $course_id = $request->course_id;
        $staff_id = $request->staff_id;
        $user_id = auth()->user()->id;
        $rating = $request->rate;
        $courseIsRegistered = Order::where('course_id', $course_id)->where('user_id', $user_id)->first();
        $checkReviewExists = Reviews::where('user_id', $user_id)->where('course_id', $course_id)->first();


        if (!$courseIsRegistered) {
             $notification = array(
                'message' => 'You are currently not enrolled for this course',
                'alert-type' => 'error'
            );
            return back()->with($notification);
        }
        if ($checkReviewExists) {
             $notification = array(
                'message' => 'You have currently written a review for this course',
                'alert-type' => 'error'
            );
            return back()->with($notification);
        }
        if ($rating == null ) {
            $notification = array(
                'message' => 'Please add a rating',
                'alert-type' => 'error'
            );
            return back()->with($notification);
        }
        

        Reviews::insert([
            'course_id' => $course_id,
            'staff_id' => $staff_id,
            'user_id' => $user_id,
            'comment' => $request->message,
            'rating' => $request->rate,
            'created_at' => Carbon::now()
        ]);

        $notification = array(
            'message' => 'Review added successfully',
            'alert-type' => 'success'
        );

        return back()->with($notification);
    }

    public function AllAdminReviewsView(){
        $reviews = Reviews::orderBy('id', 'DESC')->get();
        return view('admin.Backend.reviews.all_reviews', compact('reviews'));
    }

    public function UpdateReviewStatus(Request $request){

    $reviewId = Reviews::find($request->review_id);
    $check = $request->is_checked;

    $reviewId->update([
        'status' => $check,
    ]);

    $reviewId->save();
        
    return response()->json([
        'message'=> 'Review status Updated Successfully'
    ]);

    }

    public function AllStaffReviewsView(){
        $reviews = Reviews::where('staff_id', auth()->user()->id)->where('status', 1)->orderBy('id', 'DESC')->get();
        return view('staff.Backend.reviews.all_reviews', compact('reviews'));
    }
    








































    // public function GetReviews(){

    //    $allReviews = Reviews::with('userReview')
    //             ->latest()
    //             ->get()
    //             ->filter(fn($r) => $r->userReview != null)
    //             ->map(function($review){
    //                 $review->time_ago = $review->created_at->diffForHumans();
    //                 return $review;
    //             });


    //     return response()->json([
    //         'reviews' => $allReviews
    //     ]);
    // }

}
