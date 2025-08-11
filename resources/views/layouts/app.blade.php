<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="theme-color" content="#021048" />
    <title>@yield('title', config('app.name'))</title>

    <!-- Favicon -->
    <link rel="icon"
          type="image/png"
          href="assets/img/hallonet icon.png"
          sizes="32x32" />

    <!-- Global CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/hallonet.css') }}">
    @stack('styles')
</head>
<body>
    @include('partials.header')

    <main>
        @yield('content')
    </main>

    @include('partials.footer')

    <!-- Global JS -->
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>
