<div class="sidebar-wrapper" data-simplebar="true">
			<div class="sidebar-header">
				<div>
					<img src="{{ asset('backend/assets/images/logo-icon.png')}}" class="logo-icon" alt="logo icon">
				</div>
				<div>
					<h4 class="logo-text">Admin</h4>
				</div>
				<div class="toggle-icon ms-auto"><i class='bx bx-arrow-back'></i>
				</div>
			 </div>
			<!--navigation-->
			<ul class="metismenu" id="menu">
			<li>
					<a href="{{ url('/admin/dashboard' )}}" >
						<div class="parent-icon"><i class='bx bx-home-alt'></i>
						</div>
						<div class="menu-title">Dashboard</div>
					</a>
				</li>
					<ul>
					
				
				<li class="menu-label">UI Elements</li>

				@if(Auth::user()->can('category.menu'))
				<li>
					<a href="javascript:;" class="has-arrow">
						<div class="parent-icon"><i class='bx bx-cart'></i>
						</div>
						<div class="menu-title">Manage Category</div>
					</a>
					<ul>
						@if(Auth::user()->can('category.all'))
						<li> <a href="{{route('all.Categories')}}"><i class='bx bx-radio-circle'></i>All Categories</a>
						</li>
						@endif
						@if(Auth::user()->can('subcategory.all'))
						<li> <a href="{{route('all.Sub.Categories')}}"><i class='bx bx-radio-circle'></i>Sub Categories</a>
						</li>
						@endif
					</ul>
				</li>
				@endif
				
				@if(Auth::user()->can('staff.menu'))
				<li>
					<a href="javascript:;" class="has-arrow">
						<div class="parent-icon"><i class='bx bx-cart'></i>
						</div>
						<div class="menu-title">Manage Staff</div>
					</a>
					<ul>
						<li> <a href="{{route('all.staff')}}"><i class='bx bx-radio-circle'></i>All Staff</a>
						</li>
					</ul>
				</li>
				@endif

				
				<li>
					<a href="javascript:;" class="has-arrow">
						<div class="parent-icon"><i class='bx bx-cart'></i>
						</div>
						<div class="menu-title">Manage Course</div>
					</a>
					<ul>
						<li> <a href="{{route('admin.all.courses')}}"><i class='bx bx-radio-circle'></i>All Courses</a>
						</li>
					</ul>
				</li>

				@if(Auth::user()->can('coupon.menu'))
				<li>
					<a href="javascript:;" class="has-arrow">
						<div class="parent-icon"><i class='bx bx-cart'></i>
						</div>
						<div class="menu-title">Manage Coupons</div>
					</a>
					<ul>
						<li> <a href="{{route('admin.all.coupons')}}"><i class='bx bx-radio-circle'></i>All Coupons</a>
						</li>
					</ul>
				</li>
				@endif

				@if(Auth::user()->can('report.menu'))
				<li>
					<a href="javascript:;" class="has-arrow">
						<div class="parent-icon"><i class='bx bx-cart'></i>
						</div>
						<div class="menu-title">Manage Reports</div>
					</a>
					<ul>
						<li> <a href="{{route('report.view')}}"><i class='bx bx-radio-circle'></i>All Reports</a>
						</li>
					</ul>
				</li>
				@endif

				@if(Auth::user()->can('blog.menu'))
				<li>
					<a href="javascript:;" class="has-arrow">
						<div class="parent-icon"><i class='bx bx-cart'></i>
						</div>
						<div class="menu-title">Manage Blog</div>
					</a>
					<ul>
						<li> <a href="{{route('blog.categories')}}"><i class='bx bx-radio-circle'></i>Blog Categories</a>
						</li>
						<li> <a href="{{route('blog.posts')}}"><i class='bx bx-radio-circle'></i>Blog Posts</a>
						</li>
					</ul>
				</li>
				@endif
				
				@if(Auth::user()->can('review.menu'))
				<li>
					<a href="javascript:;" class="has-arrow">
						<div class="parent-icon"><i class='bx bx-cart'></i>
						</div>
						<div class="menu-title">Manage Reviews</div>
					</a>
					<ul>
						<li> <a href="{{route('all.reviews')}}"><i class='bx bx-radio-circle'></i>All Reviews</a>
						</li>
					</ul>
				</li>
				@endif

				@if(Auth::user()->can('all.user.menu'))
				<li>
					<a href="javascript:;" class="has-arrow">
						<div class="parent-icon"><i class='bx bx-cart'></i>
						</div>
						<div class="menu-title">Manage Users</div>
					</a>
					<ul>
						<li> <a href="{{route('all.students')}}"><i class='bx bx-radio-circle'></i>All Students</a>
						</li>
					</ul>
					<ul>
						<li> <a href="{{route('all.staffs')}}"><i class='bx bx-radio-circle'></i>All Staffs</a>
						</li>
					</ul>
				</li>
				@endif

				@if(Auth::user()->can('setting.menu'))
				<li>
					<a href="javascript:;" class="has-arrow">
						<div class="parent-icon"><i class='bx bx-cart'></i>
						</div>
						<div class="menu-title">Manage Settings</div>
					</a>
					<ul>
						<li> <a href="{{route('smtp.setting')}}"><i class='bx bx-radio-circle'></i>SMTP setting</a>
						</li>
						<li> <a href="{{route('site.setting')}}"><i class='bx bx-radio-circle'></i>Website setting</a>
						</li>
					</ul>
				</li>
				@endif

				@if(Auth::user()->can('order.menu'))
				<li>
					<a href="javascript:;" class="has-arrow">
						<div class="parent-icon"><i class='bx bx-cart'></i>
						</div>
						<div class="menu-title">Manage Orders</div>
					</a>
					<ul>
						<li> <a href="{{route('pending.order')}}"><i class='bx bx-radio-circle'></i>Pending orders</a>
						</li>

						<li> <a href="{{route('confirmed.order')}}"><i class='bx bx-radio-circle'></i>Confirm orders</a>
						</li>
					</ul>
				</li>
				@endif


				@if(Auth::user()->can('rolepermission.menu'))
				<li class="menu-label">Roles & Permission</li>
				<li>
					<a href="javascript:;" class="has-arrow">
						<div class="parent-icon"><i class='bx bx-cart'></i>
						</div>
						<div class="menu-title">Roles & Permission</div>
					</a>
					<ul>
						<li> <a href="{{route('all.permissions')}}"><i class='bx bx-radio-circle'></i>All Permissions</a>
						</li>
						<li> <a href="{{route('all.roles')}}"><i class='bx bx-radio-circle'></i>All Roles</a>
						</li>
						<li> <a href="{{route('all.roles.permission')}}"><i class='bx bx-radio-circle'></i>All Roles Permissions </a>
						</li>
					</ul>
					<a href="javascript:;" class="has-arrow">
						<div class="parent-icon"><i class='bx bx-cart'></i>
						</div>
						<div class="menu-title">Manage Admins</div>
					</a>
					<ul>
						<li> <a href="{{route('all.admins.view')}}"><i class='bx bx-radio-circle'></i>All Admins</a>
						</li>
					</ul>
				</li>
				@endif

				
			
		
				<li>
					<a href="https://themeforest.net/user/codervent" target="_blank">
						<div class="parent-icon"><i class="bx bx-support"></i>
						</div>
						<div class="menu-title">Support</div>
					</a>
				</li>
			</ul>
			<!--end navigation-->
		</div>