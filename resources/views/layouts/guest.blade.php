<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        @include('partials.pwa-head')

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center px-4 py-6 bg-emerald-800 bg-gradient-to-br from-emerald-700 via-emerald-800 to-emerald-900" style="position: relative; overflow: hidden; background: linear-gradient(135deg, #047857 0%, #065f46 50%, #064e3b 100%);">
            <div id="particles-js" style="position: fixed; inset: 0; width: 100%; height: 100%; z-index: 0;"></div>

            <div class="w-full sm:max-w-md px-6 py-6 bg-white shadow-xl overflow-hidden sm:rounded-lg" style="position: relative; z-index: 10;">
                {{ $slot }}
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                if (typeof particlesJS === 'function') {
                    particlesJS('particles-js', {
                        particles: {
                            number: {
                                value: 75,
                                density: { enable: true, value_area: 800 }
                            },
                            color: {
                                value: ['#ffffff', '#fde047', '#a7f3d0']
                            },
                            shape: {
                                type: 'circle'
                            },
                            opacity: {
                                value: 0.55,
                                random: true
                            },
                            size: {
                                value: 3.5,
                                random: true
                            },
                            line_linked: {
                                enable: true,
                                distance: 145,
                                color: '#a7f3d0',
                                opacity: 0.35,
                                width: 1
                            },
                            move: {
                                enable: true,
                                speed: 2,
                                direction: 'none',
                                random: false,
                                straight: false,
                                out_mode: 'out',
                                bounce: false
                            }
                        },
                        interactivity: {
                            detect_on: 'window',
                            events: {
                                onhover: { enable: true, mode: 'grab' },
                                onclick: { enable: true, mode: 'push' },
                                resize: true
                            },
                            modes: {
                                grab: {
                                    distance: 150,
                                    line_linked: { opacity: 0.65 }
                                },
                                push: {
                                    particles_nb: 3
                                }
                            }
                        },
                        retina_detect: true
                    });
                }
            });
        </script>
        @include('partials.pwa-scripts')
    </body>
</html>
