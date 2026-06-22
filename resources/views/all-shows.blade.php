<!DOCTYPE html>
<html lang="ar">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>كل البرامج | نايتوسفير</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#38424a]">
    <div class="">
        {{-- @include('layouts.partials.header') --}}
        <main>
            <section>
                <div>
                    {{-- <x-show-grid :shows="$shows"/> --}}
                </div>
            </section>
        </main>
        @include('layouts.partials.footer')
        <x-back-to-top/>
    </div>
</body>

</html>