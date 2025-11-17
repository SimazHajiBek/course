<x-layouts.app-layout title="show all offers that we have">
    <div class="card shadow-sm p-4 rounded-4" id="success_msg" style="max-width: 1000px; margin:auto; display: none;">
        deleted successfully
    </div>

    <div class="card shadow-sm p-4 rounded-4" id="success_msg" style="max-width: 1000px; margin:auto;">
        <h3 class="mb-4 text-center text-primary fw-bold">The services that's doctor have in the hospital</h3>

        <div class="container py-5">


            <table class="table table-dark">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">name</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($services as $service)

                    <tr>
                        <th scope="row">{{$service->id}}</th>
                        <td>{{$service->name}}</td>
                    </tr>
                    @endforeach

                </tbody>
            </table>

            <br>
            <br>
            <form action="{{ route('save.services.to.doctor') }}" method="POST" enctype="multipart/form-data">
                <!-- @csrf مهم جداً للحماية من CSRF -->
                @csrf

                <div class="mb-3">
                    <label for="name_ar" class="form-label">choose a DOCTORS</label>
                    <select class="form-control" name="doctor_id">
                        @foreach($doctors as $doctor)
                        <option value="{{$doctor->id}}">{{$doctor->name}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label for="name_en" class="form-label">choose service or more</label>
                    <select class="form-control" name="service_id[]" multiple>
                        @foreach($allservices as $all)
                        <option value="{{$all->id}}">{{$all->name}}</option>
                        @endforeach
                    </select>
                </div>


                <button type="submit" class="btn btn-primary">Save</button>
            </form>
        </div>


</x-layouts.app-layout>