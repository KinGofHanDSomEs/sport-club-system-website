<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title')</title>
    @vite([
        'resources/css/app.css',
        'resources/js/additions/load-content.js'
    ])

</head>
<body class="relative min-h-dvh scroll-smooth flex flex-col">

@include('layouts.header')

<main id="content-area" data-content-url="@yield('content_api_url')" class="flex-1 bg-[#f4f6f4] wrap-anywhere">
    Загрузка контента...
</main>

@include('layouts.footer')

@yield('script')

@include('layouts.modals')

</body>
</html>
