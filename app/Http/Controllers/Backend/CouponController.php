<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Coupon;
use App\Models\Course;
use App\Models\Subcategory;
use Gloudemans\Shoppingcart\Facades\Cart;
use Carbon\Carbon;
use Illuminate\Support\Facades\Session;

class CouponController extends Controller
{
    
    public function AllCouponView(){
        $coupon = Coupon::latest()->get();
        return view('admin.Backend.coupon.all_coupon', compact('coupon'));
    }


    public function AddCouponView(){
        return view('admin.Backend.coupon.add_coupon');
    }

    public function AddCoupon(Request $request){
        $request->validate([
            'coupon_name'=> ['required', 'string'],
            'coupon_discount' => ['required', 'integer', 'min:1', 'max:100'],
            'coupon_validity' => ['required', 'date']
        ]);

        $coupon_name = Coupon::where('coupon_name', $request->coupon_name)->where('status', 1)->first();

        if($coupon_name) {
            $notification = array(
            'message' => "Coupon Name Already Exist",
            'alert-type' => "error",
             );
                return back()->with($notification);
            }else{
        Coupon::insert([
            'coupon_name' => strtoupper($request->coupon_name),
            'coupon_discount' => $request->coupon_discount,
            'coupon_validity' => $request->coupon_validity,
            'created_at' => Carbon::now(),
        ]);
        
        $notification = array(
            'message' => "Coupon Added Successfully",
            'alert-type' => "success",
        );

        return redirect()->route('admin.all.coupons')->with($notification);
    }
}
    public function EditCouponView($id){
        $coupon = Coupon::find($id);
        return view('admin.Backend.coupon.edit_coupon', compact('coupon'));
    }

    public function UpdateCoupon(Request $request){
        $request->validate([
            'coupon_name'=> ['required', 'string'],
            'coupon_discount' => ['required', 'integer'],
            'coupon_validity' => ['required', 'date']
        ]);

        Coupon::find($request->id)->update([
            'coupon_name' => strtoupper($request->coupon_name),
            'coupon_discount' => $request->coupon_discount,
            'coupon_validity' => $request->coupon_validity,
            'updated_at' => Carbon::now(),
        ]);

         $notification = array(
            'message'=> 'Coupon Updated Successfully',
            'alert-type' => 'success',
        );

        return redirect()->route('admin.all.coupons')->with($notification);
    }

    public function DeleteCoupon($id){
        $coupon = Coupon::find($id);
        $coupon->delete();

        $notification = array(
            'message'=> 'Coupon Deleted Successfully',
            'alert-type' => 'success',
        );

        return back()->with($notification);
    }

public function ApplyCouponCode(Request $request)
{
    $couponCode = strtoupper($request->input('coupon_code'));
    $coupon = Coupon::where('coupon_name', $couponCode)->first();

    if (!$coupon) {
        return response()->json(['error' => 'Code does not exist']);
    }

    if (Carbon::parse($coupon->coupon_validity)->isPast()) {
        return response()->json(['error' => 'Code has expired']);
    }

    $cartItems = Cart::content();
    $cartTotal = floatval(str_replace(',', '', Cart::total()));

    /*
    |--------------------------------------------------------------------------
    | STAFF COUPON (Course Specific)
    |--------------------------------------------------------------------------
    */
    if (!is_null($coupon->course_id)) {

        // Must have exactly one item
        if (Cart::count() != 1) {
            return response()->json([
                'error' => 'This coupon only works when purchasing its assigned course alone.'
            ]);
        }

        $cartItem = $cartItems->first();

        // That item must match coupon course
        if ($cartItem->id != $coupon->course_id) {
            return response()->json([
                'error' => 'This coupon is only valid for its assigned course.'
            ]);
        }

        // Discount entire cart (since only 1 item)
        $discountAmount = $cartTotal * ($coupon->coupon_discount / 100);
        $newCartTotal = $cartTotal - $discountAmount;
    }

    /*
    |--------------------------------------------------------------------------
    | ADMIN / GENERAL COUPON
    |--------------------------------------------------------------------------
    */
    else {

        $discountAmount = $cartTotal * ($coupon->coupon_discount / 100);
        $newCartTotal = $cartTotal - $discountAmount;
    }

    Session::put('coupon', [
        'coupon_name'     => $coupon->coupon_name,
        'coupon_discount' => $coupon->coupon_discount,
        'discountAmount'  => $discountAmount,
        'newCartTotal'    => $newCartTotal,
        'course_id'       => $coupon->course_id, // useful later
    ]);

    return response()->json([
        'success'        => 'Coupon Applied Successfully',
        'validity'       => true,
        'discountAmount' => number_format($discountAmount, 2),
        'cartTotal'      => number_format($newCartTotal, 2)
    ]);
}


        
public function ApplyStaffCouponCode(Request $request, $id){
    $couponCode = strtoupper($request->coupon_name);

    $courseCoupon = Coupon::where('coupon_name', $couponCode)->first();
         $coupon = '';

    if (!$courseCoupon) {
        return response()->json([
            'error' => 'Coupon does not exist'
        ]);
    }

    if (!is_null($courseCoupon->course_id) && $courseCoupon->course_id != $id) {
        return response()->json([
            'error' => 'Coupon is not valid for this course'
        ]);
    }else {
        $coupon = $courseCoupon->where('course_id', $id)->first();
    }

    if (Carbon::parse($coupon->coupon_validity)->isPast()) {
        return response()->json([
            'error' => 'Coupon has expired'
        ]);
    }

    $cartTotal = floatval(str_replace(',', '', Cart::total()));

    $discountAmount = $cartTotal * ($coupon->coupon_discount / 100);
    $newCartTotal = $cartTotal - $discountAmount;

    Session::put('coupon', [
        'coupon_name'     => $coupon->coupon_name,
        'coupon_discount' => $coupon->coupon_discount,
        'discountAmount'  => $discountAmount,
        'newCartTotal'    => $newCartTotal,
    ]);

    return response()->json([
        'success'        => 'Coupon applied successfully',
        'validity'       => true,
        'discountAmount' => number_format($discountAmount, 2),
        'cartTotal'      => number_format($newCartTotal, 2)
    ]);
}


