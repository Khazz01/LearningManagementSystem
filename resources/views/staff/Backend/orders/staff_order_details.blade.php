@extends('staff.staff_dashboard')

@section('staff')

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<div class="page-content">
				<!--breadcrumb-->
				<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
					<div class="breadcrumb-title pe-3">Manage Orders</div>
					<div class="ps-3">
						<nav aria-label="breadcrumb">
							<ol class="breadcrumb mb-0 p-0">
								<li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
								</li>
								<li class="breadcrumb-item active" aria-current="page">Order Details</li>
							</ol>
						</nav>
					</div>
					
				</div>
				<!--end breadcrumb-->
				<div class="container">
					<div class="main-body">
						<div class="row">
							<div class="col-lg-6">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row mb-3">
                                            <div class="col-sm-3">
                                                <h6 class="mb-0">Name</h6>
                                            </div>
                                            <div class="col-sm-9 text-secondary">
                                                <strong>{{$payment->name}}</strong>
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <div class="col-sm-3">
                                                <h6 class="mb-0">Email</h6>
                                            </div>
                                            <div class="col-sm-9 text-secondary">
                                                <strong>{{$payment->email}}</strong>
                                            </div>
                                        </div>

                                         <div class="row mb-3">
                                            <div class="col-sm-3">
                                                <h6 class="mb-0">Phone</h6>
                                            </div>
                                            <div class="col-sm-9 text-secondary">
                                                <strong>{{$payment->phone}}</strong>
                                            </div>
                                        </div>

                                         <div class="row mb-3">
                                            <div class="col-sm-3">
                                                <h6 class="mb-0">Address</h6>
                                            </div>
                                            <div class="col-sm-9 text-secondary">
                                                <strong>{{$payment->address}}</strong>
                                            </div>
                                        </div>

                                         <div class="row mb-3">
                                            <div class="col-sm-3">
                                                <h6 class="mb-0">Name</h6>
                                            </div>
                                            <div class="col-sm-9 text-secondary">
                                                <strong>{{$payment->cash_delivery}}</strong>
                                            </div>
                                        </div>

                                    </div>
                                </div>
								
							</div>

                <div class="col-lg-6">
                        <div class="card">
                            <div class="card-body">
                                    <div class="row mb-3">
                                        <div class="col-sm-4">
                                            <h6 class="mb-0">Total Amount</h6>
                                        </div>
                                        <div class="col-sm-8 text-secondary">
                                            <strong>{{$payment->total_amount}}</strong>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-sm-4">
                                            <h6 class="mb-0">Payment type</h6>
                                        </div>
                                        <div class="col-sm-8 text-secondary">
                                            <strong>{{$payment->payment_type}}</strong>
                                        </div>
                                    </div>

                                     <div class="row mb-3">
                                        <div class="col-sm-4">
                                            <h6 class="mb-0">Invoice number</h6>
                                        </div>
                                        <div class="col-sm-8 text-secondary">
                                            <strong>{{$payment->invoice_no}}</strong>
                                        </div>
                                    </div>

                                     <div class="row mb-3">
                                        <div class="col-sm-4">
                                            <h6 class="mb-0">Order Date</h6>
                                        </div>
                                        <div class="col-sm-8 text-secondary">
                                            <strong>{{$payment->order_date}}</strong>
                                        </div>
                                    </div>

                                     <div class="row mb-3">
                                        <div class="col-sm-4">
                                            <h6 class="mb-0">Payment mode</h6>
                                        </div>
                                        <div class="col-sm-8 text-secondary">
                                            <strong>{{$payment->cash_delivery}}</strong>
                                        </div>
                                    </div>

                                     <div class="row mb-3">
                                        <div class="col-sm-4">
                                            <h6 class="mb-0"> Status</h6>
                                        </div>
                                        <div class="col-sm-8 text-secondary">
                                            @if($payment->status =="Pending")
                                            <a id="confirm" href="route('pending')" data-id="{{$payment->id}}" class="btn btn-block btn-success">Confirm Order</a>
                                            @else <p>Confirmed</p>
                                            @endif
                                        </div>
                                    </div>

                                <!-- <div class="row">
                                    <div class="col-sm-3"></div>
                                    <div class="col-sm-9 text-secondary">
                                        <input type="submit" class="btn btn-primary px-4" value="Save Changes" />
                                    </div>
                                </div> -->
                            </div>
                        </div>
                    </div>
                </div>

