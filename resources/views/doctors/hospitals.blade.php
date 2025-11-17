<x-layouts.app-layout title="show all offers that we have">
    <div class="card shadow-sm p-4 rounded-4" id="success_msg" style="max-width: 100000px; margin:auto; display: none;">
        deleted successfully
    </div>

    <div class="card shadow-sm p-4 rounded-4" id="success_msg" style="max-width: 100000px; margin:auto;">
        <h3 class="mb-4 text-center text-primary fw-bold">The Hospitals that's we have</h3>

        <div class="container py-5">


            <table class="table table-dark">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Hospital name</th>
                        <th scope="col">Address</th>
                        <th scope="col">Doctors</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($hospitals as $hospital)

                    <tr>
                        <th scope="row">{{$hospital->id}}</th>
                        <td>{{$hospital->name}}</td>
                        <td>{{$hospital->address}}</td>
                        <td>
                            <a href="{{route('get.doctor',$hospital->id)}}" class="btn btn-success">Show</a>
                            <a href="{{route('delete.hospital',$hospital->id)}}" class="btn btn-danger">Delete</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>


</x-layouts.app-layout>