    public function ApplyCoupon(){
        if(Session::has('coupon')){
            return response()->json([
                'subTotal' => Cart::total(),
                'name' => Session::get('coupon')['coupon_name'],
                'discount' => Session::get('coupon')['coupon_discount'],
                'discountAmount' => Session::get('coupon')['discountAmount'],
                'total_amount' => Session::get('coupon')['newCartTotal'],
            ]);
        } else {
            return response()->json([
                'total' => Cart::total(),
            ]);
        }
    }

    public function RemoveCoupon(){
        Session::forget('coupon');
        return response()->json(['success'=> 'Coupon Removed Successfully']);
    }

    public function AllStaffCouponView(){
        $id = auth()->user()->id;
        $coupon = Coupon::where('staff_id', $id)->latest()->get();
        return view('staff.Backend.coupon.all_staff_coupons', compact('coupon'));
    }

    public function AddStaffCouponView(){
        $id = auth()->user()->id;
        $courses = Course::where('staff_id', $id)->latest()->get();
        return view('staff.Backend.coupon.coupon_add', compact('courses'));
    }

    public function AddNewStaffCoupon(Request $request){
        $id = auth()->user()->id;
          $request->validate([
            'coupon_name'=> ['required', 'string'],
            'coupon_discount' => ['required', 'integer', 'min:1', 'max:100'],
            'coupon_validity' => ['required', 'date'],
            'course_id'=> ['required', 'integer']
        ]);
        Coupon::insert([
            'coupon_name' => strtoupper($request->coupon_name),
            'coupon_discount' => $request->coupon_discount,
            'coupon_validity' => $request->coupon_validity,
            'course_id' => $request->course_id,
            'staff_id' => $id,
            'created_at' => Carbon::now(),
        ]);

        
        $notification = array(
            'message'=> 'Coupon Created Successfully',
            'alert-type' => 'success',
        );

        return redirect('/staff/all/coupons')->with($notification);

    }

        public function EditStaffCoupon($id){
            $coupon = Coupon::find($id);
            $courses =  Course::where('staff_id', auth()->user()->id)->latest()->get();
            return view('staff.Backend.coupon.edit_staff_coupon', compact('coupon','courses'));
        }

       public function UpdateStaffCoupon(Request $request){
        $request->validate([
            'coupon_name'=> ['required', 'string'],
            'coupon_discount' => ['required', 'integer'],
            'coupon_validity' => ['required', 'date'],
             'course_id'=> ['required', 'integer']
        ]);

        Coupon::find($request->id)->update([
            'coupon_name' => strtoupper($request->coupon_name),
            'coupon_discount' => $request->coupon_discount,
            'coupon_validity' => $request->coupon_validity,
            'course_id' => $request->course_id,
            'updated_at' => Carbon::now(),
        ]);

         $notification = array(
            'message'=> 'Coupon Updated Successfully',
            'alert-type' => 'success',
        );

        return redirect()->route('staff.all.coupons')->with($notification);
    }

    
    public function DeleteStaffCoupon($id){
        $coupon = Coupon::find($id);
        $coupon->delete();

        $notification = array(
            'message'=> 'Coupon Deleted Successfully',
            'alert-type' => 'success',
        );

        return back()->with($notification);
    }


}
