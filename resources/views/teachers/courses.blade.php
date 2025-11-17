<x-layouts.app-layout>
    <div class="container py-5">
        <div class="row">
            <!-- صورة الدورة -->


            <!-- تفاصيل الدورة -->
            <div class="col-md-7">
                @foreach($teacher_course as $teacherco)
                <div class="col-12 mb-5"> {{-- صف كامل --}}
                    <h1 class="mb-4">{{ $teacherco->title }}</h1>

                    <div class="row g-4">
                        <div class="col-md-4">
                            <div class="card p-3">
                                <h5>description</h5>
                                <p>{{ $teacherco->description }}</p>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="card p-3">
                                <h5>Price</h5>
                                <p>{{ $teacherco->price }}</p>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="card p-3">
                                <h5>Duration</h5>
                                <p>{{ $teacherco->duration }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach

            </div>
        </div>


    </div>
</x-layouts.app-layout>