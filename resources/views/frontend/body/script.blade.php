<script type="text/javascript">

    $.ajaxSetup({
        headers:{
            'X-CSRF-TOKEN':$('meta[name="csrf-token"]').attr('content')
        }
        
    })

    function wishList(course_id){
        $.ajax({
            type: 'POST',
            dataType: 'json',
            url: "/addToWishlist/"+course_id,

            success:function(data){
                        // Start Message 

            const Toast = Swal.mixin({
                  toast: true,
                  position: 'top-end',
                  showConfirmButton: false,
                  timer: 6000 
            })
            // if ($.isEmptyObject(data.error)) {
                    
            //         Toast.fire({
            //         type: 'success',
            //         icon: 'success',
            //         title: data.success, 
            //         })

            // }else{
               
           Toast.fire({
                    // alert-type: 'error',
                    icon: data['alert-type'],
                    title: data.message, 
                    })    
              // End Message 
            },
            
            error: function() {
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'Something went wrong with the request!'
            });
            }

        })
    }

</script>

<script type="text/javascript">
    console.log('active');

    // CSRF Token Setup
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    // Function to remove course from wishlist
    function removefromWishlist(course_id) {
        $.ajax({
            type: "POST",
            dataType: "json",
            url: "/remove/bookmark/" + course_id,  // ✅ fixed: slash added before course_id

            success: function(data) {
                
                // Initialize SweetAlert Toast
                const Toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 6000
                });

                // If "error" exists in the response, show error alert
                if (data.error) {
                    Toast.fire({
                        icon: 'error',
                        title: data.error
                    });
                } else {
                    // Show success alert
                    Toast.fire({
                        icon: 'success',
                        title: data.success
                    });

                    $('#wishQty').text(data.wishlistQty);

                    // Optionally remove item from DOM
                    $('#wishlist-card-' + course_id).fadeOut(300, function () {
                        $(this).remove();
                    });
                }
            },

            error: function(xhr) {
                // AJAX or server error fallback
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Something went wrong: ' + xhr.statusText
                });
            }
        });


        console.log("removefromWishlist() triggered");
    }
</script>

<script type="text/javascript">


    $.ajaxSetup({
    headers:{
        'X-CSRF-TOKEN':$('meta[name="csrf-token"]').attr('content')
    }
    })

    function addToCart(id, staff_name, staff_id, course_name, course_name_slug){
    $.ajax({
        type: 'POST',
        dataType: 'json',
        data: {
            courseName : course_name,
            courseNameSlug : course_name_slug,
            staffId : staff_id,
            staffName : staff_name,
        },
        url: '/addToCart/' +id,

        success: function(data) {
            // Initialize SweetAlert Toast
                const Toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000
                });

                // If "error" exists in the response, show error alert
                if (data.error) {
                    Toast.fire({
                        icon: 'error',
                        title: data.error
                    });
                } else {
                    // Show success alert
                    Toast.fire({
                        icon: 'success',
                        title: data.success
                    });
                }
            },

            error: function(xhr) {
                // AJAX or server error fallback
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Something went wrong: ' + xhr.statusText
                });
            }
    });
    miniCart();
    CouponApplied();
    }

</script>

<script type="text/javascript">
     function buyCourse(id, staff_name, staff_id, course_name, course_name_slug){
    $.ajax({
        type: 'POST',
        dataType: 'json',
        data: {
            _token: '{{ csrf_token() }}',
            courseName : course_name,
            courseNameSlug : course_name_slug,
            staffId : staff_id,
            staffName : staff_name,
        },
        url: '/buyCourse/' +id,

        success: function(data) {
            // Initialize SweetAlert Toast
                const Toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000
                });

                // If "error" exists in the response, show error alert
                if (data.error) {
                    Toast.fire({
                        icon: 'error',
                        title: data.error
                    });
                } else {
                    // Show success alert
                    Toast.fire({
                        icon: 'success',
                        title: data.success
                    });

                    window.location.href = '/checkout'
                }
            },

            error: function(xhr) {
                // AJAX or server error fallback
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Something went wrong: ' + xhr.statusText
                });
            }
    });
    miniCart()
    }

</script>

