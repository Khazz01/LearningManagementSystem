<header>
			<div class="topbar d-flex align-items-center">
				<nav class="navbar navbar-expand gap-3">
					<div class="mobile-toggle-menu"><i class='bx bx-menu'></i>
					</div>

					  <div class="position-relative search-bar d-lg-block d-none" data-bs-toggle="modal" data-bs-target="#SearchModal">
						<input class="form-control px-5" disabled type="search" placeholder="Search">
						<span class="position-absolute top-50 search-show ms-3 translate-middle-y start-0 top-50 fs-5"><i class='bx bx-search'></i></span>
					  </div>


					  <div class="top-menu ms-auto">
						<ul class="navbar-nav align-items-center gap-1">
							<li class="nav-item mobile-search-icon d-flex d-lg-none" data-bs-toggle="modal" data-bs-target="#SearchModal">
								<a class="nav-link" href="avascript:;"><i class='bx bx-search'></i>
								</a>
							</li>
							
							<li class="nav-item dark-mode d-none d-sm-flex">
								<a class="nav-link dark-mode-icon" href="javascript:;"><i class='bx bx-moon'></i>
								</a>
							</li>

			@php 
				$unreadNotifications = auth()->user()->unreadNotifications()->count();

			@endphp	

							<li class="nav-item dropdown dropdown-large">
								
								<a class="nav-link dropdown-toggle dropdown-toggle-nocaret position-relative" href="#" data-bs-toggle="dropdown">
									@if($unreadNotifications > 0)
									<span class="alert-count unread-alert">{{$unreadNotifications}}</span>
									@else 
									@endif
									<i class='bx bx-bell'></i>
								</a>
								<div class="dropdown-menu dropdown-menu-end">
									<a href="javascript:;">
										<div class="msg-header">
											<p class="msg-header-title">Notifications</p>
										</div>
									</a>
									<div class="header-notifications-list notifications-container">
			@php 
				$staffNotifications = Auth::user()->unreadNotifications;

			@endphp

					@forelse($staffNotifications as $notification)
					<a data-id="{{$notification->id}}" onClick= "NotificationsCount(this)" class="dropdown-item" href="javascript:;">
						<div class="d-flex align-items-center">
							<div class="">
								<img src="{{isset($notification->data['student_image']) ? asset('upload/student_images/' . $notification->data['student_image']) : asset('upload/no_image.jpg') }}" class="msg-avatar" alt="user avatar">
							</div>
							<div class="notificationsMessage flex-grow-1 ">
								<h6 class="msg-name">New Order<span class="msg-time float-end">{{Carbon\Carbon::parse($notification->created_at)->diffForHumans() }}</span></h6>
								<p class="msg-info">{{$notification->data['message']}}</p>
							</div>
						</div>
					</a>
					@empty

					@endforelse
									</div>
									<a href="javascript:;">
										<div class="text-center msg-footer">
											<button class="btn btn-primary w-100">View All Notifications</button>
										</div>
									</a>
								</div>
							</li>
							<li class="nav-item dropdown dropdown-large">
								<a class="nav-link dropdown-toggle dropdown-toggle-nocaret position-relative" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"> <span class="alert-count">8</span>
									<i class='bx bx-shopping-bag'></i>
								</a>
								<div class="dropdown-menu dropdown-menu-end">
									<a href="javascript:;">
										<div class="msg-header">
											<p class="msg-header-title">My Cart</p>
											<p class="msg-header-badge">10 Items</p>
										</div>
									</a>
									<div class="header-message-list">
										<a class="dropdown-item" href="javascript:;">
											<div class="d-flex align-items-center gap-3">
												<div class="position-relative">
													<div class="cart-product rounded-circle bg-light">
														<img src="assets/images/products/11.png" class="" alt="product image">
													</div>
												</div>
												<div class="flex-grow-1">
													<h6 class="cart-product-title mb-0">Men White T-Shirt</h6>
													<p class="cart-product-price mb-0">1 X $29.00</p>
												</div>
												<div class="">
													<p class="cart-price mb-0">$250</p>
												</div>
												<div class="cart-product-cancel"><i class="bx bx-x"></i>
												</div>
											</div>
										</a>
									</div>
									<a href="javascript:;">
										<div class="text-center msg-footer">
											<div class="d-flex align-items-center justify-content-between mb-3">
												<h5 class="mb-0">Total</h5>
												<h5 class="mb-0 ms-auto">$489.00</h5>
											</div>
											<button class="btn btn-primary w-100">Checkout</button>
										</div>
									</a>
								</div>
							</li>
						</ul>
					</div>

					@php
						$id = Auth::user()->id;
						$profileData = app\Models\User::find($id);
					@endphp

					<div class="user-box dropdown px-3">
						<a class="d-flex align-items-center nav-link dropdown-toggle gap-3 dropdown-toggle-nocaret" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
							<img src="{{ (!empty($profileData->photo))? url('upload/instructor_images/'.$profileData->photo) : url('upload/no_image.jpg')  }}" class="user-img" alt="user avatar">
							<div class="user-info">
								<p class="user-name mb-0">{{$profileData->name}}</p>
								<p class="designattion mb-0">{{$profileData->email}}</p>
							</div>
						</a>
						<ul class="dropdown-menu dropdown-menu-end">
							<li><a class="dropdown-item d-flex align-items-center" href="{{route('staff.profile')}}"><i class="bx bx-user fs-5"></i><span>Profile</span></a>
							</li>
							<li><a class="dropdown-item d-flex align-items-center" href="{{route('staff.password')}}"><i class="bx bx-cog fs-5"></i><span>Change Password</span></a>
							</li>
							<li><a class="dropdown-item d-flex align-items-center" href="javascript:;"><i class="bx bx-home-circle fs-5"></i><span>Dashboard</span></a>
							</li>
							<li><a class="dropdown-item d-flex align-items-center" href="javascript:;"><i class="bx bx-dollar-circle fs-5"></i><span>Earnings</span></a>
							</li>
							<li><a class="dropdown-item d-flex align-items-center" href="javascript:;"><i class="bx bx-download fs-5"></i><span>Downloads</span></a>
							</li>
							<li>
								<div class="dropdown-divider mb-0"></div>
							</li>
							<li><a class="dropdown-item d-flex align-items-center" href="{{route('staff.logout')}}"><i class="bx bx-log-out-circle"></i><span>Logout</span></a>
							</li>
						</ul>
					</div>
				</nav>
			</div>
		</header>

