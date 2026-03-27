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
								<li class="breadcrumb-item active" aria-current="page">Sub Categories</li>
							</ol>
						</nav>
					</div>
					<div class="ms-auto">
						@if(Auth::user()->can('subcategory.add'))
					<a href="{{route('add.Sub.Category')}}" class="btn btn-primary px-5">Add Sub Category</a>
					@endif
					</div>
				</div>
				<!--end breadcrumb-->

				<hr/>
				<div class="card">
					<div class="card-body">
						<div class="table-responsive">
							<table id="example" class="table table-striped table-bordered" style="width:100%">
								<thead>
									<tr>
                                    <th>S/N</th>
										<th>Category </th>
										<th>Sub Category </th>
										<th>Action</th>
									</tr>
								</thead>
								<tbody>
                                    @foreach ($subCategoryData as $key=> $item)
									<tr>
                                    <td>{{$key+1}}</td>
                                    <td>{{$item['category']['name']}}</td>
										<td>{{$item->name}}</td>
										@if(Auth::user()->can('subcategory.edit'))
                                        <td><a href="{{route('edit.Sub.Category', $item->id)}}" class="btn btn-info px-5">Edit</a>
										@endif
										@if(Auth::user()->can('subcategory.delete'))
                                <a href="{{route('delete.Sub.Category', $item->id)}}" class="btn btn-danger px-5" id='delete'>Delete</a></td>
								@endif
                                    	
									</tr>
                                    @endforeach
								</tbody>
							</table>
						</div>
					</div>
				</div>
				
			</div>



@endsection