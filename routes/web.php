<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\staffController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\Backend\CategoryController;
use App\Http\Controllers\Backend\CouponController;
use App\Http\Controllers\Backend\CourseController;
use App\Http\Controllers\Backend\settingController;
use App\Http\Controllers\Backend\orderController;
use App\Http\Controllers\Backend\questionController;
use App\Http\Controllers\Backend\ReportController;
use App\Http\Controllers\Frontend\WishListController;
use App\Http\Controllers\Frontend\CartController;
use App\Http\Controllers\Backend\ActiveUserController;
use App\Http\Controllers\Backend\BlogController;
use App\Http\Controllers\Backend\LiveChatController;
use App\Http\Controllers\Frontend\reviewsController;
use App\Http\Controllers\Backend\RolesAndPermissionsController;
use App\Http\Middleware\RedirectIfAuthenticate;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


Route::get('/keep-alive', function() {
 return response()->json(['status' => 'ok']);
})->middleware(['auth', 'update.online']);
Route::get('/', [IndexController::class, 'Index'])->name('/');
Route::get('/blog/cat/list/{id}', [IndexController::class, 'BlogCatList']);
Route::get('/blog', [IndexController::class, 'BlogAll'])->name('blog');
Route::get('/blog/single/{id}/{slug}', [IndexController::class, 'BlogDetails'])->name('blog.single');
Route::get('/course/details/{id}/{slug}', [IndexController::class, 'CourseDetails'])->name('course.details');
Route::get('/category/{id}/{slug}', [IndexController::class, 'Categories']);
Route::get('/subcategory/{id}/{slug}', [IndexController::class, 'subCategories']);
Route::get('/staff/details/{id}/{name}', [IndexController::class, 'staffDetails']);
Route::post('/addToWishlist/{id}', [WishListController::class, 'AddToWishList']);
Route::post('/addToCart/{id}', [CartController::class, 'addToCart']);
Route::get('/cartContents', [CartController::class, 'cartContent']);
Route::get('/miniCart', [CartController::class, 'miniCartContent']);
Route::get('/cart/remove/{id}', [CartController::class, 'removeCart']);
Route::get('/cart/data/', [CartController::class, 'cartContent']);
Route::get('/all/carts/data/', [CartController::class, 'allCartsData']);
Route::get('/all/carts/view/', [CartController::class, 'allCartsView']);
Route::get('/checkout', [CartController::class, 'CheckoutView'])->name('checkout');
Route::get('/shopping/cart/', [CartController::class, 'cartView'])->name('shopping.cart');
Route::post('/coupon/apply/', [CouponController::class, 'ApplyCouponCode']);
Route::post('/apply/staff/coupon/{id}', [CouponController::class, 'ApplyStaffCouponCode']);
Route::get('/coupon/applied/', [CouponController::class, 'ApplyCoupon']);
Route::get('/remove/coupon/', [CouponController::class, 'RemoveCoupon']);
Route::post('/payment', [CartController::class, 'Payment'])->name('payment');
Route::post('/stripe/order', [CartController::class, 'StripeOrder'])->name('stripe.order');
Route::post('/buyCourse/{id}', [CartController::class, 'BuyCourse']);
Route::post('/add/review', [reviewsController::class, 'AddReview'])->name('add.review');
Route::get('/get/reviews', [reviewsController::class, 'GetReviews']);
Route::controller(LiveChatController::class)->group(function(){
    Route::Post('/send-message', 'SendMessage');
    Route::Post('/reply-message', 'ReplyMessage');
    Route::get('/get-users', 'GetAllUsersChat');
    Route::get('/user-messages/{id}', 'GetUserMessages');
});

