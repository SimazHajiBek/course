<x-app-layout title="قائمة العروض">
    <html>

    <head>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    </head>

    <body>
        <div class="container py-5">


            @if(Session::has('success'))

            <div class="alert alert-success" role="alert">
                {{Session::get('success')}}
            </div>
            @endif


            <table class="table">
                <thead class="table-dark">
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Offer name</th>
                        <th scope="col">Price</th>
                        <th scope="col">Photo</th>

                        <th scope="col">Operation</th>

                    </tr>
                </thead>
                <tbody>
                    @foreach($offers as $offer)
                    <tr>
                        <th scope="row">{{$offer -> id}}</th>
                        <td>{{$offer -> name}}</td>
                        <td>{{$offer -> price}}</td>
                        <td>
                            <img src="{{ asset('images/offers/' . $offer->photo) }}"
                                alt="{{ $offer->name }}"
                                width="100"
                                class="img-thumbnail">
                        </td>

                        <td><a href="{{ url('offer/edit', $offer->id) }}">{{ __('messages.update') }}</a></td>
                        <td><a href="{{url('offer/delete', $offer->id) }}">{{ __('messages.delete') }}</a></td>

                    </tr>
                    @endforeach

                </tbody>
        </div>
        </table>
        {{ $offers->links() }}
        </div>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    </body>

    </html>
</x-app-layout>s