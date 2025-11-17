<x-layouts.app-layout>

    <div class="container py-5">
        <h1 class="mb-4">Welcome, {{ $teacher->name }}!</h1>

        <div class="row">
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
                    <h5>Created Courses</h5>
                    <p>{{ $teacher->created_courses ?? 0 }}</p>
                </div>
            </div>
        </div>

        <div class="mt-4">


            <form action="{{ route('teacher.logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-link">Logout</button>
            </form>
        </div>
    </div>

</x-layouts.app-layout>