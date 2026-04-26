<!DOCTYPE html>
<html class="dark scroll-smooth" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="icon" type="image/x-icon" href="{{ asset('fit-goal.ico') }}">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Lexend:ital,wght@0,600;0,700;0,800;1,800&display=swap" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <script>
            (function () {
                const saved = localStorage.getItem('theme');
                const wantsLight = saved === 'light';
                document.documentElement.classList.toggle('dark', !wantsLight);
                document.documentElement.classList.toggle('light', wantsLight);
            })();
        </script>

        <style>
            .auth-bg {
                background:
                    radial-gradient(circle at 20% 20%, rgba(216, 27, 96, 0.18) 0%, transparent 45%),
                    radial-gradient(circle at 80% 80%, rgba(216, 27, 96, 0.12) 0%, transparent 50%),
                    #0A0A0A;
            }
        </style>
    </head>
    <body class="font-sans antialiased text-on-background">
        <div class="min-h-screen auth-bg flex flex-col items-center justify-center px-6 py-10">
            <a href="/" class="mb-8 inline-flex items-center gap-2">
                <span class="text-3xl font-black italic text-[#D81B60] tracking-tighter">FIT GOAL</span>
            </a>

            <div class="w-full max-w-md bg-[#1E1E1E] border border-[#333333] shadow-[0_0_30px_rgba(216,27,96,0.15)] rounded-xl overflow-hidden">
                <div class="h-1 bg-gradient-to-r from-transparent via-[#D81B60] to-transparent opacity-75"></div>
                <div class="p-8">
                    {{ $slot }}
                </div>
            </div>

            <p class="mt-6 text-[10px] uppercase tracking-[0.4em] text-gray-600 font-bold">
                Engineered For Excellence
            </p>
        </div>
    </body>
</html>
