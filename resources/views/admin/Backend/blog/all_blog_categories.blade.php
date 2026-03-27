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
								<li class="breadcrumb-item active" aria-current="page">All Blog Categories</li>
							</ol>
						</nav>
					</div>
					<div class="ms-auto">
                        	<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">Add Blog Category</button>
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
										<th>Category Name</th>
										<th>Category Slug</th>
										<th>Action</th>
									</tr>
								</thead>
								<tbody>
                                    @foreach ($blogCategories as $key=> $item)
									<tr>
                                    <td>{{$key+1}}</td>
										<td>{{$item->category_name}}</td>
										
										<td>{{$item->category_slug}}</td>
										
                                        <td>
                                        <button 
                                            type="button" 
                                            class="btn btn-info px-5 editBtn"
                                            data-bs-toggle="modal" 
                                            data-bs-target="#editModal"
                                            data-id="{{ $item->id }}"
                                            data-name="{{ $item->category_name }}">
                                            Edit
                                        </button>
                                <a href="{{route('delete.blog.category', $item->id)}}" class="btn btn-danger px-5" id='delete'>Delete</a></td>
                                    	
									</tr>
                                    @endforeach
								</tbody>
							</table>
						</div>
					</div>
				</div>
				
			</div>


	<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Blog Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{route('add.blog.category')}}" method="post">
                    @csrf
                <div class="modal-body">
                    <div class="col-md-12 form-group">
                        <label for="input1" class="form-label">Blog Category Name</label>
                        <input type="text" class="form-control  @error('category_name') is-invalid @enderror" name="category_name" id="input1" >
                        @error('category_name')
                        <span class="text-danger"> {{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Save changes</button>
                </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Blog Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <form id="editForm" method="POST">
                    @csrf

                    <div class="modal-body">
                        <label class="form-label">Blog Category Name</label>
                        <input type="text" 
                            class="form-control" 
                            name="category_name" 
                            id="editCategoryName">
                    </div>

                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">
                            Save changes
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
    
    <script>
        document.addEventListener('DOMContentLoaded', function () {

        const editButtons = document.querySelectorAll('.editBtn');
        const editForm = document.getElementById('editForm');
        const editCategoryName = document.getElementById('editCategoryName');

            editButtons.forEach(button => {
            button.addEventListener('click', function () {

                const id = this.getAttribute('data-id');
                const name = this.getAttribute('data-name');

                console.log(name);
                

                // Set input value
                editCategoryName.value = name;

                // Set form action dynamically
                editForm.action = `/update/blog/category/${id}`;

                });
            });

        });
    </script>
@endsection