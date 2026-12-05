<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="description" content="Halaman akun dan autentikasi pengguna MTs Serpong.">
        <meta name="robots" content="noindex,follow">

        <title>{{ config('app.name', 'MTs Serpong') }} | Akun</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
            <style>
                body {
                    background: #f3f4f6;
                    color: #111827;
                    font-family: Arial, sans-serif;
                }

                .guest-container {
                    align-items: center;
                    display: flex;
                    justify-content: center;
                    min-height: 100vh;
                    padding: 1.5rem;
                }

                .guest-card {
                    background: #fff;
                    border-radius: .5rem;
                    box-shadow: 0 10px 24px rgba(0, 0, 0, .1);
                    max-width: 28rem;
                    padding: 1.5rem;
                    width: 100%;
                }

                .guest-card input {
                    border: 1px solid #ced4da;
                    border-radius: .25rem;
                    display: block;
                    padding: .5rem .75rem;
                    width: 100%;
                }

                .guest-card button[type="submit"] {
                    background: #198754;
                    border: 0;
                    border-radius: .25rem;
                    color: #fff;
                    padding: .5rem 1rem;
                }
            </style>
        @endif
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100 guest-container">
            <div class="guest-logo">
                <a href="/">
                    <x-application-logo class="w-20 h-20 fill-current text-gray-500" />
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg guest-card">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
