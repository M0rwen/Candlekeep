<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Candlekeep') }}</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased">
        <div class="lb-page-shell flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
            <div>
                <a href="/">
                    <div class="flex items-center gap-3">
                        <x-application-logo class="w-14 h-14 fill-current text-[#fdf4ea]" />
                        <span class="site-logo-text text-2xl tracking-wide text-[#fdf4ea] drop-shadow-sm">
                            {{ config('app.name') }}
                        </span>
                    </div>
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-6 px-6 py-6 bg-white/95 border border-[#e6d7cc] shadow-lg sm:rounded-2xl">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
