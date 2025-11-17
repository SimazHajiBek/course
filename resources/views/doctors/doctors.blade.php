<x-layouts.app-layout title="show all offers that we have">
    <div class="card shadow-sm p-4 rounded-4" id="success_msg" style="max-width: 1000px; margin:auto; display: none;">
        deleted successfully
    </div>

    <div class="card shadow-sm p-4 rounded-4" id="success_msg" style="max-width: 1000px; margin:auto;">
        <h3 class="mb-4 text-center text-primary fw-bold">The doctors that's we have in the hospital</h3>

        <div class="container py-5">


            <table class="table table-dark">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">name</th>
                        <th scope="col">title</th>
                        <th scope="col">Services</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($doctors as $doctor)

                    <tr>
                        <th scope="row">{{$doctor->id}}</th>
                        <td>{{$doctor->name}}</td>
                        <td>{{$doctor->title}}</td>
                        <td> <a href="{{route('services',$doctor->id)}}" class="btn btn-success">Show the services</a></td>
                    </tr>
                    @endforeach

                </tbody>
            </table>
        </div>


</x-layouts.app-layout>