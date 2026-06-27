<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }}</title>

        {{-- Favicon IKSPI bila ada --}}
        @php
          $fav = null;
          foreach ([
            'images/logo-IKSPI.png',
            'logo-IKSPI.png',
            'images/logo.png',
            'logo.png',
            'favicon.ico',
          ] as $rel) {
            if (file_exists(public_path($rel))) { $fav = $rel; break; }
          }
        @endphp
        @if($fav)
          <link rel="icon" href="{{ asset($fav) }}">
          <link rel="shortcut icon" href="{{ asset($fav) }}">
          <link rel="apple-touch-icon" href="{{ asset($fav) }}">
        @endif

        <meta name="theme-color" content="#0a1628">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            body {
                background: linear-gradient(135deg, #060d1a 0%, #0a1a30 40%, #081428 70%, #050c18 100%);
                background-color: #060d1a;
            }
        </style>
    </head>
    <body class="min-h-screen overflow-x-hidden text-white font-sans antialiased" style="background: linear-gradient(135deg, #060d1a 0%, #0a1a30 40%, #081428 70%, #050c18 100%);">
        <div class="min-h-screen flex flex-col">
            {{ $slot }}
        </div>
    </body>
</html>
