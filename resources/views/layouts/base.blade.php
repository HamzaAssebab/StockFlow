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
        @include("partials.navbar")
        <div class="d-flex">
            @include('partials.sidebar')
            <main class="flex-grow-1 p-4 min-w-0">
                <button
                    class="btn btn-dark d-lg-none mb-3"
                    type="button"
                    data-bs-toggle="offcanvas"
                    data-bs-target="#sidebarMenu"
                    aria-controls="sidebarMenu"
                >
                    <x-icons.bars />
                    Menu
                </button>
                @yield('content')
            </main>
        </div>
    </body>
</html>