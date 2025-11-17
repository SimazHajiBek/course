<html>

<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Navbar</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">


                    <ul>
                        @foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
                        <li>
                            <a rel="alternate" hreflang="{{ $localeCode }}" href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}">
                                {{ $properties['native'] }}
                            </a>
                        </li>
                        @endforeach
                    </ul>



                </ul>
                <form class="d-flex" role="search">
                    <input class="form-control me-2" type="search" placeholder="{{__('messages.search')}}" aria-label="Search" />
                    <button class="btn btn-outline-success" type="submit">{{__('messages.search')}}</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="card shadow-sm p-4 rounded-4" style="max-width: 500px; margin:auto;">
            <h3 class="mb-4 text-center text-primary fw-bold">{{__('messages.newoffer')}}</h3>


            @if(Session::has('success'))

            <div class="alert alert-success" role="alert">
                {{Session::get('success')}}
            </div>
            @endif
            <br>
            <form action="{{ route('offer.store') }}" method="POST" enctype="multipart/form-data">
                <!-- @csrf مهم جداً للحماية من CSRF -->
                @csrf


                <div class="mb-3">
                    <label for="name_ar" class="form-label">Choose photo</label>
                    <input type="file" name="photo" class="form-control">
                    @error('photo')
                    <small>we will never share your email{{$message}}</small>
                    @enderror
                </div>


                <div class="mb-3">
                    <label for="name_ar" class="form-label">{{__('messages.offername1', [], 'en')}}</label>
                    <input type="text" name="name_ar" class="form-control" id="name_ar" placeholder="اكتب اسم العرض">
                    @error('name_ar')
                    <small>we will never share your email{{$message}}</small>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="name_en" class="form-label">{{__('messages.offername1', [], 'ar')}}</label>
                    <input type="text" name="name_en" class="form-control" id="name_en" placeholder="اكتب اسم العرض">
                    @error('name_en')
                    <small>we will never share your email{{$message}}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="price" class="form-label">السعر</label>
                    <input type="number" name="price" class="form-control" id="price" placeholder="اكتب السعر">
                    <small>we will never share your email</small>

                </div>

                <!-- <div class="mb-3">
        <label for="description" class="form-label">الوصف</label>
        <textarea name="description" class="form-control" id="description" rows="3" placeholder="اكتب وصف العرض"></textarea>
    </div> -->

                <button type="submit" class="btn btn-primary">إضافة العرض</button>
            </form>
        </div>
    </div>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

</body>

</html>