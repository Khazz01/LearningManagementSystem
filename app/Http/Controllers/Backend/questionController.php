<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Questions;
use App\Models\Answer;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Notification;
use App\Notifications\studentQuestion;

class questionController extends Controller
{
    //

   public function Askquestion(Request $request)
{
    $course_id = $request->course;

    $staffId = $request->staff;
    $staff = User::find($staffId);
    $student = auth()->user();
    
    Questions::create([
        'user_id'   => auth()->id(),
        'course_id' => $request->course,
        'staff_id'  => $request->staff,
        'subject'   => $request->subject,
        'question'  => $request->question,
        'created_at' => Carbon::now(),
    ]);

    $staff->notify(new studentQuestion($student));

    return redirect()->route('course.view', $course_id)->with([
        'message' => 'Your question has been posted',
        'alert-type' => 'success'
    ]);
}

    public function StaffAllquestions(){
        $staff_id = auth()->user()->id;
        $questions = Questions::where('staff_id', $staff_id)->latest()->get();
        return view('staff.Backend.questions_and_answers.questions', compact('questions'));
    }

    public function questionDetails($id){
    $questionDetails = Questions::find($id);
    $staff_id = auth()->user()->id;
    $profileData = User::find($staff_id);
    $reply = Answer::where('questionid', $id)->where('userid', $staff_id)->orderBy('id', 'ASC')->get();
        return view('staff.Backend.questions_and_answers.question_details', compact('questionDetails', 'profileData', 'reply' ));
    }

    public function staffReply(Request $request){
        $user_id = $request->staff_id;
        $course_id = $request->course_id;
        $question_id = $request->question_id;

        Answer::insert([
        'userid' => $user_id,
        'course_id' => $request->course_id,
        'questionid' => $question_id,
        'answer' => $request->answer,
        'created_at' => Carbon::now(),
        ]);

          $notification = array(
            'message' => 'Reply sent Successfuly',
            'alert-type' => 'success'
        );

        return redirect()->route('all.staff.question')->with($notification);
    }

     public function studentReply(Request $request){

        $user_id = auth()->user()->id;
        $course_id = $request->course_id;
        $question_id = $request->questionid;

        Answer::insert([
        'userid' => $user_id,
        'course_id' => $request->course_id,
        'questionid' => $question_id,
        'answer' => $request->reply,
        'created_at' => Carbon::now(),
        ]);

          $notification = array(
            'message' => 'Reply sent Successfuly',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);
    }

   
}
