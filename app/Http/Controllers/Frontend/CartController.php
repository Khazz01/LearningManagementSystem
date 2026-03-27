<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Course;
use App\Models\Payment;
use App\Models\Order;
use App\Models\Category;
use App\Models\SubCategory;
use App\Models\WishList;
use Illuminate\Support\Facades\Hash;
use Intervention\Image\Drivers\Imagick;
use Intervention\Image\ImageManager;
use Carbon\Carbon;
use App\Models\Coupon;
use App\Mail\confirmOrder;
use Illuminate\Support\Facades\Mail;
use Gloudemans\Shoppingcart\Facades\Cart;
use Illuminate\Support\Facades\Session;
use Stripe;
use Illuminate\Support\Facades\Notification;
use App\Notifications\OrderComplete;



class CartController extends Controller
{
    public function addToCart(Request $request, $id){
      
        $course = Course::findOrFail($id);

        if (Session::has('coupon')) {
            Session::forget('coupon');
        }

        $cartItem = Cart::search(function ($cartItem, $rowId) use($id){
            return $cartItem->id === $id;
        });

        if ($cartItem->isNotEmpty()) {
            return response()->json(['error'=> 'Course is already in your Cart']);
        }

        if ($course->discount_price == NULL) {
            Cart::add([
                'id' => $id,
                'name' => $request->courseName, 
                'qty' => 1, 
                'price' => $course->selling_price, 
                'weight' => 1, 
                'options' => [
                    'image' => $course->course_image,
                    'slug' => $request->courseNameSlug,
                    'staff' =>$request->staffId,
                    'staffName' => $request->staffName,
                    ]]);
        }
        else{
            Cart::add([
                'id' => $id,
                'name' => $request->courseName, 
                'qty' => 1, 
                'price' => $course->discount_price, 
                'weight' => 1, 
                'options' => [
                    'old_price' => $course->selling_price,
                    'image' => $course->course_image,
                    'slug' => $request->courseNameSlug,
                    'staff' =>$request->staffId,
                    'staffName' => $request->staffName,
                    ]]);
        }

        return response()->json(['success'=> 'Course successfully added to cart ']);
    }

    public function cartContent(){
        $cartContent = Cart::content();
        $cartTotal = Cart::total();
        $cartCount = Cart::count();

        return response()->json(array(
            'cartContent' => $cartContent,
            'cartTotal' => $cartTotal,
            'cartCount' => $cartCount,
        ));
    }

    public function miniCartContent(){
        $cartContent = Cart::content();
        $cartTotal = Cart::total();
        $cartCount = Cart::count();

        return response()->json(array(
            'cartContent' => $cartContent,
            'cartTotal' => $cartTotal,
            'cartCount' => $cartCount,
        ));
    }

    public function removeCart($rowId){
        Cart::remove($rowId);

        if (Session::has('coupon')) {
            
                        $couponName = Session::get('coupon')['coupon_name'];
                        $coupon = Coupon::where('coupon_name', $couponName)->first();
                        $cartTotal = floatval(preg_replace('/[^\d.]/', '', Cart::total()));
                            
                        $couponName = $coupon->coupon_name;
                        $couponDiscount = $coupon->coupon_discount;
                        $discountAmount = $cartTotal * ($couponDiscount / 100);
                        $newCartTotal = $cartTotal - $discountAmount;

                Session::put('coupon', [
                    'coupon_name' => $couponName,
                    'coupon_discount' => $couponDiscount,
                    'discountAmount' => $discountAmount,
                    'newCartTotal' => $newCartTotal,
                ]);
        }

        return response()->json(['success'=> 'Course removed from cart ']);
    }

    public function cartView(){
        $cartContent = Cart::content();
        $cartTotal = Cart::total();
        $cartCount = Cart::count();

        return view('frontend.cart.shoppingCart', compact('cartContent', 'cartTotal', 'cartCount'));
    }

    public function allCartsView(){
        return view('frontend.cart.shoppingCart');
    }
    
