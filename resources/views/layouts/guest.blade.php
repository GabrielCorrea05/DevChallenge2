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
        @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/firebase-auth.js'])

        {{-- Configuración pública de Firebase para el SDK del navegador --}}
        @php
            $firebaseConfig = [
                'apiKey' => config('firebase.api_key'),
                'authDomain' => config('firebase.auth_domain'),
                'projectId' => config('firebase.project_id'),
                'appId' => config('firebase.app_id'),
                'messagingSenderId' => config('firebase.messaging_sender_id'),
                'storageBucket' => config('firebase.storage_bucket'),
            ];
        @endphp
        <script>
            window.__firebaseConfig = @json($firebaseConfig);
        </script>
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col items-center justify-center bg-stone-50 px-4 py-10">
            <a href="/" class="mb-6 flex items-center gap-2">
                <svg class="h-[18px] w-[18px] text-stone-900" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h10" />
                </svg>
                <span class="text-[15px] font-semibold tracking-tight text-stone-900">Llista</span>
            </a>

            <div class="w-full border border-stone-200 bg-white px-6 py-7 sm:max-w-sm rounded-xl">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
