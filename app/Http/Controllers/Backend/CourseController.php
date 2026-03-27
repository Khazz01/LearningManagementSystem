<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Course_goal;
use App\Models\Course_lecture;
use App\Models\Course_section;
use App\Models\SubCategory;
use App\Models\Course;
use Intervention\Image\Drivers\Imagick;
use Intervention\Image\ImageManager;
use Carbon\Carbon;

class CourseController extends Controller
{
    public function allCourseView(){
        $id = Auth::user()->id;
        $courseData = Course::where('staff_id', $id)->orderBy('id', 'desc')->get();
        return view('staff.Backend.all_courses', compact('courseData'));
    }

    public function addCourseView(){
        $categories = Category::latest()->get();
        return view ('staff.Backend.add_courses', compact('categories'));
    }

    public function GetSubCategory($category_id){
        $sub_cat = SubCategory::where('category_id', $category_id)->orderBy('name', 'ASC')->get();
        return json_encode($sub_cat);
    }

    public function AddNewCourse(Request $request){
        try {
        $request->validate([
            'video' => 'required|mimes:mp4|max:10000',
            'course_goals' => 'nullable|array',
            'course_image' => 'required',
            'course_goals.*' => 'nullable|string|min:3' 
        ]);

        $get_image = $request->file('course_image');
        $name_gen = hexdec(uniqid()).'.'.$get_image->getClientOriginalExtension();
        $image = ImageManager::imagick()->read( $get_image);
        $image->resize(370, 246)->save('upload/course/thumbnail/'.$name_gen);
        $save_url = "upload/course/thumbnail/".$name_gen;

        $get_video = $request->file('video');
        $video_name_gen = time().'.'.$get_video->getClientOriginalExtension();
        $get_video->move(public_path('upload/course/video/'),$video_name_gen);
        $save_video = "upload/course/video/".$video_name_gen;

        $id = Auth::user()->id;
        $course_id = Course::InsertGetId([
            'category_id'=>$request->category_id,
            'subcategory_id'=>$request->subcategory_id,
            'staff_id'=>$id,
            'course_title'=>$request->course_title,
            'course_name'=>$request->course_name,
            'course_name_slug'=>strtolower(str_replace(' ', '-', $request->course_name)),
            'course_image'=> $save_url,
            'description'=> $request->description,
            'video'=> $save_video,
            'prerequisites'=> $request->prerequisites,
            'label'=> $request->label,
            'resources'=> $request->resources,
            'certificate'=> $request->certificate,
            'duration'=> $request->duration,
            'selling_price'=> $request->selling_price,
            'discount_price'=> $request->discount_price,
            'featured'=> $request->featured,
            'bestseller'=> $request->bestseller,
            'highestrated'=> $request->highestrated,
            'status' => 1,
            'created_at'=> Carbon::now(),
        ]);
        

        $goal = $request->course_goals;
        $goalCount = Count($goal);

if (!empty($goal) && is_array($goal)) { // Ensure it's an array and not empty
    for ($i=0; $i < $goalCount ; $i++) { 
        // Save to database
        $goals_count = new Course_goal();
        $goals_count->course_id = $course_id;
        $goals_count->goal_name = $goal[$i];
        $goals_count->save();
    }
}

// If no goals were provided, show a warning

    // Redirect AFTER processing all goals
    return redirect()->route('all.courses')->with([
        'message' => 'Course Inserted Successfully',
        'alert-type' => 'success'
    ]);       

    } catch (\Exception $e) {
        return back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }       
}

    public function editCourseView($id){
        $course = Course::find($id);
        $category = Category::latest()->get();
        $subcategory = SubCategory::latest()->get();
        $course_goals = Course_goal::where('course_id', $id)->get();
        $course_goal = Course_goal::latest()->get();
        return view('staff.Backend.edit_course', compact('course', 'category', 'subcategory', 'course_goals'));
    }

    public function UpdateCourse(Request $request){
        $course_id = $request->id;
        $id = Auth::user()->id;
         Course::find($course_id)->update([
            'category_id'=>$request->category_id,
            'subcategory_id'=>$request->subcategory_id,
            'course_title'=>$request->title,
            'course_name'=>$request->name,
            'course_name_slug'=>strtolower(str_replace(' ', '-', $request->course_name)),
            'description'=> $request->description,
            'prerequisites'=> $request->prerequisites,
            'label'=> $request->label,
            'resources'=> $request->resources,
            'certificate'=> $request->certificate,
            'duration'=> $request->duration,
            'selling_price'=> $request->selling_price,
            'discount_price'=> $request->discount_price,
            'featured'=> $request->featured,
            'bestseller'=> $request->bestseller,
            'highestrated'=> $request->highestrated,
        ]);

        $notification = array(
            'message' => 'Course Updated Successfuly',
            'alert-type' => 'success'
        );

        return redirect()->route('all.courses')->with($notification);
        
    }