<script type="text/javascript">

    function miniCart() {
        $.ajax({
            type: 'GET',
            dataType: 'json',
            url: '/miniCart',

            success: function(response) {
                // Update cart count
                const miniCartCount = $('.product-count');
                miniCartCount.text(response.cartCount);

                // Build mini cart HTML
                let miniCart = "";

                $.each(response.cartContent, function(key, value) {
                    miniCart += `
                        <li class="media media-card">
                            <a href="shopping-cart.html" class="media-img">
                                <img src="/${value.options.image}" alt="Cart image">
                            </a>
                            <div class="media-body">
                                <h5><a href="/course/details/${value.id}/${value.options.slug}">${value.name}</a></h5>
                                <span class="d-block lh-18 py-1">${value.options.staffName}</span>
                                <span class="price fs-14">#${value.price}</span>
                                <a type="submit" id="${value.rowId}" onClick= "minicartRemove(this.id)"><i class="la la-times"></i></a>
                            </div>
                        </li>
                    `;
                });

                // Insert into miniCart element
                $('.miniCart').html(miniCart); // <-- use .html(), not .HTML()
                $('.cart-total').html(response.cartTotal);
            
            },
            error: function(xhr, status, error) {
                console.error('Error loading miniCart:', error);
            }
        });
    }

    miniCart();
</script>

<script type="text/javascript">

    function minicartRemove(rowId){
        console.log('here');
        
        $.ajax({
            type: "GET",
            dataType: 'json',
            url: "/cart/remove/"+rowId,

        success:function(data){
            miniCart();
            cartContents();
             CouponApplied();

             // Initialize SweetAlert Toast
             const Toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 2000
                });

                // If "error" exists in the response, show error alert
                if (data.error) {
                    Toast.fire({
                        icon: 'error',
                        title: data.error
                    });
                } else {
                    // Show success alert
                    Toast.fire({
                        icon: 'success',
                        title: data.success
                    });

                    $('#wishQty').text(data.wishlistQty);

                    // Optionally remove item from DOM
                    $('#cartCard' + rowId).fadeOut(300, function () {
                        $(this).remove();
                    });
                    $('.cart-total').html(response.cartTotal);
                }
            },

            error: function(xhr) {
                // AJAX or server error fallback
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Something went wrong: ' + xhr.statusText
                });
            
        }

    })
        
    }
</script>

<script type="text/javascript">
    function cartContents() {
        $.ajax({
            type: "GET",
            dataType: 'json',
            url: '/all/carts/data/',

            success: function(response) {
                let cartContents = '';

                $.each(response.cartContent, function(key, value) {

                    // Handle old price if it exists
                    let priceSection = '';
                    if (value.options.old_price) {
                        priceSection = `
                            <li class="text-black lh-18">#${value.price}</li>
                            <li class="before-price lh-18">#${value.options.old_price}</li>
                        `;
                    } else {
                        priceSection = `
                            <li class="text-black lh-18">#${value.price}</li>
                        `;
                    }

                    // Build each table row
                    cartContents += `
                        <tr id="cartCard${value.rowId}">
                            <th scope="row">
                                <div class="media media-card">
                                    <a href="/course/details/${value.id}/${value.options.slug}" class="media-img mr-0">
                                        <img src="/${value.options.image}" alt="Cart image">
                                    </a>
                                </div>
                            </th>

                            <td>
                                <a href="/course/details/${value.id}/${value.options.slug}" class="text-black font-weight-semi-bold">
                                    ${value.name}
                                </a>
                                <p class="fs-14 text-gray lh-20">
                                    By <a href="/teacher-detail/${value.options.staffId}" class="text-color hover-underline">
                                        ${value.options.staffName}
                                    </a>
                                </p>
                            </td>

                            <td>
                                <ul class="generic-list-item font-weight-semi-bold">
                                    ${priceSection}
                                </ul>
                            </td>


                            <td>
                                <button 
                                    type="button" 
                                    id="${value.rowId}" 
                                    onclick="minicartRemove(this.id)" 
                                    class="icon-element icon-element-xs shadow-sm border-0" 
                                    data-toggle="tooltip" 
                                    data-placement="top" 
                                >
                                    <i class="la la-times"></i>
                                </button>
                            </td>
                        </tr>
                    `;
                });

                // ✅ Now inject the built HTML once
                $('.cart-table-rows').html(cartContents);

                // ✅ Update total
                $('.cart-total').html(response.cartTotal);
            },

            error: function(xhr, status, error) {
                console.error('Error loading cart contents:', error);
            }
        });
    }

    // Call it on page load
    cartContents();
   

    function minus() {
    let currentQty = parseInt($('.qtyInput').val());  // Get current value
    let newQty = currentQty - 1;                      // Decrease by 1

    if (newQty < 1) newQty = 1;                       // Prevent going below 1

    $('.qtyInput').val(newQty);                       // Update input value
    }

    function plus() {
    let currentQty = parseInt($('.qtyInput').val());  // Get current value
    let newQty = currentQty + 1;                      // Decrease by 1

    $('.qtyInput').val(newQty);                       // Update input value
    }

