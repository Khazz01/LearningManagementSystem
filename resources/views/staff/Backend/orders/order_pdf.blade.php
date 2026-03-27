<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Invoice</title>

    <style type="text/css">
        * { font-family: Verdana, Arial, sans-serif; }
        table { font-size: x-small; }
        tfoot tr td { font-weight: bold; font-size: x-small; }
        .gray { background-color: lightgray }
        .font { font-size: 15px; }
        .authority { float: right }
        .authority h5 {
            margin-top: -10px;
            color: green;
            margin-left: 35px;
        }
        .thanks p {
            color: green;
            font-size: 16px;
            font-weight: normal;
            font-family: serif;
            margin-top: 20px;
        }
    </style>
</head>

<body>

<!-- Header -->
<table width="100%" style="background:#F7F7F7; padding:0 20px;">
    <tr>
        <td valign="top">
            <h2 style="color: green; font-size: 26px;"><strong>EasyShop</strong></h2>
        </td>
        <td align="right">
            <pre class="font">
EasyShop Head Office
Email: support@easylearningbd.com
Mob: 1245454545
Dhaka 1207, Dhanmondi #4
            </pre>
        </td>
    </tr>
</table>

<br>

<!-- Customer & Invoice Info -->
<table width="100%" style="background:#F7F7F7; padding:5px;" class="font">
    <tr>
        <td width="50%">
            <p style="margin-left:20px;">
                <strong>Name:</strong> {{$payment->name}} <br>
                <strong>Email:</strong> {{$payment->email}} <br>
                <strong>Phone:</strong> {{$payment->phone}} <br>
                <strong>Address:</strong> {{$payment->address}} <br>
            </p>
        </td>
        <td width="50%">
            <p>
                <strong style="color:green;">Invoice:</strong> {{$payment->invoice_no}} <br>
                Order Date: {{$payment->order_date}} <br>
                Delivery Date: Delivery Date <br>
                Payment Type: {{$payment->payment_type}}
            </p>
        </td>
    </tr>
</table>

<br>

<h3>Products</h3>

@php $total_amount = 0; @endphp

<!-- Orders Table -->
<table width="100%" border="1" cellspacing="0" cellpadding="5">
    <thead style="background-color: green; color:#FFFFFF;">
        <tr class="font">
            <th>Image</th>
            <th>Name</th>
            <th>Price</th>
            <th>Total</th>
        </tr>
    </thead>
    <tbody>
        @foreach($orders as $order)
        <tr class="font">
            <td align="center">
                <img src="{{public_path( $order->orderedCourses->course_image) }}" width="60" height="60">
            </td>
            <td align="center">{{ $order->orderedCourses->course_name }}</td>
            <td align="center">{{ $order->price }}</td>
            <td align="center">{{ $order->price }}</td>
        </tr>

        @php $total_amount += $order->price; @endphp
        @endforeach
    </tbody>
</table>

<br>

<!-- Other Orders -->
@forelse($otherOrders as $order)
<h4>Other Courses in this Order</h4>

<table width="100%" border="1" cellspacing="0" cellpadding="5">
     <thead style="background-color: green; color:#FFFFFF;">
        <tr class="font">
            <th>Image</th>
            <th>Name</th>
            <th>Price</th>
            <th>Total</th>
        </tr>
    </thead>
    <tbody>
        <tr class="font">
            <td align="center">
                <img src="{{ public_path($order->orderedCourses->course_image )}}" width="60" height="60">
            </td>
            <td align="center">{{ $order->orderedCourses->course_name }}</td>
            <td align="center">{{ $order->price }}</td>
            <td align="center">{{ $order->price }} </td>
        </tr>
    </tbody>
</table>

@php $total_amount += $order->price; @endphp
@empty
@endforelse

<br>

<!-- Totals -->
<table width="100%" style="padding:0 10px;">
    <tr>
        <td align="right">
            <h2><span style="color: green;">Subtotal:</span> {{$total_amount}}</h2>
            <h2><span style="color: green;">Total:</span> {{$total_amount}}</h2>
        </td>
    </tr>
</table>

<div class="thanks">
    <p>Thanks For Buying Products..!!</p>
</div>

<div class="authority">
    <p>-----------------------------------</p>
    <h5>Authority Signature</h5>
</div>

</body>
</html>
