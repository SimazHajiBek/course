<x-layouts.app-layout>
    <div class="container py-5">
        <div class="row">
            <!-- صورة الدورة -->


            <!-- تفاصيل الدورة -->
            <div class="col-md-7">
                <h1 class="mb-3">{{ $teacher->name }}</h1>
                <p class="text-muted">Mobile: <strong>{{ $teacher->mobile }}</strong></p>
                <p class="text-muted">Bio: <strong>{{ $teacher->bio }} hours</strong></p>
                <p class="text-muted">Created courses: <strong>${{ $teacher->created_courses }}</strong></p>


                <div class="mt-4">
                    <a href="#" class="btn btn-success btn-lg me-2">Enroll Now</a>
                    <a href="{{ route('teachers') }}" class="btn btn-outline-secondary">Back to Courses</a>
                </div>
            </div>
        </div>


    </div>
</x-layouts.app-layout>