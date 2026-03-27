@extends('staff.staff_dashboard')

@section('staff')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


<div class="page-content">
    <div class="row">
        <div class="col-12">
            <div class="card radius-10">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <img src="{{ asset($course->course_image) }}" class="rounded-circle p-1 border" width="90" height="90" alt="Course Image">
                        <div class="flex-grow-1 ms-3">
                            <h5 class="mt-0">{{ $course->course_name }}</h5>
                            <p class="mb-0">{{ $course->course_title }}</p>
                        </div>
                        <!-- Button trigger modal -->
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addSectionModal">Add Section</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal for Adding Section -->
    <div class="modal fade" id="addSectionModal" tabindex="-1" aria-labelledby="addSectionLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addSectionLabel">Add Section</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('add.course.section') }}" method="post">
                    @csrf
                    <div class="modal-body">
                        <input type="hidden" name="course_id" value="{{ $course->id }}">
                        <div class="mb-3">
                            <label for="sectionTitle" class="form-label">Section Title</label>
                            <input type="text" class="form-control" name="section_title" id="sectionTitle" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Add</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    
    <div class="container">
    @foreach ($section as $key => $item)
        <div class="main-body">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body p-4 d-flex justify-content-between">
                            <h6>{{$item->section_title}}</h6>

                            <div class="d-flex justify-content-between align-items-center">
                            <a href="{{route('delete.section', $item->id)}}" class="btn btn-danger" title="delete" id="delete">Delete Section</a>
                                &nbsp;
                                <a onclick="addLectureDiv({{$course->id}}, {{$item->id}}, 'lectureContainer{{$key}}')" id="addLectureBtn{{$key}}" class="btn btn-primary">Add Lecture</a>
                            </div>
                        </div>

                        <div class="courseHide" id="lectureContainer{{$key}}">
                            @foreach ($item->lectures as $lecture)
                                <div class="container">
                                    <div class="lectureDiv mb-3 d-flex align-items-center justify-content-between">
                                        <div>
                                            <strong>{{ $loop->iteration }}. {{$lecture->lecture_title}}</strong>
                                        </div>
                                        <div class="btn-group">
                                            <a href="{{route('edit.lecture', $lecture->id)}}" class="btn btn-sm btn-primary">Edit</a>
                                            &nbsp
                                            <a href="{{route('delete.lecture', $lecture->id)}}"class="btn btn-sm btn-danger" id="delete">Delete</a>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>


<script>
let ids = 1; // Declare this outside the function to maintain state

function addLectureDiv(courseId, sectionId, containerId) {
    const lectureContainer = document.getElementById(containerId);
    const id = lectureContainer.getAttribute("id");
    console.log("Lecture container ID:", id);

    const newLecturediv = document.createElement('div');
    newLecturediv.classList.add('lectureDiv', 'mb-3');

    const mainId = 'container' + ids;
    newLecturediv.id = mainId; // Corrected from `idList.add` to proper `id` assignment

    newLecturediv.innerHTML = `
        <div class="container">
            <h6>Lecture Title `+ids+`</h6>
            <input class="form-control" type="text" placeholder="Enter Lecture Title">
            <textarea class="form-control mt-2" placeholder="Enter Lecture Content"></textarea>

            <h6 class="mt-3">Add Video Url</h6>
            <input type="text" name="url" class="form-control mt-2" placeholder="Video URL">

            <button type="submit" class="btn btn-primary mt-3" onclick="saveLecture('${courseId}', '${sectionId}', '${containerId}', '${mainId}')">Save Lecture</button>
            <button class="btn btn-secondary mt-3" onclick="hideLecture('${containerId}', '${mainId}')">Cancel</button>
        </div>
    `;

    console.log(newLecturediv);
    lectureContainer.appendChild(newLecturediv);
    ids++; // Increment to ensure unique IDs
}

function hideLecture(containerId, mainId) {
    const lectureContainer = document.getElementById(containerId);
    const lectureDiv = document.getElementById(mainId);
    if (lectureDiv) {
        lectureDiv.style.display = 'none';
        // Optionally remove the node or refresh if needed
        // lectureDiv.remove();
        location.reload(); // Consider removing this unless absolutely necessary
    }
};


</script>

<script>

    function saveLecture(courseId, sectionId, containerId, mainId){
        const lectureContainer = document.getElementById(containerId);
        const lectureDiv = document.getElementById(mainId);
        const lectureTitle = lectureContainer.querySelector('input[type="text"]').value;
        const lectureContent = lectureContainer.querySelector('textarea').value;
        const lectureVideo = lectureContainer.querySelector('input[name="url"]').value;

        fetch('/save-lecture', {
                method: "POST",
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                },
                body: JSON.stringify({
                    course_id: courseId,
                    section_id: sectionId,
                    lecture_title: lectureTitle,
                    content: lectureContent,
                    url: lectureVideo,
                }),
            })
            .then(response => response.json())
            .then(data => {
                console.log(data);

                lectureDiv.style.display = 'none';
                location.reload();

                  // Start Message 

            const Toast = Swal.mixin({
                  toast: true,
                  position: 'top-end',
                  icon: 'success', 
                  showConfirmButton: false,
                  timer: 6000 
            })
            if ($.isEmptyObject(data.error)) {
                    
                    Toast.fire({
                    type: 'success',
                    title: data.success, 
                    })

            }else{
               
           Toast.fire({
                    type: 'error',
                    title: data.error, 
                    })
                }

              // End Message   


            })
            .catch(error => {
                console.error('Error:', error);
            });

    }
</script>

@endsection