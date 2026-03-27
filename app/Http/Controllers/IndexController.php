<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Course;
use App\Models\Category;
use App\Models\SubCategory;
use App\Models\Course_goal;
use App\Models\Course_lecture;
use App\Models\Course_section;
use App\Models\Reviews;
use App\Models\Order;
use App\Models\blogPost;
use App\Models\blogCategory;
use Illuminate\Support\Facades\Hash;

class IndexController extends Controller
{
    public function Index(){
        $blogPost = blogPost::latest()->limit(6)->get();
        $blogCategory = blogCategory::latest()->get();
        $featuredCourses = Course::where('status', 1)->where('featured', 1)->orderBy('id', 'DESC')->limit(6)->get();
        $reviews = Reviews::where('status', 1)->latest()->get()->unique('user_id')->take(6);
        return view('frontend.index', compact('blogPost', 'blogCategory', 'featuredCourses', 'reviews'));
    }

    public function CourseDetails($id, $slug){
        $courseDetails = Course::find($id);
        $courseGoals = Course_goal::where('course_id', $id)->orderBy('id', 'ASC')->get();
        $courseLecture = Course_lecture::where('course_id', $id)->get();
        $courseSection = Course_section::where('course_id', $id)->get();
        $relatedCourse = Course::where('staff_id', $courseDetails->staff_id) ->where('id', '!=', $courseDetails->id)->inRandomOrder()->limit(3)->get();
        $relatedCourseNum = Course::where('staff_id', $courseDetails->staff_id)->get();
        $categories = Category::all();
        $relatedCategories = Course::where('category_id', $courseDetails->category_id) ->where('id', '!=', $courseDetails->id)->inRandomOrder()->limit(3)->get();
        $reviews = Reviews::where('course_id', $id)->where('status', 1)->latest()->get();
        $registeredStudents = Order::where('course_id', $id)->count();
        return view('frontend.course.course_details', compact('courseDetails', 'courseGoals', 'courseLecture', 'courseSection', 'relatedCourse', 'relatedCourseNum', 'categories','relatedCategories', 'reviews', 'registeredStudents' ));
    }

    public function Categories($id, $slug){
        $categories = Category::all();
        $courses = Course::where('category_id', $id)->get();
        $category = Category::find($id);
        return view('frontend.category.category_details', compact('courses', 'category', 'categories'));

    }

    public function subCategories($id, $slug){
        $subcategories = SubCategory::all();
        $courses = Course::where('subcategory_id', $id)->get();
        $subcategory = SubCategory::find($id);
        return view('frontend.category.subcategory_details', compact('courses', 'subcategory', 'subcategories'));

    }

    public function staffDetails($id, $name){
        $staffDetails = User::find($id);
        $staffCourses = Course::where('staff_id', $id)->orderBy('id', 'ASC')->get();
        return view('frontend.instructor.staff_details', compact('staffDetails', 'staffCourses'));
    }

    public function BlogDetails($id, $slug){
        $blogDetails = blogPost::find($id);
        $tags = explode(',', $blogDetails->tags);
        $blogCategory = blogCategory::latest()->get();
        $recentBlogPost = blogPost::where('id', '!=', $id)->orderBy('id', 'DESC')->limit(3)->get();
        return view('frontend.blog.blog_single', compact('blogDetails', 'tags', 'blogCategory', 'recentBlogPost'));
    }

    public function BlogCatList($id){
        $blogCatList = blogPost::where('blog_category_id', $id)->get();
        $blogCat = blogCategory::find($id);
        $blogCategory = blogCategory::latest()->get();
        $recentBlogPost = blogPost::where('id', '!=', $id)->orderBy('id', 'DESC')->limit(3)->get();
        return view('frontend.blog.blog_cat_list', compact('blogCatList', 'blogCat', 'blogCategory', 'recentBlogPost'));
    }

     public function BlogAll(){
        $blogs = blogPost::latest()->paginate(2);
        $blogCategory = blogCategory::latest()->get();
        $recentBlogPost = blogPost::orderBy('id', 'DESC')->limit(3)->get();
        return view('frontend.blog.all_blog', compact( 'blogs', 'blogCategory', 'recentBlogPost'));
    }
}
