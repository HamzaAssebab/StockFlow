<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ env('APP_NAME', 'StockFlow') }}</title>
        @vite([
            'resources/css/app.css',
            'resources/js/app.js'
        ])
    </head>
    <body>
        <nav class="navbar bg-body-tertiary border-bottom px-3">
            <span class="navbar-brand fw-bold mb-0">StockFlow</span>
        </nav>

        <div class="row g-0">
            @include('partials.sidebar')

            <main class="col-md-9 col-lg-10 p-4">
                @yield('content')
            </main>
        </div>
    </body>
</html>