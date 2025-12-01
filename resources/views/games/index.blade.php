<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Games - banistore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-steam navbar-dark shadow-sm" style="background:linear-gradient(90deg,#07101a,#0b1220); border-bottom:1px solid rgba(255,255,255,0.03);">
        <div class="container">
            <a class="navbar-brand" href="/">
                <i class="fas fa-gamepad"></i> banistore
            </a>
            <div class="navbar-nav ms-auto">
                <a href="{{ route('dashboard') }}" class="btn btn-outline-primary me-2">Dashboard</a>
                <a href="{{ route('games.create') }}" class="btn" style="background:var(--accent); color:#051423; border-color:var(--accent); margin-right:8px">Tambah Game</a>
                <a href="{{ route('store') }}" class="btn btn-outline-secondary me-2">View Store</a>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 style="color:var(--accent)"><i class="fas fa-gamepad"></i> Daftar Game</h4>
            <a href="{{ route('games.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah Game
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($games->count() > 0)
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Game</th>
                                    <th>Genre</th>
                                    <th>Harga</th>
                                    <th>Developer</th>
                                    <th width="120">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($games as $game)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if($game->image)
                                                    <img src="{{ asset('storage/' . $game->image) }}" 
                                                         class="rounded me-2" 
                                                         style="width: 40px; height: 40px; object-fit: cover;">
                                                @endif
                                                <div>
                                                    <strong class="text-gray-100">{{ $game->title }}</strong>
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ $game->genre }}</td>
                                        <td>Rp {{ number_format($game->price) }}</td>
                                        <td>
                                            <span class="badge bg-info">{{ $game->developer }}</span>
                                        </td>
                                        <td>
                                            <div class="btn-group">
                                                <a href="{{ route('games.edit', $game) }}" 
                                                   class="btn btn-warning btn-sm" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('games.destroy', $game) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm" 
                                                            onclick="return confirm('Hapus game ini?')"
                                                            title="Hapus">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-gamepad fa-3x text-muted mb-3"></i>
                <h5 style="color:#eaf6ff">Belum ada game</h5>
                <p class="text-muted">Mulai dengan menambah game pertama Anda</p>
                <a href="{{ route('games.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Tambah Game Pertama
                </a>
            </div>
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>