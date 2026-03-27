@extends('frontend.dashboard.student_dashboard')

@section('student')

<div id="app">
  <chat-message 
    :user-photo ='@json($profile->photo)'
    :full-user-photo='@json(asset("upload/student_images/" . $profile->photo))'
    :username='@json($profile->name)'
    :receiver-profile='@json($receiverProfile)'
    :message='@json($messages)'>
  </chat-message>
</div>
	


@endsection