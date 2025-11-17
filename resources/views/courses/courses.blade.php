<x-layouts.app-layout title="show all offers that we have">
    <br>
    <br>
    <div class="container">
        <div class="row g-4"> {{-- g-4 لإضافة مسافة بين البطاقات --}}
            @foreach($courses as $course)
            <div class="col-md-4">
                <div class="card h-100"> {{-- h-100 يجعل البطاقات بنفس الارتفاع --}}
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{$course->title}}</h5>
                        <p class="card-text">{{$course->description}}</p>
                        <a href="{{ route('course.show', $course->id)}}" class="btn btn-primary mt-auto">Go to course</a> {{-- mt-auto يدفع الزر للأسفل --}}
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        {{ $courses->links() }}
    </div>


</x-layouts.app-layout>