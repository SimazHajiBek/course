<x-layouts.app-layout title="show all offers that we have">
    <br>
    <br>
    <div class="container">
        <div class="row g-4"> {{-- g-4 لإضافة مسافة بين البطاقات --}}
            @foreach($teachers as $teacher)
            <div class="col-12 mb-5"> {{-- صف كامل --}}
                <h1 class="mb-4">{{ $teacher->name }}</h1>

                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="card p-3">
                            <h5>Email</h5>
                            <p>{{ $teacher->email }}</p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card p-3">
                            <h5>Mobile</h5>
                            <p>{{ $teacher->mobile }}</p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card p-3">
                            <h5>BIO</h5>
                            <p>{{ $teacher->bio }}</p>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach

        </div>
        {{ $teachers->links() }}
    </div>


</x-layouts.app-layout>