</script>

<script type="text/javascript">
     function ApplyStaffCoupon(courseId){
        console.log('working');
        
        let couponCode = $('#couponCode').val();
   
        $.ajax({
            type: 'Post',
            dataType: 'Json',
            url: 'apply/staff/coupon'+courseId,
            data:{
                coupon_name : couponCode
            },
            success:function(response){
                // Initialize SweetAlert Toast
             const Toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 2000
                });

                // If "error" exists in the response, show error alert
                if (response.error) {
                    Toast.fire({
                        icon: 'error',
                        title: data.error
                    });
                } else {
                    // Show success alert
                    Toast.fire({
                        icon: 'success',
                        title: data.success
                    });
                }
                let newCoursePrice = response.cartTotal
                $('#course_price').text = newCoursePrice;
                console.log('worked');
                CouponApplied();
                
            },

            error: function(xhr) {
                // AJAX or server error fallback
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Something went wrong: ' + xhr.statusText
                });
            
            }

        })
    }
</script>

<script type="text/javascript">

    function CouponApplied(){
        $.ajax({
            type: 'GET',
            dataType : 'JSON',
            url: '/coupon/applied/',

            success:function(response){

                if (response.total) {
                    $('#totalCartid').html(
                        ` <h3 class="fs-18 font-weight-bold pb-3">Cart Totals</h3>
                        <div class="divider"><span></span></div>
                            <ul class="generic-list-item pb-4">
                                <li class="d-flex align-items-center justify-content-between font-weight-semi-bold">
                                    <span class="text-black">Subtotal:</span>
                                    <span class="cart-total" >#${response.total}</span>
                                </li>
                                <li class="d-flex align-items-center justify-content-between font-weight-semi-bold">
                                    <span class="text-black">Total:</span>
                                    <span class="cart-total">#${response.total}</span>
                                </li>
                            </ul>
                            <a href="{{route('checkout')}}" class="btn theme-btn w-100">Checkout <i class="la la-arrow-right icon ml-1"></i></a>
                        `
                    )
                }else{
                        $('#totalCartid').html(
                        ` <h3 class="fs-18 font-weight-bold pb-3">Cart Totals</h3>
                        <div class="divider"><span></span></div>
                            <ul class="generic-list-item pb-4">
                                <li class="d-flex align-items-center justify-content-between font-weight-semi-bold">
                                    <span class="text-black">Subtotal:</span>
                                    <span class="cart-total" >#${response.subTotal}</span>
                                </li>
                                <li class="d-flex align-items-center justify-content-between font-weight-semi-bold">
                                    <span class="text-black">Coupon Name:</span>
                                    <span class="cart-total">${response.name}  <button 
                                    type="button" onclick="removeCoupon()" 
                                    class="icon-element icon-element-xs shadow-sm border-0" 
                                    data-toggle="tooltip" 
                                    data-placement="top" 
                                >
                                    <i class="la la-times"></i>
                                </button></span>
                                </li>
                                <li class="d-flex align-items-center justify-content-between font-weight-semi-bold">
                                    <span class="text-black">Coupon Discount:</span>
                                    <span class="cart-total">#${response.discountAmount}</span>
                                </li>
                                <li class="d-flex align-items-center justify-content-between font-weight-semi-bold">
                                    <span class="text-black">Total:</span>
                                    <span class="cart-total">#${response.total_amount}</span>
                                </li>
                            </ul>
                            <a href="{{route('checkout')}}" class="btn theme-btn w-100">Checkout <i class="la la-arrow-right icon ml-1"></i></a>
                        `
                    )
                    // $('#couponField').css('visibility', 'hidden');
                }
            }
        });
    };
 CouponApplied();
</script>


<script type="text/javascript">

        $.ajaxSetup({
            headers:{
                'X-CSRF-TOKEN':$('meta[name="csrf-token"]').attr('content')
            }
        });

        function ApplyCoupon() {

            console.log('activity');

            let couponCode = $('#couponCode').val();

            $.ajax({
                url: '/coupon/apply',
                type: 'POST',
                dataType: 'json',
                data: {
                    coupon_code: couponCode,
                },

                success: function(response) {

                    const Toast = Swal.mixin({
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 2000
                    });

                    if (response.error) {

                        Toast.fire({
                            icon: 'error',
                            title: response.error
                        });

                    } else {

                        if (response.validity == true) {
                            $('#couponField').css('visibility', 'hidden');
                        }

                        Toast.fire({
                            icon: 'success',
                            title: response.success
                        });

                        // ✅ Update total
                        $('.cart-total').text(response.cartTotal);

                        // ✅ Run AFTER success
                        CouponApplied();
                    }
                },

                error: function(xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: 'Something went wrong: ' + xhr.statusText
                    });
                }
            });
        }
