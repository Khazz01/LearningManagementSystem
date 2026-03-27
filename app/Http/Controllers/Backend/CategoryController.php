<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Subcategory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Intervention\Image\Drivers\Imagick;
use Intervention\Image\ImageManager;
use Illuminate\Support\Facades\Storage;
 
class CategoryController extends Controller
{
    // view all categories
    public function categoryView(){
        $categoryData = Category::latest()->get();
        return view('admin.backend.category.all_category', compact('categoryData'));
    }

    public function addCategoryView(){
        return view('admin.backend.category.add_category');
    }

    public function addNewCategory(Request $request){
        if($request->file('category_image')){
        $get_image = $request->file('category_image');
        $name_gen = hexdec(uniqid()).'.'.$get_image->getClientOriginalExtension();
        $image = ImageManager::imagick()->read( $get_image);
        $image->resize(300, 200)->save('upload/category_images/'.$name_gen);
        $save_url = "upload/category_images/".$name_gen;

        Category::insert([
            'name' => $request->category_name,
            'slug' => strtolower(str_replace(' ', '-',$request->category_name)),
            'image' => $save_url,
        ]);

        $notification = array(
            'message'=> 'Category successfully added',
            'alert-type'=> 'success'
        );
        return redirect()->route('all.Categories')->with($notification);
    }else{
        $notification = array(
            'message'=> 'Please add a category image',
            'alert-type'=> 'error'
        );
        return redirect()->route('all.Categories')->with($notification);
    }

    }

    public function editCategoryView($id){
        $category = Category::find($id);
        return view("admin.backend.category.edit_category", compact('category'));
    }

    public function UpdateCategory(Request $request){
        $cat_id = $request->id;

        if($request->file('category_image')){
            $get_image = $request->file('category_image');
            $name_gen = hexdec(uniqid()).'.'.$get_image->getClientOriginalExtension();
            $image = ImageManager::imagick()->read( $get_image);
            $image->resize(300, 200)->save('upload/category_images/'.$name_gen);
            $save_url = "upload/category_images/".$name_gen;
    
            Category::find($cat_id)->update([
                'name' => $request->category_name,
                'slug' => strtolower(str_replace(' ', '-',$request->category_name)),
                'image' => $save_url,
            ]);
    
            $notification = array(
                'message'=> 'Category updated successfully',
                'alert-type'=> 'success'
            );
            return redirect()->route('all.Categories')->with($notification);
        }else{
            Category::find($cat_id)->update([
                'name' => $request->category_name,
                'slug' => strtolower(str_replace(' ', '-',$request->category_name))
            ]);
            $notification = array(
                'message'=> 'Category updated successfully',
                'alert-type'=> 'success'
            );
            return redirect()->route('all.Categories')->with($notification);
        }
    }

    public function DeleteCategory($id){
        $cat_id = Category::find($id);
        $image = $cat_id->image;
        unlink($image);
        Category::find($id)->delete();

        $notification = array(
            'message'=> 'Category deleted successfully',
            'alert-type'=> 'success'
        );
        return redirect()->back()->with($notification);
    }


    // SUB CATEGORIES
    public function subCategoryView(){
        $subCategoryData = Subcategory::latest()->get();        
        return view('admin.backend.subcategory.all_sub_category', compact('subCategoryData'));
    }

    public function addSubCategoryView(){
        $categoryData = Category::latest()->get();
        return view('admin.backend.subcategory.add_sub_category', compact('categoryData'));
    }

    public function addNewSubCategory(Request $request){

        Subcategory::insert([
            'category_id' => $request->category_id,
            'name' => $request->subcategory_name,
            'slug' => strtolower(str_replace(' ', '-', $request->subcategory_name)),
        ]);


        $notification = array(
            'message' => "Sub Category added successfully",
            'alert-type'=> 'success'
        );

        return redirect()->route("all.Sub.Categories")->with($notification); 
    }

    public function editSubCategoryView($id){
        $categoryData = Category::latest()->get();
        $sub_cat = Subcategory::find($id);
        return view('admin.Backend.subCategory.edit_sub_category', compact('sub_cat', 'categoryData'));
    }

    public function UpdateSubCategory(Request $request){

        $sub_cat_it = $request->id;
        Subcategory::find($sub_cat_it)->update([ 
            'category_id' => $request->category_id, 
            'name'=> $request->sub_category_name,
            'slug'=> strtolower(str_replace(' ', '-', $request->sub_category_name))
        ]);

        $notification = array(
            'message' => 'Sub Category updated successfully',
            'alert-type'=> 'success'
        );

        return redirect()->route("all.Sub.Categories")->with($notification);
        
    }

    public function DeleteSubCategory($id){
        Subcategory::find($id)->delete();

        $notification = array(
            'message' => 'Sub Category deleted successfully',
            'alert-type' => 'success'
        );

        return back()->with($notification);
    }
}
