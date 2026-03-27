<!-- template js files -->
<script src="{{asset('frontend/js/jquery-3.4.1.min.js')}}"></script>
<script src="{{asset('frontend/js/bootstrap.bundle.min.js')}}"></script>
<script src="{{asset('frontend/js/bootstrap-select.min.js')}}"></script>
<script src="{{asset('frontend/js/owl.carousel.min.js')}}"></script>
<script src="{{asset('frontend/js/isotope.js')}}"></script>
<script src="{{asset('frontend/js/waypoint.min.js')}}"></script>
<script src="{{asset('frontend/js/jquery.counterup.min.js')}}"></script>
<script src="{{asset('frontend/js/fancybox.js')}}"></script>
<script src="{{asset('frontend/js/plyr.js')}}"></script>
<script src="{{asset('frontend/js/datedropper.min.js')}}"></script>
<script src="{{asset('frontend/js/emojionearea.min.js')}}"></script>
<script src="{{asset('frontend/js/jquery-te-1.4.0.min.js')}}"></script>
<script src="{{asset('frontend/js/jquery.MultiFile.min.js')}}"></script>
<script src="{{asset('frontend/js/main.js')}}"></script>
<script>
    var player = new Plyr('#player');
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // Hide all replies initially
    document.querySelectorAll('.question-answer-wrap').forEach(wrap => {
        wrap.style.display = 'none';
    });

    // Toggle replies on button click
    document.querySelectorAll('.question-replay-btn').forEach(btn => {
        btn.addEventListener('click', function () {

            const currentItem = this.closest('.question-list-item');
            const currentReplies = currentItem.querySelector('.question-answer-wrap');

            // Hide all other replies
            document.querySelectorAll('.question-answer-wrap').forEach(wrap => {
                if (wrap !== currentReplies) {
                    wrap.style.display = 'none';
                }
            });

            // Toggle current replies
            if (currentReplies.style.display === 'none') {
                currentReplies.style.display = 'block';
            } else {
                currentReplies.style.display = 'none';
            }
        });
    });

});
</script>





<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script>
 @if(Session::has('message'))
 var type = "{{ Session::get('alert-type','info') }}"
 switch(type){
    case 'info':
    toastr.info(" {{ Session::get('message') }} ");
    break;

    case 'success':
    toastr.success(" {{ Session::get('message') }} ");
    break;

    case 'warning':
    toastr.warning(" {{ Session::get('message') }} ");
    break;

    case 'error':
    toastr.error(" {{ Session::get('message') }} ");
    break; 
 }
 @endif 
</script>