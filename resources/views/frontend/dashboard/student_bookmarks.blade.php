@extends('frontend.dashboard.student_dashboard')

@section('student')

<div class="container-fluid">
           
            <div class="dashboard-heading mb-5">
                <h3 class="fs-22 font-weight-semi-bold">My bookmarks</h3>
            </div>
            <div class="row" id="wishlistrow">
            @foreach($wishlists as $wishlist)
    <div class="col-lg-4 responsive-column-half" id="wishlist-card-{{$wishlist['bookmarks']->id}}">
        <div class="card card-item card-preview" data-tooltip-content="#tooltip_content_1{{$wishlist['bookmarks']->id}}">
            <div class="card-image">
                <a href="{{route('course.details', ['id' => $wishlist['bookmarks']->id, 'slug' => $wishlist['bookmarks']->course_name_slug])}}" target="_blank" class="d-block">
                    <img class="card-img-top lazy" src="{{asset($wishlist['bookmarks']->course_image)}}" data-src="images/img8.jpg" alt="Card image cap">
                </a>

                @php
                    $discountperc;
                    if ($wishlist['bookmarks']->discount_price !==Null){
                        $discountperc = round(100- ($wishlist['bookmarks']->discount_price / $wishlist['bookmarks']->selling_price)* 100);
                    }
                @endphp

              
            </div><!-- end card-image -->

            <div class="card-body">
                <h6 class="ribbon ribbon-blue-bg fs-14 mb-3">{{$wishlist['bookmarks']->label}}</h6>
                <h5 class="card-title">
                    <a href="{{route('course.details', ['id' => $wishlist['bookmarks']->id, 'slug' => $wishlist['bookmarks']->course_name_slug])}}">
                        {{$wishlist['bookmarks']->course_title}}
                    </a>
                </h5>
                <a href="{{url('staff/details/'.$wishlist['bookmarks']->staff_id.'/'.$wishlist['bookmarks']->staff->name)}}" class="card-text">{{$wishlist['bookmarks']->staff['name']}}</a>

                @if($wishlist['bookmarks']->discount_price == NULL)
                    <div class="d-flex justify-content-between align-items-center">
                        <p class="card-price text-black font-weight-bold">{{$wishlist['bookmarks']->selling_price}}</p>
                        <div class="icon-element icon-element-sm shadow-sm cursor-pointer" title="Add to Wishlist">
                            <i class="la la-heart-o"></i>
                        </div>
                    </div>
                @elseif($wishlist['bookmarks']->discount_price!==NULL)
                    <div class="d-flex justify-content-between align-items-center">
                        <p class="card-price text-black font-weight-bold">
                            {{$wishlist['bookmarks']->discount_price}}
                            <span class="before-price font-weight-medium"> {{$wishlist['bookmarks']->selling_price}}</span>
                        </p>
                        <div class="icon-element icon-element-sm shadow-sm cursor-pointer" id="{{$wishlist['bookmarks']->id}}" title="Add to Wishlist" onclick="removefromWishlist(this.id)">
                            <i class="la la-heart"></i>
                        </div>
                    </div>
                @endif
            </div><!-- end card-body -->
        </div><!-- end card -->
    </div><!-- end col-lg-4 -->
@endforeach

                
            </div><!-- end row -->
         
        </div><!-- end container-fluid -->

@endsection