<script>
function NotificationsCount(element) {
    let notsClicked = $(element).data('id');

    $.ajax({
        url: '/read/notification/' + notsClicked,
        type: 'GET',
        dataType: 'json',

        success: function(response) {

            // hide only clicked notification
            $(element).closest('a.dropdown-item').fadeOut();

            // update badge
            let alertCount = parseInt($('.unread-alert').text());
            if(alertCount > 0) alertCount--;
            $('.unread-alert').text(alertCount);
            if(alertCount === 0) $('.unread-alert').hide();

        },
        error:function(){
            console.log('error executing ajax');
        }
    });
}
</script>		

<!-- <script type="text/javascript">
	function NotificationsCount(element) {
		let notsContainer = $(element);
		let notsClicked = $(element).data('id');
		let alertCount = parseInt($('.unread-alert').text());

		// console.log(notsClicked + ' and ' + alertCount);

		$.ajax({
			url: '/read/notification/'+notsClicked,
			dataType: 'json',
			type: 'get',

			success:function(response){
				let notificationsContent = '';
				
				$.each(response.staff, function(key, value) {
				notificationsContent +=

					`<a class="dropdown-item" href="javascript:;">
						<div class="d-flex align-items-center">
							<div class="user-online">
								<img src="assets/images/avatars/avatar-1.png" class="msg-avatar" alt="user avatar">
							</div>
							<div data-id="${value.id}" onClick= "NotificationsCount(this)" class="flex-grow-1 ">
								<h6 class="msg-name">New Order<span class="msg-time float-end">
								<span class="msg-time float-end">
								${(() => {
									let s = Math.floor((new Date() - new Date(value.created_at))/1000);
									if(s < 60) return s === 1 ? '1 second ago' : s + ' seconds ago';
									if(s < 3600) { let m = Math.floor(s/60); return m === 1 ? '1 minute ago' : m + ' minutes ago'; }
									if(s < 86400) { let h = Math.floor(s/3600); return h === 1 ? '1 hour ago' : h + ' hours ago'; }
									let d = Math.floor(s/86400); return d === 1 ? '1 day ago' : d + ' days ago';
                        		})()}
								</span>
								</h6>
								<p class="msg-info">${value.data.message}</p>
							</div>
						</div>
					</a>`


				})
				notsContainer.hide();
				$('.notifications-container').html(notificationsContent);
				if (alertCount > 0) {
					alertCount--;
					$('.unread-alert').text(alertCount);
				}else{
					$('.unread-alert').hide();
				}

			},
			error:function(response){
				console.log('error executing ajax');
			}
		})	
		
	}
	
</script> -->