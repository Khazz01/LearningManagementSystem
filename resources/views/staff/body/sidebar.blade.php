<div class="sidebar-wrapper" data-simplebar="true">
			<div class="sidebar-header">
				<div>
					<img src="{{ asset('backend/assets/images/logo-icon.png')}}" class="logo-icon" alt="logo icon">
				</div>
				<div>
					<h4 class="logo-text">staff</h4>
				</div>
				<div class="toggle-icon ms-auto"><i class='bx bx-arrow-back'></i>
				</div>
			 </div>
			<!--navigation-->
			<ul class="metismenu" id="menu">
			<li>
					<a href="{{ url('/staff/dashboard' )}}" >
						<div class="parent-icon"><i class='bx bx-home-alt'></i>
						</div>
						<div class="menu-title">Dashboard</div>
					</a>
				</li>
					<ul>
					
				@if( Auth::user()->status == 0)
					<li class="menu-label">Account <p style=color:red;>InActive</p></li>
				<li>
				@else
				
				<li class="menu-label">Courses</li>
				<li>
					<a href="" class="has-arrow">
						<div class="parent-icon"><i class='bx bx-cart'></i>
						</div>
						<div class="menu-title"> Courses</div>
					</a>
					<ul>
						<li> <a href="{{route('all.courses')}}"><i class='bx bx-radio-circle'></i>All Courses</a>
						</li>
						<li> <a href="{{route('add.course')}}"><i class='bx bx-radio-circle'></i>Add Course</a>
						</li>
					</ul>
				</li>
<br>
				
				<li>
					<a href="" class="has-arrow">
						<div class="parent-icon"><i class='bx bx-cart'></i>
						</div>
						<div class="menu-title">LiveChats</div>
					</a>
					<ul>
						<li> <a href="{{route('staff.chats')}}"><i class='bx bx-radio-circle'></i>Chats</a>
						</li>
					</ul>
				</li>

				<li>
					<a class="has-arrow" href="javascript:;">
						<div class="parent-icon"><i class='bx bx-bookmark-heart'></i>
						</div>
						<div class="menu-title">Orders</div>
					</a>
					<ul>
						<li> <a href="{{route('all.staff.order')}}"><i class='bx bx-radio-circle'></i>All Orders</a>
						</li>
						
						
					</ul>
				</li>

				<li>
					<a class="has-arrow" href="javascript:;">
						<div class="parent-icon"><i class='bx bx-bookmark-heart'></i>
						</div>
						<div class="menu-title">Reviews</div>
					</a>
					<ul>
						<li> <a href="{{route('all.staff.reviews')}}"><i class='bx bx-radio-circle'></i>All Reviews</a>
						</li>
						
						
					</ul>
				</li>

				<li>
					<a class="has-arrow" href="javascript:;">
						<div class="parent-icon"><i class='bx bx-bookmark-heart'></i>
						</div>
						<div class="menu-title">Coupons</div>
					</a>
					<ul>
						<li> <a href="{{route('staff.all.coupons')}}"><i class='bx bx-radio-circle'></i>All Coupons</a>
						</li>
						
						
					</ul>
				</li>

				<li>
					<a class="has-arrow" href="javascript:;">
						<div class="parent-icon"><i class='bx bx-bookmark-heart'></i>
						</div>
						<div class="menu-title">Questions and Answer</div>
					</a>
					<ul>
						<li> <a href="{{route('all.staff.question')}}"><i class='bx bx-radio-circle'></i>All Questions</a>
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