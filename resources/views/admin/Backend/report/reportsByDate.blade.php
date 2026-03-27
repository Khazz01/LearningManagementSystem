@extends('admin.admin_dashboard')


@section('admin')

<div class="page-content">
				<!--breadcrumb-->
				<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
					<div class="ps-3">
						<nav aria-label="breadcrumb">
							<ol class="breadcrumb mb-0 p-0">
								<li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
								</li>
								<li class="breadcrumb-item active" aria-current="page">Report By Date</li>
							</ol>
						</nav>
					</div>
				</div>
				<!--end breadcrumb-->

				<h3> Search By Date: {{$dateFormat}}</h3>

				<div class="card">
					<div class="card-body">
						<div class="table-responsive">
							<table id="example" class="table table-striped table-bordered" style="width:100%">
								<thead>
									<tr>
                                    <th>S/N</th>
										<th>User</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>Address</th>
                                        <th>Amount</th>
                                        <th>Invoice</th>
                                        <th>Payment</th>
                                        <th>Status</th>
									</tr>
								</thead>
								<tbody>
                                    @foreach ($resultsByDate as $key=> $item)
									<tr>
                                    <td>{{$key+1}}</td>
										<td>{{$item->name}}</td>
										<td>{{$item->email}}</td>
                                        <td>{{$item->phone}}</td>
                                        <td>{{$item->address}}</td>
                                        <td>{{$item->total_amount}}</td>
                                        <td>{{$item->invoice_no}}</td>
                                        <td>{{$item->payment_type}}</td>
                                        <td> <span class="badge rounded-pill bg-success">{{$item->status}}</span></td>
										<!-- <td>
                                            <img src="{{asset($item->image)}}"style="width: 70px; height:40px;" alt=""> </td>
										
                                        <td><a href="{{route('edit.Category', $item->id)}}" class="btn btn-info px-5">Edit</a>
                                <a href="{{route('delete.Category', $item->id)}}" class="btn btn-danger px-5" id='delete'>Delete</a></td> -->
                                    	
									</tr>
                                    @endforeach
								</tbody>
							</table>
						</div>
					</div>
				</div>
				
			</div>



@endsection