Route::get('/dashboard', function () {
    return view('frontend.dashboard.index');
})->middleware(['auth','roles:student', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php'; 

//PROTECT ADMIN DASHBOARD
Route::middleware(['auth', 'roles:admin'])->group(function(){
    Route::get('/admin/dashboard', [AdminController::class, 'AdminDashboard'])->name('admin.dashboard');
    Route::get('/admin/logout', [AdminController::class, 'AdminLogout'])->name('admin.logout');
    Route::get('admin/profile', [AdminController::class, 'AdminProfile'])->name('admin.profile');
    Route::post('admin/profile/store', [AdminController::class, 'AdminProfileStore'])->name('admin.profile.store');
    Route::get('admin/password', [AdminController::class, 'AdminPassword'])->name('admin.password');
    Route::post('admin/change/pass', [AdminController::class, 'AdminChangePass'])->name('admin.change.pass');
    Route::get('all/staff', [AdminController::class, 'allInstructor'])->name('all.staff');
    Route::post('update/staff/status', [AdminController::class, 'UpdateStaffStatus'])->name('update.staff.status');
    Route::get('admin/all/courses',  [AdminController::class, 'allCoursesView'])->name('admin.all.courses');
    Route::get('details/course/{id}',  [AdminController::class, 'courseDetails'])->name('details.course');
    Route::post('update/course/status', [AdminController::class, 'UpdateCourseStatus'])->name('update.course.status');

    // MANAGE ADMINS ROUTES
    Route::controller(AdminController::class)->group(function(){
        Route::get('all/admins/view', 'AllAdminView')->name('all.admins.view');
        Route::get('add/admin', 'AddAdminView')->name('add.admin');
        Route::post('add/new/admin', 'AddNewAdmin')->name('add.new.admin');
        Route::get('edit/admin/{id}', 'EditAdmin')->name('edit.admin');
        Route::post('update/admin', 'UpdateAdmin')->name('update.admin');
        Route::get('delete/admin/{id}', 'DeleteAdmin')->name('delete.admin');
    });
    // MANAGE ADMINS ENDS

    // CATEGORIES ROUTES
    Route::controller(categoryController::class)->group(function(){
        Route::get('all/Categories', 'categoryView')->name('all.Categories');
        Route::get('add/Category', 'addCategoryView')->name('add.Category');
        Route::Post('add/New/Category', 'addNewCategory')->name('add.New.Category');
        Route::get('edit/Category/{id}', 'editCategoryView')->name('edit.Category');
        Route::post('update/Category', 'UpdateCategory')->name('update.Category');
        Route::get('delete/Category/{id}', 'DeleteCategory')->name('delete.Category');


    // SUB CATEGORY
        Route::get('all/Sub/categories', 'subCategoryView')->name('all.Sub.Categories')->middleware('permission:subcategory.all');
        Route::get('add/Sub/Category', 'addSubCategoryView')->name('add.Sub.Category')->middleware('permission:subcategory.add');
        Route::Post('add/New/Sub/Category', 'addNewSubCategory')->name('add.New.Sub.Category');
        Route::get('edit/Sub/Category/{id}', 'editSubCategoryView')->name('edit.Sub.Category')->middleware('permission:subcategory.edit');
        Route::post('update/Sub/Category', 'UpdateSubCategory')->name('update.Sub.Category');
        Route::get('delete/Sub/Category/{id}', 'DeleteSubCategory')->name('delete.Sub.Category')->middleware('permission:subcategory.delete');;
    });

    //COUPONS ROUTES
    Route::controller(CouponController::class)->group(function(){
        Route::get('admin/all/coupons', 'AllCouponView')->name('admin.all.coupons')->middleware('permission:coupon.all');
        Route::get('add/Coupon', 'AddCouponView')->name('add.Coupon')->middleware('permission:coupon.add');
        Route::post('add/New/Coupon', 'AddCoupon')->name('add.New.Coupon');
        Route::get('edit/Coupon/{id}', 'EditCouponView')->name('edit.Coupon')->middleware('permission:coupon.edit');
        Route::post('update/Coupon', 'UpdateCoupon')->name('update.Coupon');
        Route::get('delete/Coupon/{id}', 'DeleteCoupon')->name('delete.Coupon')->middleware('permission:coupon.delete');;
    });
    


     Route::controller(RolesAndPermissionsController::class)->group(function(){
        Route::get('all/permissions', 'AllPermissionsView')->name('all.permissions');
        Route::get('add/permission', 'AddPemissionView')->name('add.permission');
        Route::post('add/New/permission', 'AddPermission')->name('add.New.permission');
        Route::get('edit/permission/{id}', 'EditPermissionView')->name('edit.permission');
        Route::post('update/permission', 'UpdatePermission')->name('update.permission');
        Route::get('delete/permission/{id}', 'DeletePermission')->name('delete.permission');
        Route::get('export/permission', 'ExportPermission')->name('export.permission');
        Route::post('import/permission', 'ImportPermission')->name('import.permission');
        Route::get('all/roles', 'AllRolesView')->name('all.roles');
        Route::post('add/roles', 'AddNewRoles')->name('add.roles');
        Route::post('update/role', 'UpdateRole')->name('update.role');
        Route::get('delete/role/{id}', 'DeleteRole')->name('delete.role');
        Route::get('all/roles/permission', 'AllRolesPermission')->name('all.roles.permission');
        Route::get('add/roles/permission', 'AddRolePermissionView')->name('add.roles.permission');
        Route::post('add/new/roles/permission', 'AddNewRolePermission')->name('add.new.roles.permission');
        Route::get('edit/role/permission/{id}', 'EditRolePermission')->name('edit.role.permissions');
        Route::get('delete/role/permission/{id}', 'DeleteRolePermission')->name('delete.role.permissions');
        Route::post('update/role/permission', 'UpdateRolePermission')->name('update.role.permissions');
    });

    Route::controller(settingController::class)->group(function(){
        Route::get('smtp/setiing', 'smtpSettingView')->name('smtp.setting');
        Route::post('update/smtpSettings/{id}', 'updateSmtpSettings')->name('update.smtpSettings');
        Route::get('site/setting/', 'SiteSettingsView')->name('site.setting');
        Route::post('update/siteSettings/', 'UpdateSiteSettings')->name('update.siteSettings');
    });

    Route::controller(BlogController::class)->group(function(){
        Route::get('blog/categories', 'AllBlogCategoriesView')->name('blog.categories');
        Route::post('add/blog/category', 'AddBlogCategory')->name('add.blog.category');
        Route::post('update/blog/category/{id}', 'UpdateBlogCategory')->name('update.blog.category');
        Route::get('delete/blog/category/{id}', 'DeleteBlogCategory')->name('delete.blog.category');
    });

     Route::controller(BlogController::class)->group(function(){
        Route::get('blog/posts', 'AllBlogPostsView')->name('blog.posts');
        Route::get('add/blog/posts', 'AddBlogPostView')->name('add.blog.posts');
        Route::post('add/new/blog/post', 'AddBlogPost')->name('add.new.blog.post');
        Route::get('edit/blog/post/{id}', 'EditBlogPostView')->name('edit.blog.post');
        Route::post('update/blog/post', 'UpdateBlogPost')->name('update.blog.post');
        Route::get('delete/blog/post/{id}', 'DeleteBlogPost')->name('delete.blog.post');
    });

      Route::controller(ReportController::class)->group(function(){
        Route::get('report/view', 'ReportView')->name('report.view');
        Route::post('search/by/date', 'SearchByDate')->name('search.by.date');
        Route::post('search/by/month', 'SearchByMonth')->name('search.by.month');
        Route::post('search/by/year', 'SearchByYear')->name('search.by.year');
    });

    Route::controller(orderController::class)->group(function(){
        Route::get('pending/order', 'PendingOrdersView')->name('pending.order');
        Route::get('order/details/{id}', 'OrderDetailsView')->name('order.details');
        Route::get('confirm/order/{id}', 'ConfirmOrder')->name('confirm.order');
        Route::get('confirmed/order', 'ConfirmedOrdersView')->name('confirmed.order');
    });

     Route::controller(reviewsController::class)->group(function(){
        Route::get('all/reviews', 'AllAdminReviewsView')->name('all.reviews');
        Route::post('update/reviews/status', 'UpdateReviewStatus')->name('update.reviews.status');
    });

     Route::controller(ActiveUserController::class)->group(function(){
        Route::get('all/students', 'AllStudentsView')->name('all.students');
        Route::get('all/staffs', 'AllStaffsView')->name('all.staffs');
    });

});


//END
Route::get('/admin/login', [AdminController::class, 'AdminLogin'])->name('admin.login')->middleware(RedirectIfAuthenticate::class);
Route::get('/become/staff', [AdminController::class, 'BecomestaffView'])->name('become.staff');
Route::post('/register/staff', [AdminController::class, 'Registerstaff'])->name('register.staff');


//PROTECT staff DASHBOARD
Route::middleware(['auth', 'roles:staff'])->group(function(){
    Route::get('/staff/dashboard', [staffController::class, 'staffDashboard'])->name('staff.dashboard');
    Route::get('/staff/logout', [staffController::class, 'staffLogout'])->name('staff.logout');
    Route::get('staff/profile', [staffController::class, 'staffProfile'])->name('staff.profile');
    Route::post('staff/profile/store', [staffController::class, 'staffProfileStore'])->name('staff.profile.store');
    Route::get('staff/password', [staffController::class, 'staffPassword'])->name('staff.password');
    Route::get('/read/notification/{id}', [staffController::class, 'ReadNotifications']);
    Route::post('staff/change/pass', [staffController::class, 'staffChangePass'])->name('staff.change.pass');


    Route::controller(CourseController::class)->group(function () {
        Route::get('all/courses', 'allCourseView')->name('all.courses');
        Route::get('/add/course', 'addCourseView')->name('add.course');
        Route::get('/subcategory/ajax/{category_id}', 'GetSubCategory');
        Route::post('store/course', 'AddNewCourse')->name('store.course'); 
        Route::get('/edit/course{id}', 'editCourseView')->name('edit.Course'); 
        Route::post('/update/course', 'UpdateCourse')->name('update.course');   
        Route::post('/update/course/image', 'UpdateCourseImage')->name('update.course.image'); 
        Route::post('/update/course/video', 'UpdateCourseVideo')->name('update.course.video'); 
        Route::post('/update/course/goals', 'UpdateCourseGoals')->name('update.course.goals'); 
        Route::get('/delete/course{id}', 'DeleteCourse')->name('delete.Course');
        
        //Course Section
        Route::get('course/lecture{id}', 'CourseLectureView')->name('course.lecture');
        Route::post('add/course/section', 'addCourseSection')->name('add.course.section');
        Route::get('delete/section{id}', 'DeleteSection')->name('delete.section');
        Route::post('/save-lecture', 'SaveLecture')->name('save.lecture');
        Route::get('/edit/lecture{id}', 'EditLecture')->name('edit.lecture');
        Route::post('/update/lecture', 'UpdateLecture')->name('update.lecture');
        Route::get('/delete/lecture{id}', 'DeleteLecture')->name('delete.lecture');
    });

    Route::controller(orderController::class)->group(function(){
    Route::get('all/staff/order', 'staffAllOrderView')->name('all.staff.order');
    Route::get('staff/order/details/{id}', 'staffOrderDetailsView')->name('staff.order.details');
    Route::get('download/order/pdf/{id}', 'staffOrderPDF')->name('download.order.pdf');

    });

    Route::controller(CouponController::class)->group(function(){
        Route::get('staff/all/coupons', 'AllStaffCouponView')->name('staff.all.coupons');
        Route::get('staff/add/coupon', 'AddStaffCouponView')->name('staff.add.coupon');
        Route::post('add/new/staff/Coupon', 'AddNewStaffCoupon')->name('add.New.staff.Coupon');
        Route::get('edit/staff/Coupon{id}', 'EditStaffCoupon')->name('edit.staff.Coupon');
        Route::post('update/staff/Coupon', 'UpdateStaffCoupon')->name('update.staff.Coupon');
        Route::get('delete/staff/Coupon{id}', 'DeleteStaffCoupon')->name('delete.staff.Coupon');
    });

    Route::controller(questionController::class)->group(function(){
     Route::get('all/staff/question/', 'StaffAllquestions')->name('all.staff.question');
     Route::get('staff/question/details/{id}', 'questionDetails')->name('staff.question.details');
     Route::post('staff.reply', 'staffReply')->name('staff.reply');
    });

      Route::controller(reviewsController::class)->group(function(){
        Route::get('all/staff/reviews', 'AllStaffReviewsView')->name('all.staff.reviews');
    });
    
    Route::controller(LiveChatController::class)->group(function(){
    Route::get('/staff/chats', 'StaffLiveChats')->name('staff.chats');
    });

});
    Route::get('/staff/login', [staffController::class, 'staffLogin'])->name('staff.login')->middleware(RedirectIfAuthenticate::class);


//PROTECT STUDENT DASHBOARD
Route::middleware(['auth', 'roles:student'])->group(function(){
    // Route::get('/dashboard', [StudentController::class, 'StudentDashboard'])->name('dashboard');
    Route::get('student/profile', [StudentController::class, 'StudentProfile'])->name('student.profile');
    Route::post('student/profile/store', [StudentController::class, 'StudentProfileStore'])->name('student.profile.store');
    Route::get('/student/logout', [StudentController::class, 'StudentLogout'])->name('student.logout');
    Route::get('student/password', [StudentController::class, 'StudentPassword'])->name('student.password');
    Route::get('student/bookmarks', [StudentController::class, 'StudentWishList'])->name('student.bookmarks');
    Route::post('/remove/bookmark/{id}', [StudentController::class, 'removeBookmark']);
    Route::post('student/change/pass', [StudentController::class, 'StudentChangePass'])->name('student.change.pass');



    Route::controller(orderController::class)->group(function(){
    Route::get('student/courses', 'StudentOrdersView')->name('student.courses');
     Route::get('course/view/{id}', 'CourseView')->name('course.view');
    });
    
    Route::controller(questionController::class)->group(function(){
    Route::post('ask/question/', 'Askquestion')->name('ask.question');
    Route::post('student/reply/', 'studentReply')->name('student.reply');
    });

    Route::controller(LiveChatController::class)->group(function(){
    Route::get('/student/chats', 'StudentLiveChats')->name('student.chats');
    });
});

//END
