<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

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

<body class="min-h-screen bg-neutral-100 antialiased">
    <div class="bg-muted flex min-h-svh flex-col items-center justify-center gap-6 p-6 md:p-10">
        <div class="flex w-full max-w-md flex-col gap-6">
            <a href="{{ route('home') }}" class="flex flex-col items-center gap-2 font-medium">
                <span class="flex items-center justify-center">
                    <div
                        class="px-4 py-2 flex items-center justify-center rounded-md bg-gradient-to-r from-blue-400 to-blue-500 text-white">
                        <span class="text-xl font-black">VOTE</span>
                    </div>

                </span>

                <span class="sr-only">{{ config('app.name', 'Laravel') }}</span>
            </a>

            <div class="flex flex-col gap-6">
                <div class="rounded-xl border border-neutral-200 bg-white shadow-xs">
                    <div class="px-10 py-8">{{ $slot }}</div>
                </div>
            </div>
        </div>
    </div>
    @livewire('show-alerts')
    @livewireScripts
</body>

</html>