<div class="card radius-10">
    <div class="card-body">
        <div class="d-flex align-items-center">
            <div class="flex-grow-1 ms-3">

                <div class="table-responsive">
                    <table class="table table-bordered align-middle" style="font-weight:600;">
                        
                        <thead>
                            <tr>
                                <th class="col-md-2">Image</th>
                                <th class="col-md-2">Course Name</th>
                                <th class="col-md-2">Category</th>
                                <th class="col-md-2">Instructor</th>
                                <th class="col-md-2">Price</th>
                            </tr>
                        </thead>

                        <tbody>
                            @php 
                                $total_amount = 0
                            @endphp

                            @foreach($orders as $order)
                                <tr>
                                    <td>
                                        <img src="{{ asset($order->orderedCourses->course_image) }}" alt="Course Image" width="80">
                                    </td>
                                    <td>
                                        {{ $order->orderedCourses->course_name }}
                                    </td>
                                    <td>
                                        {{ $order['orderedCourses']->category->slug }}
                                    </td>
                                    <td>
                                        {{ $order['orderedCourses']['staff']['name'] }}
                                    </td>
                                    <td>
                                        {{ $order->price }}
                                    </td>
                                </tr>

                                @php 
                                    $total_amount += $order->price;
                                @endphp
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @forelse($otherOrders as $order)
                    <h5 class="mt-4">Other Courses in this Order</h5>

                    <div class="table-responsive">
                        <table class="table table-bordered align-middle" style="font-weight:600;">
                            <tbody>
                                <tr>
                                    <td class="col-md-2">
                                        <img src="{{ asset($order->orderedCourses->course_image) }}" alt="Course Image" width="80">
                                    </td>
                                    <td class="col-md-2">
                                        {{ $order->orderedCourses->course_name }}
                                    </td>
                                    <td class="col-md-2">
                                        {{ $order['orderedCourses']->category->slug }}
                                    </td>
                                    <td class="col-md-2">
                                        {{ $order['orderedCourses']['staff']['name'] }}
                                    </td>
                                    <td class="col-md-2">
                                        {{ $order->price }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    @php 
                        $total_amount += $order->price;
                    @endphp
                @empty
                @endforelse

                <div class="text-end mt-3">
                    <strong>Total Price: #{{ $total_amount }}</strong>
                </div>

            </div>
        </div>
    </div>
</div>
</div>
							</div>
						</div>

					</div>
				</div>
			</div>

            <script type="text/javascript">

                $(document).ready(function(){
                    $('#image').change(function(e){
                        var profileImg = new FileReader();
                        profileImg.onload = function(e){
                            $('#showImage').attr('src', e.target.result)
                            console.log(e.target.result)
                        }
                        profileImg.readAsDataURL(e.target.files['0']);
                    })
                })

            </script>
<script>

$(document).on('click', '#confirm', function (e) {
    e.preventDefault();

    let paymentId = $(this).data('id');

    Swal.fire({
        title: 'Are you sure?',
        text: "Confirm this order?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, confirm it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            confirmOrder(paymentId);
        }
    });
});

function confirmOrder(id) {
    $.ajax({
        type: 'GET',
        url: '/confirm/order/' + id,
        dataType: 'json',

        success: function (response) {
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000
            });

            Toast.fire({
                icon: 'success',
                title: response.success
            }).then(() => {
                window.location.href = response.redirect;
            });

            // Optional: change button text after success
            $('#confirm').replaceWith('<p>Confirmed</p>');
        },

        error: function (xhr) {
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'Something went wrong!'
            });
        }
    });
}
</script>





@endSection