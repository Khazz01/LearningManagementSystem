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
								<li class="breadcrumb-item active" aria-current="page">All Blog Posts</li>
							</ol>
						</nav>
					</div>
					<div class="ms-auto">
					<a href="{{route('add.blog.posts')}}" class="btn btn-primary px-5">Add Blog Post</a>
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
                                    <th>Category</th>
										<th> Title</th>
										<th> Image</th>
                                        <th>Tags</th>
										<th>Action</th>
									</tr>
								</thead>
								<tbody>
                                    @foreach ($blogPost as $key=> $item)
									<tr>
                                    <td>{{$key+1}}</td>
                                    <td>{{$item->blogCategory->category_name}}</td>
										<td>{{$item->title}}</td>
										
										<td>
                                            <img src="{{asset($item->image)}}"style="width: 70px; height:40px;" alt=""> 
                                        </td>

                                        <td>{{$item->tags}}</td>
										
                                        <td><a href="{{route('edit.blog.post', $item->id)}}" class="btn btn-sm btn-info px-5">Edit</a>
                                        <a href="{{route('delete.blog.post', $item->id)}}" class="btn btn-danger btn-sm px-5" id='delete'>Delete</a></td>
                                    	
									</tr>
                                    @endforeach
								</tbody>
							</table>
						</div>
					</div>
				</div>
				
			</div>



@endsection