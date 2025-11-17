<nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">LEARN WITH US💻</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
            aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">

            {{-- تحديد اللغة الحالية --}}
            @php
            $currentLocale = LaravelLocalization::getCurrentLocale();
            @endphp

            <div class="d-flex ms-3">

                {{-- زر العربية --}}
                <a href="{{ LaravelLocalization::getLocalizedURL('ar') }}"
                    class="btn btn-outline-secondary me-2 {{ $currentLocale == 'ar' ? 'active' : '' }}">
                    العربية
                </a>

                {{-- زر الإنجليزية --}}
                <a href="{{ LaravelLocalization::getLocalizedURL('en') }}"
                    class="btn btn-outline-secondary {{ $currentLocale == 'en' ? 'active' : '' }}">
                    English
                </a>

            </div>


            <form class="d-flex ms-auto">
                <a href="{{ route('courses') }}" class="btn btn-outline-primary me-2">Courses</a>
                <a href="{{ route('teachers') }}" class="btn btn-outline-success">Teachers</a>
            </form>

            {{-- زر تبديل اللغة --}}
            @php
            $current = LaravelLocalization::getCurrentLocale();
            $switchTo = $current === 'ar' ? 'en' : 'ar';
            @endphp



        </div>
    </div>
</nav>