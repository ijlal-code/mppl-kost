<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'PusatKost') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <link rel="stylesheet" href="{{ asset('build/assets/app-B_P3qgM1.css') }}">
    </head>
    <body class="font-sans text-gray-900 antialiased bg-gray-50">
        {{ $slot }}
<script src="{{ asset('build/assets/app-hXBokQ4a.js') }}"></script>
    </body>
</html>