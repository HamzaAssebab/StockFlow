<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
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
        <header>
            <strong>StockFlow</strong>
        </header>

        <div class="d-flex">
            @include('partials.sidebar')

            <main class="flex-grow-1 p-4">
                @yield('content')
            </main>
        </div>
    </body>
</html>