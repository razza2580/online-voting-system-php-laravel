<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="light">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title>{{ $title ?? config('app.name') }}</title>

    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">

    <link
        href="https://fonts.googleapis.com/css2?family=Josefin+Sans:wght@400;600&family=Lora:wght@400;700&display=swap"
        rel="stylesheet">

    <script src="https://kit.fontawesome.com/24f74c1771.js" crossorigin="anonymous"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

</head>

<body
    class="min-h-screen border-b-[.5px] border-stone-100 bg-gradient-to-b from-stone-100 via-white to-gray-100 text-stone-800 antialiased max-w-[100vw] w-full overflow-x-hidden">
    <div class="fixed top-0 w-full max-w-screen z-99 bg-blue-500">
        <x-app-header />
    </div>

    <main>
        {{ $slot }}
    </main>
    @livewire('show-alerts')
    @livewireScripts
</body>

</html>
