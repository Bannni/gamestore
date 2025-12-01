<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>banistore</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased" style="background: linear-gradient(180deg,#07101a 0%, #0b1220 80%); color: #cfe8ff;">

    <nav class="bg-transparent">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <h1 class="text-2xl font-bold" style="color: #66c0f4;">banistore</h1>

            <div class="flex gap-4">
                @if(Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}"
                           class="text-indigo-600 hover:underline">
                           Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="text-slate-200 hover:underline">
                           Login
                        </a>

                        <a href="{{ route('register') }}"
                           class="text-slate-200 hover:underline">
                           Register
                        </a>
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    <section class="text-center mt-20">
        <h2 class="text-4xl font-bold" style="color:#e6f5ff;">
            Selamat Datang di banistore 🎮
        </h2>
        <p class="mt-4 text-slate-300 text-lg">
            Jelajahi koleksi game terbaik dan kelola gamemu dengan mudah.
        </p>

        <a href="/dashboard"
           class="inline-block mt-8 px-6 py-3" style="background:linear-gradient(90deg,#66c0f4,#1b6fa8); color:#051423; font-weight:700; border-radius:10px;">
            Masuk ke Dashboard
        </a>
    </section>

</body>
</html>
