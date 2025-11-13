<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Style tambahan untuk animasi fade-in -->
        <style>
            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(-20px); }
                to { opacity: 1; transform: translateY(0); }
            }
            .fade-in {
                animation: fadeIn 0.7s ease-out forwards;
            }
        </style>
    </head>
    <body class="font-sans text-gray-900 antialiased">
        {{-- Latar belakang dengan gradien lembut --}}
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gradient-to-br from-blue-100 via-purple-100 to-pink-100">
            
            {{-- Logo dengan margin bawah lebih besar --}}
            <div class="mb-8">
                <a href="/">
                    {{-- Ganti x-application-logo dengan tag <img> jika Anda punya file logo --}}
                    {{-- <img src="{{ asset('images/logo.svg') }}" alt="Logo" class="w-24 h-24"> --}}
                    <x-application-logo class="w-20 h-20 fill-current text-gray-700" />
                </a>
            </div>

            {{-- Card dengan efek glassmorphism dan animasi --}}
            <div class="w-full sm:max-w-md mt-6 px-8 py-8 bg-white/70 backdrop-blur-lg shadow-xl overflow-hidden rounded-2xl border border-gray-200 fade-in">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