    public function allCartsData(){
        $cartContent = Cart::content();
        $cartTotal = Cart::total();
        $cartCount = Cart::count();

        return response()->json(array(
            'cartContent' => $cartContent,
            'cartTotal' => $cartTotal,
            'cartCount' => $cartCount,
        ));
    }

    public function CheckoutView(){

        if (auth()->check()) {
            if (Cart::count() >= 1) {
                $cartContent = Cart::content();
                $cartTotal = Cart::total();
                $cartCount = Cart::count();
                    if(Session::has('coupon')){
                            $discount = Session::get('coupon')['coupon_discount'];
                            $discountAmount = Session::get('coupon')['discountAmount'];
                            $total_amount = Session::get('coupon')['newCartTotal'];
                            return view('frontend.checkout.checkout_view', compact('cartContent', 'cartTotal', 'cartCount', 'discount', 'discountAmount', 'total_amount'));
                        } else {
                            return view('frontend.checkout.checkout_view', compact('cartContent', 'cartTotal', 'cartCount'));
                        }
        
            } else{
                $notification = array(
                    'message' => 'Cart Is empty, add atleast one Course',
                    'alert-type' => 'error',
                );
                return redirect()->to('/')->with($notification);
            }
        }else{
            $notification = array(
                    'message' => 'You are currently not logged in',
                    'alert-type' => 'error',
                );
                return redirect()->to('login')->with($notification);
        }

    }

    public function Payment(Request $request){

        if (Session::has('coupon')) {
            $total_amount = Session::get('coupon')['newCartTotal'];
        }else{
            $total_amount = round(Cart::total(2, '.', ''));
        }
          if ($request->CashDelivery == 'stripe') {
            $data = array(
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'address' => $request->address,
                'course_title' => $request->course_title,
            );
                $cartTotal = Cart::Total();
                $cartContent = Cart::Content();

            return view('frontend.payment.stripe', compact('data', 'cartTotal', 'cartContent'));

        }else if($request->CashDelivery == 'HandCash') {
          $data = new Payment();
            $data->name = $request->name;
            $data->email = $request->email;
            $data->phone = $request->phone;
            $data->address = $request->address;
            $data->cash_delivery = $request->CashDelivery;
            $data->total_amount = $total_amount;
            $data->payment_type = 'Direct Payment';
            $data->invoice_no = 'EOS'. mt_rand(10000000, 99999999);
            $data->order_date = Carbon::now()->format('d, F, Y');
            $data->order_month = Carbon::now()->format('F');
            $data->order_year = Carbon::now()->format('Y');
            $data->status = 'Pending';
            $data->created_at = Carbon::now();

            $data->save();
            

        foreach ($request->course_title as $key => $course_title) {
            $existingOrder = Order::where('user_id', Auth::user()->id)->where('course_id', $request->course_id[$key])->first();

            if ($existingOrder) {
                  $notification = array(
                    'message' => 'You have already enrolled for atleast one of these Courses',
                    'alert-type' => 'error',
                );
                return redirect()->back()->with($notification);
            }
            
            $order = new Order();
            $order->payment_id = $data->id;
            $order->user_id = Auth::user()->id;
            $order->course_id = $request->course_id[$key];
            $order->staff_id = $request->staff_id[$key];
            $order->course_title = $course_title;
            $order->price= $request->price[$key];
            $order->save();
        }

      

        //  $staff_id = $request->staff_id[$key];
        //  $staff = User::find($staff_id);

        $request->session()->forget('cart'); 

        $paymentId = $data->id;

        $sendmail = Payment::find($paymentId);

        $datas = [
            'invoice_no' => $sendmail->invoice_no,
            'name' =>$sendmail->name,
            'email' =>$sendmail->email,
            'amount' =>$total_amount,
        ];

        Mail::to($sendmail->email)->send(new confirmOrder($datas));

        $staff = User::whereIn('id', (array) $request->staff_id)->get();

        Notification::send($staff, new OrderComplete($request->name));

        // $staff->notify(new OrderComplete($request->name));

              $notification = array(
                    'message' => 'Course Order submitted successfully',
                    'alert-type' => 'success',
                );
                return redirect('/')->with($notification);
        }
    }

