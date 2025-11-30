<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - GameStore</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <nav class="bg-blue-600 text-white p-4">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-xl font-bold">GameStore Admin Panel</h1>
            <div class="flex space-x-4 items-center">
                <span>Welcome, Admin {{ Auth::user()->name }}!</span>
                <a href="{{ route('store') }}" class="bg-green-500 px-3 py-1 rounded hover:bg-green-600">View Store</a>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="bg-red-500 px-3 py-1 rounded hover:bg-red-600">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container mx-auto p-6">
        <h2 class="text-2xl font-bold mb-6">Admin Dashboard</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white p-6 rounded-lg shadow">
                <h3 class="text-lg font-semibold mb-2">Total Games</h3>
                <p class="text-2xl font-bold text-blue-600">{{ $totalGames ?? 0 }}</p>
            </div>
            
            <div class="bg-white p-6 rounded-lg shadow">
                <h3 class="text-lg font-semibold mb-2">Total Revenue</h3>
                <p class="text-2xl font-bold text-green-600">Rp {{ number_format($totalRevenue ?? 0) }}</p>
            </div>
            
            <div class="bg-white p-6 rounded-lg shadow">
                <h3 class="text-lg font-semibold mb-2">Total Users</h3>
                <p class="text-2xl font-bold text-purple-600">{{ $totalUsers ?? 0 }}</p>
            </div>
            
            <div class="bg-white p-6 rounded-lg shadow">
                <h3 class="text-lg font-semibold mb-2">Total Reviews</h3>
                <p class="text-2xl font-bold text-orange-600">{{ $totalReviews ?? 0 }}</p>
            </div>
        </div>

        {{-- Quick Actions --}}
        <div class="bg-white p-6 rounded-lg shadow mb-6">
            <h3 class="text-xl font-bold mb-4">Quick Actions</h3>
            <div class="flex space-x-4">
                <a href="{{ route('games.create') }}" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">
                    Add New Game
                </a>
                <a href="{{ route('games.index') }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                    Manage Games
                </a>
            </div>
        </div>

        {{-- Recent Games --}}
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-xl font-bold mb-4">Recent Games</h3>
            @foreach($recentGames as $game)
                <div class="border-b pb-4 mb-4 last:border-b-0">
                    <h4 class="font-semibold">{{ $game->title }}</h4>
                    <p class="text-gray-600">{{ $game->genre }} • Rp {{ number_format($game->price) }}</p>
                    <div class="mt-2 flex space-x-2">
                        <a href="{{ route('games.edit', $game) }}" class="text-yellow-600 hover:underline text-sm">Edit</a>
                        <a href="{{ route('games.show', $game) }}" class="text-blue-600 hover:underline text-sm">View</a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</body>
</html>