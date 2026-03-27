<section class="course-area pb-90px">
    <div class="course-wrapper">
        <div class="container">
            <div class="section-heading text-center">
                <h5 class="ribbon ribbon-lg mb-2">Learn on your schedule</h5>
                <h2 class="section__title">Students are viewing</h2>
                <span class="section-divider"></span>
            </div><!-- end section-heading -->
            <div class="course-carousel owl-action-styled owl--action-styled mt-30px">
                @foreach($featuredCourses as $courseItem)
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
                            <div class="course-badge">Featured</div>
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
                @endforeach
            </div><!-- end tab-content -->
        </div><!-- end container -->
    </div><!-- end course-wrapper -->
</section><!-- end courses-area -->