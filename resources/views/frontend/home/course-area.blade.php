@php
use App\Models\Category;
use Illuminate\Support\Str;
    $category = Category::latest()->get();
    $Allcourses = App\Models\Course::where('status', 1)->orderBy('id', 'ASC')->limit(6)->get();
    
@endphp


<section class="course-area pb-120px">
    <div class="container">
        <div class="section-heading text-center">
            <h5 class="ribbon ribbon-lg mb-2">Choose your desired courses</h5>
            <h2 class="section__title">The world's largest selection of courses</h2>
            <span class="section-divider"></span>
        </div><!-- end section-heading -->
        <ul class="nav nav-tabs generic-tab justify-content-center pb-4" id="myTab" role="tablist">
        <li class="nav-item">
                <a class="nav-link active" id="all" data-toggle="tab" href="#alltabs" role="tab" aria-controls="all" aria-selected="true">All</a>
            </li>
        @foreach ($category as $index => $item)
            <li class="nav-item">
                <a class="nav-link " id="category" data-toggle="tab" href="#category{{$item->id}}" role="tab" aria-controls="category" aria-selected="false">{{$item->name}}</a>
            </li>
            @endforeach 
        </ul>
    </div><!-- end container -->
    <div class="card-content-wrapper bg-gray pt-50px pb-120px">
        <div class="container">
            <div class="tab-content" id="myTabContent">
                 
                <div class="tab-pane fade show active" id="alltabs" role="tabpanel" aria-labelledby="all-tab">
                    <div class="row">
                        @foreach($Allcourses as $courseItem)
                       
                        <div class="col-lg-4 responsive-column-half">
                            <div class="card card-item card-preview" data-tooltip-content="#tooltip_content_1{{$courseItem->id}}">
                                <div class="card-image">

                                    <a href="{{route('course.details', ['id' => $courseItem->id, 'slug' => $courseItem->course_name_slug])}}" class="d-block">
                                        <img class="card-img-top lazy" src="{{$courseItem->course_image}}" data-src="images/img8.jpg" alt="Card image cap">
                                    </a>

                                   
                                    @php

                                    $discountperc;

                                   if ($courseItem->discount_price !==Null){
                                    $discountperc = round(100- ($courseItem->discount_price / $courseItem->selling_price)* 100);
                                   }

                                   $review =App\Models\Reviews::where('course_id', $courseItem->id)->where('status', 1)->get();

                                   $reviewAverage = $review->avg('rating');

                                  
                                   
                                
                                    @endphp
                                    <div class="course-badge-labels">
                                        @if($courseItem->bestseller == 1)
                                        <div class="course-badge">Best seller</div>
                                        @elseif($courseItem->featured == 1)
                                        <div class="course-badge">Featured</div>
                                        @elseif($courseItem->highestrated == 1)
                                        <div class="course-badge">Highest Rated</div>
                                        @endif
                                        @if($courseItem->discount_price !==Null)
                                        <div class="course-badge blue">-{{$discountperc}}%</div>
                                        @else
                                        <div class="course-badge blue">New</div>
                                        @endif
                                    </div>
                                </div><!-- end card-image -->
                                <div class="card-body">
                                    <h6 class="ribbon ribbon-blue-bg fs-14 mb-3">{{$courseItem->label}}</h6>
                                    <h5 class="card-title"><a href="{{route('course.details', ['id' => $courseItem->id, 'slug' => $courseItem->course_name_slug])}}">{{$courseItem->course_title}}</a></h5>
                                    <a href="{{url('staff/details/'.$courseItem->staff_id.'/'.$courseItem->staff->name)}}" class="card-text">{{$courseItem->staff['name']}}</a>
                                    
                                    <div class="rating-wrap d-flex align-items-center py-2">
                                        <div class="review-stars">
                                             @if($reviewAverage == 0)
                                            <span class="rating-number">{{$reviewAverage}}</span>
                                            <span class="la la-star-o"></span>
                                            <span class="la la-star-o"></span>
                                            <span class="la la-star-o"></span>
                                            <span class="la la-star-o"></span>
                                            <span class="la la-star-o"></span>
                                            @elseif($reviewAverage == 1 || $reviewAverage < 2)
                                            <span class="rating-number">{{$reviewAverage}}</span>
                                            <span class="la la-star"></span>
                                            <span class="la la-star-o"></span>
                                            <span class="la la-star-o"></span>
                                            <span class="la la-star-o"></span>
                                            <span class="la la-star-o"></span>
                                            @elseif($reviewAverage == 2 || $reviewAverage < 3)
                                            <span class="rating-number">{{$reviewAverage}}</span>
                                            <span class="la la-star"></span>
                                            <span class="la la-star"></span>
                                            <span class="la la-star-o"></span>
                                            <span class="la la-star-o"></span>
                                            <span class="la la-star-o"></span>
                                             @elseif($reviewAverage == 3 || $reviewAverage < 4)
                                            <span class="rating-number">{{$reviewAverage}}</span>
                                            <span class="la la-star"></span>
                                            <span class="la la-star"></span>
                                            <span class="la la-star"></span>
                                            <span class="la la-star-o"></span>
                                            <span class="la la-star-o"></span>
                                             @elseif($reviewAverage == 4 || $reviewAverage < 5)
                                            <span class="rating-number">{{$reviewAverage}}</span>
                                            <span class="la la-star"></span>
                                            <span class="la la-star"></span>
                                            <span class="la la-star"></span>
                                            <span class="la la-star"></span>
                                            <span class="la la-star-o"></span>
                                             @elseif($reviewAverage == 5)
                                            <span class="rating-number">{{$reviewAverage}}</span>
                                            <span class="la la-star"></span>
                                            <span class="la la-star"></span>
                                            <span class="la la-star"></span>
                                            <span class="la la-star"></span>
                                            <span class="la la-star"></span>
                                            @endif
                                        </div>
                                        <span class="rating-total pl-1">({{number_format(count($review))}})</span>
                                    </div><!-- end rating-wrap -->

                                    @if($courseItem->discount_price == NULL)
                                    <div class="d-flex justify-content-between align-items-center">
                                        <p class="card-price text-black font-weight-bold">{{$courseItem->selling_price}}
                                        </p>
                                        <div class="icon-element icon-element-sm shadow-sm cursor-pointer" title="Add to Wishlist"><i class="la la-heart-o"></i></div>
                                    </div>

                                    @elseif($courseItem->discount_price!==NULL)
                                    <div class="d-flex justify-content-between align-items-center">                              <p class="card-price text-black        font-weight-bold">{{$courseItem->discount_price}}
                                            <span class="before-price font-weight-medium"> {{$courseItem->selling_price}}</span></p>
                                          
                                        <div class="icon-element icon-element-sm shadow-sm cursor-pointer" id="{{$courseItem->id}}" title="Add to Wishlist" onclick="wishList(this.id)"><i class="la la-heart-o"></i></div>
                                    </div>
                                    @endif
                                </div><!-- end card-body -->
                            </div><!-- end card -->
                        </div><!-- end col-lg-4 -->
                        @endforeach
                    </div><!-- end row -->
                </div><!-- end tab-pane -->
                
                @foreach ($category as $index => $item)
                @php
                            $courses = App\Models\Course::where('category_id', $item->id)->where('status', 1)->latest()->limit(6)->get();
                        @endphp
                <div class="tab-pane fade" id="category{{$item->id}}" role="tabpanel" aria-labelledby="category-tab">
                    <div class="row">
                        
                        @forelse($courses as $courseItem)
                                                         
                        <div class="col-lg-4 responsive-column-half">
                            <div class="card card-item card-preview" data-tooltip-content="#tooltip_content_1{{$courseItem->id}}">
                                <div class="card-image">
                                    <a href="{{route('course.details', ['id' => $courseItem->id, 'slug' => $courseItem->course_name_slug])}}" class="d-block">
                                        <img class="card-img-top lazy" src="{{$courseItem->course_image}}" data-src="images/img8.jpg" alt="Card image cap">
                                    </a>

                                    @php

                                    $discountperc;

                                   if ($courseItem->discount_price !==Null){
                                    $discountperc = round(100- ($courseItem->discount_price / $courseItem->selling_price)* 100);
                                   }
                                
                                    @endphp
                                    <div class="course-badge-labels">
                                        @if($courseItem->bestseller == 1)
                                        <div class="course-badge">Best seller</div>
                                        @elseif($courseItem->featured == 1)
                                        <div class="course-badge">Featured</div>
                                        @elseif($courseItem->highestrated == 1)
                                        <div class="course-badge">Highest Rated</div>
                                        @endif
                                        @if($courseItem->discount_price !==Null)
                                        <div class="course-badge blue">-{{$discountperc}}%</div>
                                        @else
                                        <div class="course-badge blue">New</div>
                                        @endif
                                    </div>
                                </div><!-- end card-image -->
                                <div class="card-body">
                                    <h6 class="ribbon ribbon-blue-bg fs-14 mb-3">{{$courseItem->label}}</h6>
                                    <h5 class="card-title"><a href="{{route('course.details', ['id' => $courseItem->id, 'slug' => $courseItem->course_name_slug])}}">{{$courseItem->course_title}}</a></h5>
                                    <p class="card-text"><a href="teacher-detail.html">{{$courseItem->staff['name']}}</a></p>
                                    <div class="rating-wrap d-flex align-items-center py-2">
                                        <div class="review-stars">
                                            <span class="rating-number">4.4</span>
                                            <span class="la la-star"></span>
                                            <span class="la la-star"></span>
                                            <span class="la la-star"></span>
                                            <span class="la la-star"></span>
                                            <span class="la la-star-o"></span>
                                        </div>
                                        <span class="rating-total pl-1">(20,230)</span>
                                    </div><!-- end rating-wrap -->
                                  
                                    @if($courseItem->discount_price == NULL)
                                    <div class="d-flex justify-content-between align-items-center">
                                        <p class="card-price text-black font-weight-bold">{{$courseItem->selling_price}}
                                        </p>
                                        <div class="icon-element icon-element-sm shadow-sm cursor-pointer" title="Add to Wishlist" onclick="wishList(this.id)"><i class="la la-heart-o"></i></div>
                                    </div>

                                    @elseif($courseItem->discount_price!==NULL)
                                    <div class="d-flex justify-content-between align-items-center">                              <p class="card-price text-black        font-weight-bold">{{$courseItem->discount_price}}
                                            <span class="before-price font-weight-medium"> {{$courseItem->selling_price}}</span></p>
                                           
                                        <div class="icon-element icon-element-sm shadow-sm cursor-pointer" title="Add to Wishlist"><i class="la la-heart-o"></i></div>
                                    </div>
                                    @endif
                                </div><!-- end card-body -->
                            </div><!-- end card -->
                        </div><!-- end col-lg-4 -->
                        @empty
                        <h4 class="text-danger text-center"> No Courses Here</h4>
                        @endforelse
                    </div><!-- end row -->
                </div><!-- end tab-pane -->
                @endforeach
          
            </div><!-- end tab-content -->
            <div class="more-btn-box mt-4 text-center">
                <a href="course-grid.html" class="btn theme-btn">Browse all Courses <i class="la la-arrow-right icon ml-1"></i></a>
            </div><!-- end more-btn-box -->
        </div><!-- end container -->
    </div><!-- end card-content-wrapper -->