        public function StripeOrder(Request $request){
            if (Session::has('coupon')) {
                $total_amount = Session::get('coupon')['newCartTotal'];
            }else{
                $total_amount = round(Cart::total(2, '.', ''));
            }

            \Stripe\Stripe::setApiKey('sk_test_51SzKqrL3RdbuuBCLR1GxtEy4G7Z0nh9WdmIwKT11MwmksBA4yXju77xxLXoelt4iVscPISArOLTo8EeyHr3wG9zr00MPBGLdWY');

            $token =$_POST['stripeToken'];
            $charge = \Stripe\Charge::create([
                'amount' => $total_amount * 100,
                'currency' => 'usd',
                'description' => 'lms',
                'source' => $token,
                'metadata' => ['order_id' => '20']
            ]);

                $paymentId = Payment::insertGetId([
                'name'          => $request->name,
                'email'         => $request->email,
                'phone'         => $request->phone,
                'address'       => $request->address,
                'total_amount'  => $total_amount,
                'payment_type'  => 'Stripe',
                'invoice_no'    => 'EOS' . mt_rand(10000000, 99999999),
                'order_date'    => Carbon::now()->format('d, F, Y'),
                'order_month'   => Carbon::now()->format('F'),
                'order_year'    => Carbon::now()->format('Y'),
                'status'        => 'Pending',
                'created_at'    => Carbon::now(),
            ]);

            $carts = Cart::content();
            foreach ($carts as $cart) {
                $exists = Order::where('user_id', auth()->user()->id)->where('course_id', $cart->id)->first();
                if ($exists) {
                    $notification = array(
                        'message' => 'You have already enrolled for this course',
                        'alert-type' => 'error',
                    );
                    return back()->with()->$notification;
                }

                Order::insert([
                    'payment_id' => $paymentId,
                    'user_id' => auth()->user()->id,
                    'course_id' => $cart->id,
                    'staff_id' => $cart->options->staff,
                    'course_title' => $cart->name,
                    'price' =>$cart->price,
                ]);
            }

                if (Session::has('coupon')) {
                    Session::forget('coupon');
                }
                Cart::destroy();

                   $notification = array(
                        'message' => 'Stripe payment submitted successfully',
                        'alert-type' => 'success',
                    );
                    return redirect('/')->with($notification);
        }










     public function BuyCourse(Request $request, $id){
      
        $course = Course::findOrFail($id);

        $cartItem = Cart::search(function ($cartItem, $rowId) use($id){
            return $cartItem->id === $id;
        });

        if ($cartItem->isNotEmpty()) {
            return response()->json(['error'=> 'Course is already in your Cart']);
        }

        if ($course->discount_price == NULL) {
            Cart::add([
                'id' => $id,
                'name' => $request->courseName, 
                'qty' => 1, 
                'price' => $course->selling_price, 
                'weight' => 1, 
                'options' => [
                    'image' => $course->course_image,
                    'slug' => $request->courseNameSlug,
                    'staff' =>$request->staffId,
                    'staffName' => $request->staffName,
                    ]]);
        }
        else{
            Cart::add([
                'id' => $id,
                'name' => $request->courseName, 
                'qty' => 1, 
                'price' => $course->discount_price, 
                'weight' => 1, 
                'options' => [
                    'old_price' => $course->selling_price,
                    'image' => $course->course_image,
                    'slug' => $request->courseNameSlug,
                    'staff' =>$request->staffId,
                    'staffName' => $request->staffName,
                    ]]);
        }

        return response()->json(['success'=> 'Course successfully added to cart ']);
    }
}



// if (!auth()->user()) {
//     return response()->json(['error'=>'You are Currently not Logged in']);
// }