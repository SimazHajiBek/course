<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? config('app.name') }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- هنا يمكن وضع سكربتات إضافية من الصفحات --}}
    {{ $head ?? '' }}
</head>

<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ url('/') }}">
                {{ config('app.name') }}
            </a>
        </div>
    </nav>

    <main class="container my-5">
        {{-- هذا هو المكان الذي سيُعرض فيه محتوى الصفحة --}}
        {{ $slot }}
    </main>

    <footer class="text-center py-3 text-muted border-top">
        &copy; {{ date('Y') }} {{ config('app.name') }}
    </footer>

</body>

</html>