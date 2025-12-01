<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>banistore - Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        :root{
            --bg: #0b1220;
            --panel: rgba(20,30,38,0.75);
            --glass: rgba(255,255,255,0.02);
            --accent1: #66c0f4;  /* steam-like bright blue */
            --accent2: #1b6fa8;  /* deeper blue */
            --muted: #98a6b3;
        }

        body{
            font-family: 'Inter', system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
            background: linear-gradient(180deg,#07101a 0%, #09131b 60%, #07101a 100%);
            color: #cfe8ff;
            min-height: 100vh;
        }

        /* Topbar */
        .topbar {
            background: linear-gradient(90deg, rgba(255,255,255,0.03), rgba(255,255,255,0.015));
            border-bottom: 1px solid rgba(255,255,255,0.04);
            backdrop-filter: blur(4px);
        }

        /* Sidebar */
        .sidebar {
            background: linear-gradient(180deg, rgba(255,255,255,0.03), rgba(255,255,255,0.02));
            border-right: 1px solid rgba(255,255,255,0.03);
            min-height: 100vh;
            padding-top: 18px;
        }
        .sidebar .brand {
            display:flex; align-items:center; gap:10px; padding: 8px 16px;
        }
        .sidebar .nav-link {
            color: var(--muted);
            padding: 10px 16px;
            border-radius: 10px;
            transition: all .18s ease;
            display:flex; align-items:center; gap:10px;
        }
        .sidebar .nav-link:hover{
            color: white;
            background: linear-gradient(90deg, rgba(255,255,255,0.03), rgba(255,255,255,0.02));
            transform: translateX(6px);
            box-shadow: 0 6px 18px rgba(0,0,0,0.35);
        }
        .sidebar .nav-link.active {
            color: white;
            background: linear-gradient(90deg, var(--accent1), var(--accent2));
            box-shadow: 0 6px 24px rgba(0,0,0,0.45);
        }

        /* Cards */
        .card.glass {
            background: linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));
            border: 1px solid rgba(255,255,255,0.04);
            box-shadow: 0 10px 25px rgba(2,6,23,0.5);
            color: #eaf6ff;
        }
        .stat-icon {
            width:56px; height:56px; border-radius:12px; display:flex; align-items:center; justify-content:center;
            background: linear-gradient(135deg, rgba(255,255,255,0.03), rgba(255,255,255,0.01));
            box-shadow: inset 0 -6px 20px rgba(255,255,255,0.01);
        }
        .stat-value { font-weight: 700; font-size: 1.35rem; color: #ffffff; }

        /* Recent games grid */
        .game-card {
            border-radius: 12px; overflow: hidden; transition: transform .18s ease, box-shadow .18s ease;
            border: 1px solid rgba(255,255,255,0.03);
            background: linear-gradient(180deg, rgba(255,255,255,0.01), rgba(255,255,255,0.005));
        }
        .game-card:hover { transform: translateY(-6px); box-shadow: 0 18px 40px rgba(0,0,0,0.55); }
        .game-card .cover { height: 140px; object-fit: cover; width:100%; display:block; }
        .game-meta { padding: 10px 12px; }
        .game-price { color: var(--accent1); font-weight:700; }

        /* Small utilities */
        .muted { color: var(--muted); }
        .search-box { min-width: 260px; }
        .avatar { width:40px; height:40px; border-radius:50%; overflow:hidden; }
        .badge-accent {
            background: linear-gradient(90deg,var(--accent1), var(--accent2));
            color: white;
            border-radius: 999px;
            padding: 6px 10px;
            font-weight:600;
        }

        /* Responsive tweaks */
        @media (max-width: 767px) {
            .sidebar { min-height: auto; position: relative; padding-bottom: 16px; }
            .topbar .search-box { display:none; }
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block sidebar">
                <div class="position-sticky pt-2">
                    <div class="brand px-3 mb-3">
                        <div class="badge-accent"><i class="fas fa-gamepad"></i></div>
                        <div>
                            <div class="h5 mb-0">banistore</div>
                            <small class="muted">Admin dashboard</small>
                        </div>
                    </div>

                    <ul class="nav flex-column px-2">
                        <li class="nav-item mb-1">
                            <a class="nav-link active" href="/dashboard">
                                <i class="fas fa-chart-line me-2"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item mb-1">
                            <a class="nav-link" href="/games">
                                <i class="fas fa-store me-2"></i> Manage Games
                            </a>
                        </li>
                        <li class="nav-item mb-1">
                            <a class="nav-link" href="/">
                                <i class="fas fa-shopping-bag me-2"></i> View Store
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Main content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
                <!-- Topbar -->
                <div class="d-flex align-items-center justify-content-between topbar px-3 py-2 rounded-3 mb-4">
                    <div class="d-flex align-items-center gap-3">
                        <button class="btn btn-sm btn-outline-light d-md-none" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-controls="mobileSidebar">
                            <i class="fas fa-bars"></i>
                        </button>
                        <div>
                            <h1 class="h5 mb-0">Dashboard</h1>
                            <small class="muted">Ringkasan toko game Anda</small>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <div class="input-group search-box">
                            <span class="input-group-text bg-transparent border-0 text-muted"><i class="fas fa-search"></i></span>
                            <input class="form-control form-control-sm bg-transparent border-0 text-white" placeholder="Cari game, genre, atau id..." aria-label="Search">
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <div class="text-end me-2">
                                <div style="font-weight:700;">Admin</div>
                                <small class="muted">game@admin.com</small>
                            </div>
                            <div class="avatar border border-1" title="Akun">
                                <img src="https://i.pravatar.cc/60" alt="avatar" style="width:100%; height:100%; object-fit:cover;">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Stats Cards -->
                <div class="row g-3">
                    <div class="col-xl-3 col-md-6">
                        <div class="card glass p-3 h-100">
                            <div class="d-flex align-items-center gap-3">
                                <div class="stat-icon">
                                    <i class="fas fa-gamepad fa-lg text-white"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="small muted text-uppercase">Total Games</div>
                                    <div class="stat-value">{{ $totalGames }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6">
                        <div class="card glass p-3 h-100">
                            <div class="d-flex align-items-center gap-3">
                                <div class="stat-icon">
                                    <i class="fas fa-check-circle fa-lg text-white"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="small muted text-uppercase">Available Games</div>
                                    <div class="stat-value">{{ $availableGames }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6">
                        <div class="card glass p-3 h-100">
                            <div class="d-flex align-items-center gap-3">
                                <div class="stat-icon">
                                    <i class="fas fa-exclamation-triangle fa-lg text-white"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="small muted text-uppercase">Low Stock</div>
                                    <div class="stat-value">{{ $lowStockGames }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6">
                        <div class="card glass p-3 h-100">
                            <div class="d-flex align-items-center gap-3">
                                <div class="stat-icon">
                                    <i class="fas fa-dollar-sign fa-lg text-white"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="small muted text-uppercase">Total Revenue</div>
                                    <div class="stat-value">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Games -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card glass shadow-sm">
                            <div class="card-header bg-transparent py-3 d-flex align-items-center justify-content-between">
                                <div>
                                    <h5 class="card-title mb-0">Game Terbaru</h5>
                                    <small class="muted">Ditampilkan berdasarkan tanggal ditambahkan</small>
                                </div>
                                <div class="d-flex gap-2">
                                    <a href="/games/create" class="btn btn-sm btn-outline-light"><i class="fas fa-plus"></i> Tambah</a>
                                    <a href="/games" class="btn btn-sm btn-light">Lihat Semua</a>
                                </div>
                            </div>

                            <div class="card-body">
                                @if($recentGames->count() > 0)
                                    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-3">
                                        @foreach($recentGames as $game)
                                        <div class="col">
                                            <div class="game-card">
                                                @if($game->foto)
                                                <img src="{{ asset('storage/' . $game->foto) }}" class="cover" 
                                                     alt="{{ $game->nama_game }}">
                                                @else
                                                <div class="cover d-flex align-items-center justify-content-center bg-dark">
                                                    <i class="fas fa-gamepad fa-2x text-muted"></i>
                                                </div>
                                                @endif
                                                <div class="game-meta d-flex align-items-center justify-content-between">
                                                    <div>
                                                        <div class="fw-bold">{{ Str::limit($game->nama_game, 26) }}</div>
                                                        <div class="small muted mt-1">{{ $game->genre }}</div>
                                                    </div>
                                                    <div class="text-end">
                                                        <div class="game-price">Rp {{ number_format($game->harga, 0, ',', '.') }}</div>
                                                        <small class="muted d-block mt-1">stok: {{ $game->stok }}</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="text-center py-5">
                                        <i class="fas fa-gamepad fa-3x text-white mb-3" style="opacity:0.95;"></i>
                                        <p class="text-white fw-semibold mb-1" style="font-size:1.05rem;">
                                            Belum ada game tersedia
                                        </p>
                                        <p class="text-secondary small">
                                            Silakan kembali lagi nanti untuk melihat game terbaru.
                                        </p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>