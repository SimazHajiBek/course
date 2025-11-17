<x-layouts.app-layout :title="$course->title">
    <div class="container py-5">
        @if(session('msg'))
        <div class="alert alert-success">
            {{ session('msg') }}
        </div>
        @endif

        <div class="row">
            <!-- صورة الدورة -->


            <!-- تفاصيل الدورة -->
            <div class="col-md-7">
                <h1 class="mb-3">{{ $course->title }}</h1>
                <p class="text-muted">Instructor: <strong>{{ $course->teacher }}</strong></p>
                <p class="text-muted">Duration: <strong>{{ $course->duration }} hours</strong></p>
                <p class="text-muted">Price: <strong>${{ $course->price }}</strong></p>

                <p class="mt-4">{{ $course->description }}</p>

                <div class="mt-4">
                    <form action="{{ route('student.courses.enroll', $course->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-success btn-lg me-2">Enroll Now</button>
                    </form>
                    <a href="{{ route('courses') }}" class="btn btn-outline-secondary">Back to Courses</a>
                </div>
            </div>
        </div>


    </div>
</x-layouts.app-layout>