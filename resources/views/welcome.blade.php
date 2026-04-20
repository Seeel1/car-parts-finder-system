<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Car Parts Finder System</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-[#111111] antialiased">
        <div class="relative min-h-screen flex flex-col items-center justify-center">
            
            @if (Route::has('login'))
                <nav class="absolute top-0 right-0 p-6 flex gap-4">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="rounded-md px-3 py-2 text-white transition hover:text-white/70 focus:outline-none">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="rounded-md px-3 py-2 text-white transition hover:text-white/70 focus:outline-none">
                            Log in
                        </a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="rounded-md px-3 py-2 text-white transition hover:text-white/70 focus:outline-none">
                                Register
                            </a>
                        @endif
                    @endauth
                </nav>
            @endif

            <main class="flex flex-col items-center gap-6">
                
                <div class="bg-white p-4 rounded-lg shadow-xl">
                    <img src="{{ asset('images/welcomepic.jpg') }}" alt="Auto Parts Logo" class="h-64 w-64 object-contain">
                </div>

                <h1 class="text-2xl font-semibold text-white tracking-wide">
                    Car Parts Finder System
                </h1>

                <div class="mt-2">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="bg-[#ef4444] text-white px-6 py-2 rounded-md font-medium hover:bg-red-700 transition">
                            Go to Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="bg-[#ef4444] text-white px-6 py-2 rounded-md font-medium hover:bg-red-700 transition">
                            Log in
                        </a>
                    @endauth
                </div>
            </main>

            <footer class="absolute bottom-10 text-gray-500 text-xs">
                Laravel v{{ Illuminate\Foundation\Application::VERSION }} (PHP v{{ PHP_VERSION }})
            </footer>
        </div>
    </body>
</html>