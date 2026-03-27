@extends('staff.staff_dashboard')

@section('staff')


	<div class="page-content">
				<div class="chat-wrapper">
					<div class="chat-sidebar">
						<div class="chat-sidebar-header">
							<div class="d-flex align-items-center">
								<div class="chat-user-online">
									<img src="{{ (!empty($profileData->photo))? url('upload/admin_images/'.$profileData->photo) : url('upload/no_image.jpg')  }}" width="45" height="45" class="rounded-circle" alt="" />
								</div>
								<div class="flex-grow-1 ms-2">
									<p class="mb-0">{{$profileData->name}}</p>
								</div>
								<div class="dropdown">
									<div class="cursor-pointer font-24 dropdown-toggle dropdown-toggle-nocaret" data-bs-toggle="dropdown"><i class='bx bx-dots-horizontal-rounded'></i>
									</div>
								</div>
							</div>
							<div class="mb-3"></div>
							<div class="input-group input-group-sm"> <span class="input-group-text bg-transparent"><i class='bx bx-search'></i></span>
								<input type="text" class="form-control" placeholder="People, groups, & messages"> <span class="input-group-text bg-transparent"><i class='bx bx-dialpad'></i></span>
							</div>
						</div>
						<div class="chat-sidebar-content">
							<div class="tab-content" id="pills-tabContent">
								<div class="tab-pane fade show active" id="pills-Chats">
									<div class="p-3">
									
									</div>
									<div class="chat-list">
										<div class="list-group list-group-flush">
											<a href="javascript:;" class="list-group-item">
												<div class="d-flex">
													<div class="chat-user-online">
														<img src="{{(!empty($questionDetails->student->photo))? url('upload/student_images/'.$questionDetails->student->photo) : url('upload/no_image.jpg')}}" width="42" height="42" class="rounded-circle" alt="" />
													</div>
													<div class="flex-grow-1 ms-2">
														<h6 class="mb-0 chat-title">{{$questionDetails->student->name}}</h6>
														<p class="mb-0 chat-msg">Student</p>
													</div>
													<div class="chat-time">{{Carbon\Carbon::parse($questionDetails->created_at)->diffForHumans()}}</div>
												</div>
											</a>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="chat-header d-flex align-items-center">
						<div class="chat-toggle-btn"><i class='bx bx-menu-alt-left'></i>
						</div>
                        <h4>{{$questionDetails->courseQuestions->course_name}}</h4>
						<div class="chat-top-header-menu ms-auto"> <a href="javascript:;"><i class='bx bx-video'></i></a>
							<a href="javascript:;"><i class='bx bx-phone'></i></a>
							<a href="javascript:;"><i class='bx bx-user-plus'></i></a>
						</div>
					</div>
					<div class="chat-content">
						<div class="chat-content-leftside">
							<div class="d-flex">
								<img src="{{(!empty($questionDetails->student->photo))? url('upload/student_images/'.$questionDetails->student->photo) : url('upload/no_image.jpg')}}" width="48" height="48" class="rounded-circle" alt="" />
								<div class="flex-grow-1 ms-2">
									<p class="mb-1 chat-time">{{$questionDetails->subject}}, {{Carbon\Carbon::parse($questionDetails->created_at)->diffForHumans()}}</p>
									<p class="chat-left-msg">{{$questionDetails->question}}</p>
								</div>
							</div>
						</div>

						@forelse($reply as $rep)
						<div class="chat-content-rightside">
							<div class="d-flex ms-auto">
								<div class="flex-grow-1 me-2">
									<p class="mb-0 chat-time text-end">you, {{$rep->created_at->format('H:i A')}}</p>
									<p class="chat-right-msg">{{$rep->answer}}</p>
								</div>
							</div>
						</div>	
						@empty
						@endforelse

					</div>
					<form action="{{route('staff.reply')}}" method="POST">
						@csrf
					<input type="hidden" name="question_id" value="{{$questionDetails->id}}">
					<input type="hidden" name="course_id" value="{{$questionDetails->course_id}}">
					<!-- <input type="hidden" name="user_id" value="{{$profileData->id}}"> -->
					<input type="hidden" name="staff_id" value="{{$profileData->id}}">

					<div class="chat-footer d-flex align-items-center">
						<div class="flex-grow-1 pe-2">
							<div class="input-group">	<span class="input-group-text"><i class='bx bx-smile'></i></span>
								<input type="text" name="answer" class="form-control" placeholder="Type a message">
							</div>
						</div>
						<div class="chat-footer-menu"> <a href="javascript:;"><i class='bx bx-file'></i></a>
						<button type="submit"><i class='ini ini-reply'></i>Send</button>
							<a href="javascript:;"><i class='bx bxs-contact'></i></a>
							<a href="javascript:;"><i class='bx bx-microphone'></i></a>
							<a href="javascript:;"><i class='bx bx-dots-horizontal-rounded'></i></a>
						</div>
					</div>
					</form>

					<!--start chat overlay-->
					<div class="overlay chat-toggle-btn-mobile"></div>
					<!--end chat overlay-->
				</div>
			</div>
@endSection