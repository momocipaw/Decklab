<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts: TWKEverett (self-hosted) -->
        <style>
            @@font-face {
                font-family: 'TWKEverett';
                src: url('{{ asset('fonts/TWKEverett-Light.otf') }}') format('opentype');
                font-weight: 300;
                font-style: normal;
                font-display: swap;
            }
            @@font-face {
                font-family: 'TWKEverett';
                src: url('{{ asset('fonts/TWKEverett-Regular.otf') }}') format('opentype');
                font-weight: 400;
                font-style: normal;
                font-display: swap;
            }
            html, body, * {
                font-family: 'TWKEverett', ui-sans-serif, system-ui, sans-serif !important;
            }
        </style>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased" style="font-family: 'TWKEverett', ui-sans-serif, system-ui, sans-serif;">
        <div class="min-h-screen bg-gray-100">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>
        <x-whatsapp-button />
    </body>
</html>
