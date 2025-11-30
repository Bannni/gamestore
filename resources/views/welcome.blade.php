<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Game Store</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-gray-100">

    <nav class="bg-white shadow">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <h1 class="text-2xl font-bold text-indigo-600">GameStore</h1>

            <div class="flex gap-4">
                @if(Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}"
                           class="text-indigo-600 hover:underline">
                           Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="text-indigo-600 hover:underline">
                           Login
                        </a>

                        <a href="{{ route('register') }}"
                           class="text-indigo-600 hover:underline">
                           Register
                        </a>
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    <section class="text-center mt-20">
        <h2 class="text-4xl font-bold text-gray-800">
            Selamat Datang di GameStore 🎮
        </h2>
        <p class="mt-4 text-gray-600 text-lg">
            Jelajahi koleksi game terbaik dan kelola gamemu dengan mudah.
        </p>

        <a href="/dashboard"
           class="inline-block mt-8 px-6 py-3 bg-indigo-600 text-white font-semibold rounded-lg hover:bg-indigo-700">
            Masuk ke Dashboard
        </a>
    </section>

</body>
</html>
