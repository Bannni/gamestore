<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - banistore</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#07101a] text-slate-200">
    <nav class="bg-gradient-to-r from-[#07101a] via-[#08131b] to-[#0b1220] text-slate-100 p-4 border-b border-slate-700">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-xl font-bold">banistore Admin Panel</h1>
            <div class="flex space-x-4 items-center">
                <span class="text-slate-300">Welcome, Admin {{ Auth::user()->name }}!</span>
                <a href="{{ route('store') }}" class="bg-[#66c0f4] text-[#051423] px-3 py-1 rounded hover:bg-[#3fa5dd]">View Store</a>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="bg-[#2d6b9a] text-white px-3 py-1 rounded hover:bg-[#1b567f]">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container mx-auto p-6">
        <h2 class="text-2xl font-bold mb-6">Admin Dashboard</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-gradient-to-b from-[#09131b] to-[#06101a] p-6 rounded-lg shadow border border-slate-700">
                <h3 class="text-lg font-semibold mb-2">Total Games</h3>
                <p class="text-2xl font-bold text-[#66c0f4]">{{ $totalGames ?? 0 }}</p>
            </div>
            
            <div class="bg-gradient-to-b from-[#09131b] to-[#06101a] p-6 rounded-lg shadow border border-slate-700">
                <h3 class="text-lg font-semibold mb-2">Total Revenue</h3>
                <p class="text-2xl font-bold text-[#6be3a8]">Rp {{ number_format($totalRevenue ?? 0) }}</p>
            </div>
            
            <div class="bg-gradient-to-b from-[#09131b] to-[#06101a] p-6 rounded-lg shadow border border-slate-700">
                <h3 class="text-lg font-semibold mb-2">Total Users</h3>
                <p class="text-2xl font-bold text-[#c4a6ff]">{{ $totalUsers ?? 0 }}</p>
            </div>
            
            <div class="bg-gradient-to-b from-[#09131b] to-[#06101a] p-6 rounded-lg shadow border border-slate-700">
                <h3 class="text-lg font-semibold mb-2">Total Reviews</h3>
                <p class="text-2xl font-bold text-[#ffb86b]">{{ $totalReviews ?? 0 }}</p>
            </div>
        </div>
 
        {{-- Quick Actions --}}
        <div class="bg-gradient-to-b from-[#08131b] to-[#07101a] p-6 rounded-lg shadow border border-slate-700 mb-6">
            <h3 class="text-xl font-bold mb-4">Quick Actions</h3>
            <div class="flex space-x-4">
                <a href="{{ route('games.create') }}" class="bg-[#66c0f4] text-[#051423] px-4 py-2 rounded hover:bg-[#3fa5dd]">
                    Add New Game
                </a>
                <a href="{{ route('games.index') }}" class="bg-[#2d6b9a] text-white px-4 py-2 rounded hover:bg-[#1b567f]">
                    Manage Games
                </a>
            </div>
        </div>
 
        {{-- Recent Games --}}
        <div class="bg-gradient-to-b from-[#08131b] to-[#07101a] p-6 rounded-lg shadow border border-slate-700">
            <h3 class="text-xl font-bold mb-4">Recent Games</h3>
            @foreach($recentGames as $game)
                <div class="border-b pb-4 mb-4 last:border-b-0">
                    <h4 class="font-semibold">{{ $game->title }}</h4>
                    <p class="text-slate-400">{{ $game->genre }} • Rp {{ number_format($game->price) }}</p>
                    <div class="mt-2 flex space-x-2">
                        <a href="{{ route('games.edit', $game) }}" class="text-[#ffb86b] hover:underline text-sm">Edit</a>
                        <a href="{{ route('games.show', $game) }}" class="text-[#66c0f4] hover:underline text-sm">View</a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</body>
</html>