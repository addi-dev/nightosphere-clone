<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title> {{ $show->title_dubbed }} | نايتوسفير</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div>
        {{-- @include('layouts.partials.header') --}}
        <main>
            <x-show-info-tab :show="$show"/>
            {{-- <x-episode-tab :show="$show"/> --}}
        </main>
    </div>
    {{-- @include('layouts.partials.footer') --}}
    <x-back-to-top/>
</body>
</html>