</section><!-- end courses-area -->


@php 
$courses = \App\Models\Course::get(); 
@endphp

@foreach ($courses as $course)

@php 

$Course_goals = App\Models\Course_goal::where( 'course_id', $course->id)->orderBy('id', 'DESC')->get();
$update;
if( $course->updated_at !== null){
$update = $course->updated_at->format('d F Y');

}else{
 $update = $course->created_at->format('d F Y');
}
@endphp

<div class="tooltip_templates">
    <div id="tooltip_content_1{{$course->id}}">
        <div class="card card-item">
            <div class="card-body">
                <p class="card-text pb-2">By <a href="teacher-detail.html">{{$course->staff['name']}}</a></p>
                <h5 class="card-title pb-1"><a href="course-details.html">{{$course->course_title}}</a></h5>
                <div class="d-flex align-items-center pb-1">
                    <h6 class="ribbon fs-14 mr-2">{{$course->label}}</h6>
                    <p class="text-success fs-14 font-weight-medium">Updated<span class="font-weight-bold pl-1">{{$update}}</span></p>
                </div>
                <ul class="generic-list-item generic-list-item-bullet generic-list-item--bullet d-flex align-items-center fs-14">
                    <li>{{$course->duration}}</li>
                    <li>{{$course->label}}</li>
                </ul>
                <p class="card-text pt-1 fs-14 lh-22">{{$course->prerequisites}}</p>
                <ul class="generic-list-item fs-14 py-3">
                    @forelse ($Course_goals as $goals)
                    <li><i class="la la-check mr-1 text-black"></i>{{$goals->goal_name}}</li>
                    @empty
                        <h4 class="text-danger text-center"> </h4>
                    @endforelse
                </ul>
                <div class="d-flex justify-content-between align-items-center">
                    <button type="submit" onclick="addToCart({{$course->id}}, '{{$course->staff->name}}', '{{$course->staff_id}}', '{{$course->course_name}}', '{{$course->course_name_slug}}')" class="btn theme-btn flex-grow-1 mr-3"><i class="la la-shopping-cart mr-1 fs-18"></i> Add to Cart</button>
                    <div class="icon-element icon-element-sm shadow-sm cursor-pointer" title="Add to Wishlist" onclick="wishList(this.id)"><i class="la la-heart-o"></i></div>
                </div>
            </div>
        </div><!-- end card -->
    </div>
</div><!-- end tooltip_templates -->
@endforeach
