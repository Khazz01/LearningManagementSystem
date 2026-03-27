<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Course;
use App\Models\Payment;
use App\Models\Order;
use App\Models\Category;
use App\Models\Questions;
use App\Models\Course_section;
use App\Models\Course_lecture;
use App\Models\Course_goal;
use App\Models\SubCategory;
use App\Models\Answer;
use App\Models\WishList;
use Illuminate\Support\Facades\Hash;
use Intervention\Image\Drivers\Imagick;
use Intervention\Image\ImageManager;
use Carbon\Carbon;
use App\Models\Coupon;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Mail\confirmOrder;
use Illuminate\Support\Facades\Mail;
use Gloudemans\Shoppingcart\Facades\Cart;
use Illuminate\Support\Facades\Session;

class orderController extends Controller
{
    
    public Function PendingOrdersView(){
        $pending = Payment::where('status', 'pending')->latest()->get();
        return view('admin.Backend.order.pendingOrder', compact('pending'));
    }

    public function OrderDetailsView($payment_id){
        $payment = Payment::where('id', $payment_id)->first();
        $orders = Order::where('payment_id', $payment_id)->orderBy('id', 'DESC')->get();

        return view('admin.Backend.order.order_details', compact('payment', 'orders'));
    }

    public function ConfirmOrder($payment_id){
        $paymentConfirm = Payment::where('id', $payment_id)->update([
            'status' => 'Confirmed'
        ]);

        return response()->json([
            'success'=> 'Order confirmed',
            'redirect' => route('confirmed.order')
        ]);
    }

     public Function ConfirmedOrdersView(){
        $confirm = Payment::where('status', 'confirmed')->latest()->get();
        return view('admin.Backend.order.confirmedOrder', compact('confirm'));
    }

   public function staffAllOrderView()
{
    $staffId = auth()->user()->id;

    $payments = Payment::whereHas('orders', function ($query) use ($staffId) {
        $query->where('staff_id', $staffId);
    })
    ->orderByDesc('id')
    ->get();

    // $latestOrderItem = Order::where('instructor_id', $id)->select('payment_id', \DB::raw('MAX(id) as max_id'))->groupBy('payment_id');

    // $orderItem = Order::joinSub($latestOrderItem, 'latest_order', function($join){
    //     $join->on('orders.id', '=', 'latest_order.max_id');
    // })->orderBy('latest_order.max_id', 'DESC')->get();

    return view('staff.Backend.orders.all_orders', compact('payments'));
}

public function staffOrderDetailsView($payment_id){;
        $id = auth()->user()->id;
        $payment = Payment::where('id', $payment_id)->first();
        $allOrders = Order::where('payment_id', $payment_id)
                  ->orderBy('id', 'DESC')
                  ->get();
        $orders = $allOrders->filter(fn ($order) => $order->staff_id == $id);

        $otherOrders = $allOrders->filter(fn ($order) => $order->staff_id != $id);

        return view('staff.Backend.orders.staff_order_details', compact('payment', 'orders', 'otherOrders'));
    }

    public function staffOrderPDF($payment_id){;
        $id = auth()->user()->id;
        $payment = Payment::where('id', $payment_id)->first();
        $orders = Order::where('payment_id', $payment_id)->where('staff_id', $id)->orderBy('id', 'DESC')->get();

        $otherOrders = Order::where('payment_id', $payment_id)->whereNot('staff_id', $id)->orderBy('id', 'DESC')->get();

        $pdf = Pdf::loadView('staff.Backend.orders.order_pdf', compact('payment', 'orders', 'otherOrders'))->setPaper('a4')->setOption([
            'tempDir' => public_path(),
            'chroot' => public_path(),
        ]);
        return $pdf->download('invoice.pdf');
    }

     public function StudentOrdersView()
{
    $studentId = auth()->user()->id;

    // $payments = Payment::whereHas('orders', function ($query) use ($studentId) {
    //     $query->where('user_id', $studentId);
    // })
    // ->orderByDesc('id')
    // ->get();

    $orders = Order::where('user_id', $studentId)->orderBy('id', 'DESC')->get();

    return view('frontend.dashboard.myCourses.myOrders', compact('orders'));
}

    public function CourseView($course_id){
        $id = auth()->user()->id;
        $course = Order::where('course_id', $course_id)->where('user_id', $id)->first();
        $section = Course_section::where('course_id', $course_id)->orderBy('id', 'ASC')->get();
        $question = Questions::where('course_id', $course_id)->orderBy('id', 'DESC')->get();
        return view('frontend.dashboard.myCourses.myCourse_details', compact('course', 'section', 'question')); 


    }
    

   
}
