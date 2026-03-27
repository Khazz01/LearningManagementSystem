<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Intervention\Image\Drivers\Imagick;
use Intervention\Image\ImageManager;
use App\Models\blogCategory;
use App\Models\blogPost;
use Carbon\Carbon;

class BlogController extends Controller
{
    //
    public function AllBlogCategoriesView(){
        $blogCategories = blogCategory::orderBy('id', 'ASC')->get();
        return view('admin.Backend.blog.all_blog_categories', compact('blogCategories'));
    }

    public function AddBlogCategory(Request $request){
        $request->validate([
            'category_name' => 'required||string'
        ]);

        $category_name = $request->category_name;
        $category_slug = strtolower(str_replace(' ', '-', $category_name));

        blogCategory::insert([
            'category_name' => $category_name,
            'category_slug' => $category_slug,
            'created_at' => Carbon::now(),
        ]);

        $notification = array(
            'message' => 'Blog category added successfully',
            'alert-type' => 'success',
        );

        return back()->with($notification);

    }

    public function UpdateBlogCategory(Request $request, $id){

        $categoryId = blogCategory::find($id);

        $category_name = $request->category_name;
        $category_slug = strtolower(str_replace(' ', '-', $category_name));
        $categoryId->update([
          'category_name' => $category_name,
          'category_slug' => $category_slug
        ]);

        $notification = array(
            'message' => 'Blog category updated successfully',
            'alert-type' => 'success',
        );

        return back()->with($notification);
    }

    public function DeleteBlogCategory($id){
        blogCategory::find($id)->delete();
        $notification = array(
            'message' => 'Blog category deleted successfully',
            'alert-type' => 'success',
        );

        return back()->with($notification);
    }

     public function AllBlogPostsView(){
        $blogPost = blogPost::orderBy('id', 'ASC')->get();
        return view('admin.Backend.blog.all_blog_post', compact('blogPost'));
    }

    public function AddBlogPostView(){
     $blogCategories = blogCategory::latest()->get();
     return view('admin.Backend.blog.add_blog_post', compact('blogCategories'));
    }

      public function AddBlogPost(Request $request){
        $blogCategoryId = $request->blog_cat_id;
        $slug = strtolower(str_replace(' ', '-', $request->title));

        $get_image = $request->file('image');
        $name_gen = hexdec(uniqid()).'.'.$get_image->getClientOriginalExtension();
        $image = ImageManager::imagick()->read( $get_image);
        $image->resize(370, 247)->save('upload/blog/images/'.$name_gen);
        $save_image = "upload/blog/images/".$name_gen;

        $blogPost = new blogPost;

        $blogPost->blog_category_id = $blogCategoryId;
        $blogPost->title = $request->title;
        $blogPost->slug = $slug;
        $blogPost->image = $save_image;
        $blogPost->tags = $request->tags;
        $blogPost->description = $request->description;
        $blogPost->created_at = Carbon::now();


        $blogPost->save();

        $notification = array(
            'message' => 'Blog Post added successfully',
            'alert-type' => 'success',
        );

        return redirect()->route('blog.posts')->with($notification);

    }

    public function EditBlogPostView($id){
        $blogCategories = blogCategory::latest()->get();
        $blogPost = blogPost::find($id);
        return view('admin.Backend.blog.edit_blog_post', compact('blogPost', 'blogCategories'));
    }

    public function UpdateBlogPost(Request $request){
        $postId = $request->id;

        $BlogPostdata =  blogPost::find($postId);

        if($request->file('image')){
            $get_image = $request->file('image');
            @unlink(public_path($BlogPostdata->image));
            $name_gen = hexdec(uniqid()).'.'.$get_image->getClientOriginalExtension();
            $image = ImageManager::imagick()->read( $get_image);
            $image->resize(370, 247)->save('upload/blog/images/'.$name_gen);
            $save_url = "upload/blog/images/".$name_gen;
    
            $BlogPostdata->update([
                'blog_category_id' => $request->blog_cat_id,
                'title' => $request->title,
                'slug' => strtolower(str_replace(' ', '-',$request->title)),
                'description' => $request->description,
                'tags' =>$request->tags,
                'image' => $save_url,
            ]);
    
            $notification = array(
                'message'=> 'Blog Post updated successfully',
                'alert-type'=> 'success'
            );
            return redirect()->route('blog.posts')->with($notification);
        }else{
            $BlogPostdata->update([
                'blog_category_id' => $request->blog_cat_id,
                'title' => $request->title,
                'slug' => strtolower(str_replace(' ', '-',$request->title)),
                'description' => $request->description,
                'tags' =>$request->tags,
            ]);
            $notification = array(
                'message'=> 'Blog Post updated successfully',
                'alert-type'=> 'success'
            );
            return redirect()->route('blog.posts')->with($notification);
        }
    }


    public function DeleteBlogPost($id){
        $blogPost = blogPost::find($id);
        $image = $blogPost->image;
        unlink($image);
        $blogPost->delete();
         $notification = array(
            'message' => 'Blog Post deleted successfully',
            'alert-type' => 'success',
        );

        return back()->with($notification);
    }
}
