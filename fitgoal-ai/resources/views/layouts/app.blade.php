<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Favicon -->
        <link rel="icon" type="image/x-icon" href="{{ asset('fit-goal.ico') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Lexend:ital,wght@0,600;0,700;0,800;1,800&display=swap" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>

        <!-- Flatpickr for improved Date picking -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
        <link rel="stylesheet" type="text/css" href="https://npmcdn.com/flatpickr/dist/themes/dark.css">
        <style>
            /* Customizing Flatpickr dark theme slightly to match fitgoal dashboard colors */
            .flatpickr-calendar.dark {
                background: #1E1E1E;
                border: 1px solid #333333;
                box-shadow: 0 0 15px rgba(216,27,96,0.1);
            }
            .flatpickr-calendar.dark .flatpickr-day.selected {
                background: #D81B60;
                border-color: #D81B60;
            }
            .flatpickr-calendar.dark .flatpickr-day:hover {
                background: #423033;
            }
            /* Make the year input more prominent for easier selection */
            .flatpickr-current-month .numInputWrapper {
                width: 7ch;
            }
        </style>
        <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    </head>
    <script>
        // Apply persisted theme before paint to avoid flash
        (function () {
            const saved = localStorage.getItem('theme');
            const wantsLight = saved === 'light';
            document.documentElement.classList.toggle('dark', !wantsLight);
            document.documentElement.classList.toggle('light', wantsLight);
        })();
    </script>
    <body class="font-sans antialiased pb-[80px] md:pb-0 pt-[80px] md:pt-[80px] bg-gray-50 dark:bg-background">
        <div class="min-h-screen bg-gray-50 dark:bg-background text-gray-900 dark:text-on-background selection:bg-primary-container selection:text-white">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                @if(trim($header) !== '')
                <header class="bg-surface border-b border-outline-variant">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
                @endif
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>

        <script>
            // Theme toggle wiring
            document.addEventListener('DOMContentLoaded', function () {
                const btn = document.getElementById('theme-toggle');
                const icon = document.getElementById('theme-toggle-icon');
                const sync = () => {
                    if (!icon) return;
                    icon.textContent = document.documentElement.classList.contains('dark') ? 'light_mode' : 'dark_mode';
                };
                sync();
                if (btn) {
                    btn.addEventListener('click', () => {
                        const dark = document.documentElement.classList.toggle('dark');
                        document.documentElement.classList.toggle('light', !dark);
                        localStorage.setItem('theme', dark ? 'dark' : 'light');
                        sync();
                    });
                }
            });
        </script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Initialize Flatpickr on all date inputs to give a dark-mode compatible 
                // and easily typable/scrollable year selection instead of the clunky native picker
                flatpickr("input[type='date']", {
                    theme: "dark",
                    dateFormat: "Y-m-d",
                    disableMobile: true, // Force custom dark picker everywhere
                    onChange: function(selectedDates, dateStr, instance) {
                        class EventPolyfill { constructor(e){ return new window.Event(e); } }
                        instance.element.dispatchEvent(new window.Event('change'));
                    }
                });
            });
        </script>
    </body>
</html>
