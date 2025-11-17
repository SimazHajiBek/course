<x-layouts.app-layout>

    <div class="container py-5">
        <h1 class="mb-4">Welcome, {{ $student->name }}!</h1>

        <div class="row">
            <div class="col-md-4">
                <div class="card p-3">
                    <h5>Email</h5>
                    <p>{{ $student->email }}</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-3">
                    <h5>Mobile</h5>
                    <p>{{ $student->mobile }}</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-3">
                    <h5>Certificates</h5>
                    <p>{{ $student->certificates }}</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-3">
                    <h5>Courses</h5>
                    <p>{{ $student->courses }}</p>
                </div>
            </div>
        </div>

        <div class="mt-4">
            <form action="{{ route('student.logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-link">Logout</button>
            </form>


        </div>
    </div>

</x-layouts.app-layout>