    public function UpdateCourseImage(Request $request){
     
        $id = $request->id;
        $old_image = $request->old_image;

       
            $get_image = $request->file('course_image');
            $name_gen = hexdec(uniqid()).'.'.$get_image->getClientOriginalExtension();
            $image = ImageManager::imagick()->read( $get_image);
            $image->resize(370, 246)->save('upload/course/thumbnail/'.$name_gen);
            $new_image = "upload/course/thumbnail/".$name_gen;

            if (file_exists($old_image)) {
                unlink($old_image);
            }

        Course::find($id)->update([
            
            'course_image' => $new_image,
            'updated_at' => Carbon::now()
        ]);

        $notification = array(
            'message' => ' Course Image Updated Successfuly',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);
    }

    public function UpdateCourseVideo(Request $request){
        $id = $request->id;
        $old_video = $request->old_video;

        $get_video = $request->file('video');
        $video_name_gen = time().'.'.$get_video->getClientOriginalExtension();
        $get_video->move(public_path('upload/course/video/'),$video_name_gen);
        $save_video = "upload/course/video/".$video_name_gen;

        if (file_exists($old_video)) {
            unlink($old_video);
        }

        Course::find($id)->update([
            'video' => $save_video,
            'updated_at' => Carbon::now()
        ]);

        $notification = array(
            'message' => 'Course Video Updated Successfully',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);
    }

    public function UpdateCourseGoals(Request $request){
        $id = $request->id;
        $goal = $request->course_goals;
        $goalCount = Count($request->course_goals);
        $existingGoal = Course_goal::where('course_id', $id)->exists();

        if($goal == Null){
            return redirect()->back();
        }  else if ($existingGoal) {
            Course_goal::where('course_id', $id)->delete();
            for ($i=0; $i <$goalCount ; $i++) { 
                // Save to database
                $goals_count = new Course_goal();
                $goals_count->course_id = $id;
                $goals_count->goal_name = $goal[$i];
                $goals_count->save();
            }
        }
        else if (!$existingGoal) {
            for ($i=0; $i <$goalCount ; $i++) { 
                // Save to database
                $goals_count = new Course_goal();
                $goals_count->course_id = $id;
                $goals_count->goal_name = $goal[$i];
                $goals_count->save();
            }
        }
        $notification = array(
            'message' => 'Course Goals Updated Successfully',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);
    }

    public function DeleteCourse($id)
    {
        $data = Course::find($id); // Get a single course record

        // Delete course image if it exists
        if (!empty($data->course_image) && file_exists(public_path($data->course_image))) {
            unlink(public_path($data->course_image));
        }
    
        // Delete video if it exists
        if (!empty($data->video) && file_exists(public_path($data->video))) {
            unlink(public_path($data->video));
        }
        
        $courseData = Course_goal::where('course_id', $id);

        // Finally, delete the course record from the database
        $data->delete();
        $courseData->delete();
    
        return redirect()->back()->with('success', 'Course deleted successfully');
    }

    public function CourseLectureView($id){
        $course = Course::find($id);
        $section = Course_section::where('course_id', $id)->get();
        return view('staff.Backend.section.courseLecture', compact('course', 'section'));
    }

    public function addCourseSection(Request $request){
        $courseid = $request->course_id;
        Course_section::insert([
            'section_title' => $request->section_title,
            'course_id' => $courseid,
            'created_at' => Carbon::now()
        ]);

        $notification = array(
            'message'=> 'Section Added Successfully',
            'alert-type'=> 'success'
        );
        return redirect()->back()->with($notification);
    }


    public function DeleteSection($id){
        $section =  Course_section::find($id);
        $section->lectures()->delete();
        $section->delete();
        $notification = array(
            'message'=> 'Section Deleted Successfully',
            'alert-type'=> 'success'
        );
        return redirect()->back()->with($notification);
    }
    public function SaveLecture(Request $request){
        $lecture = new Course_lecture();
        $lecture->course_id = $request->course_id;
        $lecture->section_id = $request->section_id;
        $lecture->lecture_title = $request->lecture_title;
        $lecture->url = $request->url;
        $lecture->content = $request->content; // Corrected to match JavaScript key
    
        $lecture->save();
    
        return response()->json([
            'message' => 'Lecture added successfully',
            'alert_type' => 'success',
            'lecture_id' => $lecture->id, // Optional: useful if you want to use it on the frontend
        ]);
    }
    
    public function EditLecture($id){
        $lecture = Course_lecture::find($id);
        return view('staff.Backend.section.lecture.edit_course_lecture', compact('lecture'));
    }

    public function UpdateLecture(Request $request){

         Course_lecture::find($request->id)->update([
            'lecture_title' => $request->lecture_title,
            'url' => $request->lecture_url,
            'content' => $request->lecture_content,
         ]);

         $notification = array(
            'message' => 'Course Lecture Updated Succesfully',
            'alert-type' => 'success',
         );

         return redirect()->back()->with($notification);

    }

    public function DeleteLecture($id){
        Course_lecture::find($id)->delete();
        $notification = array(
            'message' => 'Course Lecture Deleted Succesfully',
            'alert-type' => 'success',
         );

         return redirect()->back()->with($notification);
    }
}
