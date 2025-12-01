<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>banistore - @yield('title', 'Toko Game Online')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* navbar steam */
        .navbar-steam {
            background: linear-gradient(90deg,#07101a 0%, #0b1220 60%, #06101a 100%);
            border-bottom: 1px solid rgba(255,255,255,0.03);
        }
        .navbar-steam .nav-link, .navbar-steam .navbar-text { color: #cfe8ff !important; }
        .navbar-steam .btn-outline-primary { color:#cfe8ff; border-color: rgba(255,255,255,0.06); }
        .navbar-steam .btn-outline-danger { color:#ffb6b6; border-color: rgba(255,255,255,0.06); }
        .navbar-steam .btn-primary { background: var(--accent); color:#051423; border-color: var(--accent); }
        .navbar-steam .btn-primary:hover { background: var(--accent-dark); border-color: var(--accent-dark); }
        
        :root {
            --bg-dark: #0b1220;
            --panel: rgba(20,30,38,0.85);
            --accent: #66c0f4; /* steam accent */
            --accent-dark: #1b6fa8;
            --muted: #98a6b3;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(180deg,#07101a 0%, #0b1220 80%);
            color: #cfe8ff;
        }
        
        .navbar-brand {
            font-weight: 700;
            color: var(--accent) !important;
        }
        
        .game-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 6px 18px rgba(2,6,23,0.7);
            transition: all 0.3s ease;
        }
        
        .game-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }
        
        .btn-primary {
            background-color: var(--accent);
            border-color: var(--accent);
        }
        
        .btn-primary:hover {
            background-color: var(--accent-dark);
            border-color: var(--accent-dark);
        }
        
        footer {
            background-color: #07101a;
            color: #fff;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-steam navbar-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="/">
                <i class="fas fa-gamepad"></i> banistore
            </a>
            
            <div class="navbar-nav ms-auto">
                @auth
                    <!-- Welcome message for logged in users -->
                    <span class="navbar-text me-3">
                        Welcome, <strong>{{ Auth::user()->name }}</strong>
                        @if(Auth::user()->isAdmin())
                            <span class="badge bg-danger ms-1">Admin</span>
                        @endif
                    </span>

                    <!-- Admin Menu (only for admin users) -->
                    @if(Auth::user()->isAdmin())
                        <div class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-cog"></i> Admin
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('dashboard') }}"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                                <li><a class="dropdown-item" href="{{ route('games.index') }}"><i class="fas fa-gamepad"></i> Manage Games</a></li>
                                <li><a class="dropdown-item" href="{{ route('games.create') }}"><i class="fas fa-plus"></i> Add Game</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="{{ route('store') }}"><i class="fas fa-store"></i> View Store</a></li>
                            </ul>
                        </div>
                    @endif

                    <!-- Logout Button -->
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                @else
                    <!-- Login/Register for guests -->
                    <a href="{{ route('login') }}" class="btn btn-outline-primary me-2">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-primary">
                        <i class="fas fa-user-plus"></i> Register
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container text-center">
            <p>banistore</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    
    @stack('scripts')
</body>
</html>