</script>

<script type="text/javascript">
    $.ajaxSetup({
        headers:{
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    function ApplyStaffCoupon(courseId){

        console.log('working');

        let couponCode = $('#couponCode').val();

        $.ajax({
            type: 'POST',
            dataType: 'json',
            url: '/apply/staff/coupon/' + courseId,
            data:{
                coupon_name : couponCode
            },
            success:function(response){

                const Toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 2000
                });

                if (response.error) {
                    Toast.fire({
                        icon: 'error',
                        title: response.error
                    });
                } else {
                    if (response.validity == true) {
                                $('#couponField').css('visibility', 'hidden');
                            }
                    Toast.fire({
                        icon: 'success',
                        title: response.success
                    });
                }

                $('.cart-total').text(response.cartTotal);
                CouponApplied();
                $('#couponFieldr').css('visibility', 'hidden');
            },

            error: function(xhr) {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Something went wrong: ' + xhr.statusText
                });
            }
        });
    }
</script>

<script type="text/javascript">

    function removeCoupon(){
        console.log('working');
        
        $.ajax({
            type : 'GET',
            dataType: 'json',
            url: '/remove/coupon/',

            success:function(response){
                CouponApplied();
                $('#couponField').css('visibility', 'visible');

              const Toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 2000
                });

                if (response.error) {
                    Toast.fire({
                        icon: 'error',
                        title: response.error
                    });
                } else {
                    Toast.fire({
                        icon: 'success',
                        title: response.success
                    });

                    // Update cart total
                    // $('.cart-total').text(response.cartTotal);
                }
            },

            error: function(xhr) {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Something went wrong: ' + xhr.statusText
                });
            }
        });
    }

</script>

<!-- <script type="text/javascript">

    function ReviewAdded(){
    $.ajax({
        type: 'GET',
        url: '/get/reviews',
        dataType: 'json',

        success:function(response){
                 console.log('working');
            let reviewsData = '';
            let reviewsContainer = $('#allreviews');

            $.each(response.reviews, function(key, value){

                let ratings = '';

                if (value.rating === 1) {
                    ratings = `<div class="review-stars">
                                    <span class="la la-star"></span>
                               </div>`;
                } 
                else if(value.rating === 2){
                    ratings = `<div class="review-stars">
                                    <span class="la la-star"></span>
                                    <span class="la la-star"></span>
                               </div>`;
                } 
                else if(value.rating === 3){
                    ratings = `<div class="review-stars">
                                    <span class="la la-star"></span>
                                    <span class="la la-star"></span>
                                    <span class="la la-star"></span>
                               </div>`;
                } 
                else if(value.rating === 4){
                    ratings = `<div class="review-stars">
                                    <span class="la la-star"></span>
                                    <span class="la la-star"></span>
                                    <span class="la la-star"></span>
                                    <span class="la la-star"></span>
                               </div>`;
                } 
                else if(value.rating === 5){
                    ratings = `<div class="review-stars">
                                    <span class="la la-star"></span>
                                    <span class="la la-star"></span>
                                    <span class="la la-star"></span>
                                    <span class="la la-star"></span>
                                    <span class="la la-star"></span>
                               </div>`;
                }

                

                reviewsData += `
                    <div class="media media-card border-bottom border-bottom-gray pb-4 mb-4">
                        <div class="media-img mr-4 rounded-full">
                            <img class="rounded-full lazy" src="" alt="User image">
                        </div>
                        <div class="media-body">
                            <div class="d-flex flex-wrap align-items-center justify-content-between pb-1">
                                <h5>kes</h5>
                                ${ratings}
                            </div>
                            <span class="d-block lh-18 pb-2">${value.created_at ?? ''}</span>
                            <p class="pb-2">${value.comment}</p>
                            <div class="helpful-action">
                                <span class="d-block fs-13">Was this review helpful?</span>
                                <button class="btn">Yes</button>
                                <button class="btn">No</button>
                                <span class="btn-text fs-14 cursor-pointer pl-1" data-toggle="modal" data-target="#reportModal">Report</span>
                            </div>
                        </div>
                    </div>
                `;
            });

            reviewsContainer.html(reviewsData);
        },

        error: function(xhr, status, error) {
            console.error('Error loading reviews:', error);
        }
        
    });
    }

    ReviewAdded();


</script> -->

