@extends('layouts.app')

@section('title', 'banistore')

@section('content')
<div class="container py-4">
    <!-- Header -->
    <div class="text-center mb-5">
        <h1 class="display-5 fw-bold" style="color:var(--accent)">🎮 banistore</h1>
        <p class="lead" style="color:var(--muted)">Temukan game terbaik untuk semua platform</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Games Grid -->
    <div class="row g-4">
        @forelse($games as $game)
            <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 mb-4">
                <div class="card h-100 shadow-sm border-0 game-card">
                    <!-- Game Image -->
                    @if($game->image)
                        <img src="{{ asset('storage/' . $game->image) }}" 
                             class="card-img-top" 
                             alt="{{ $game->title }}"
                             style="height: 200px; object-fit: cover;">
                    @else
                        <div class="card-img-top bg-light d-flex align-items-center justify-content-center" 
                             style="height: 200px;">
                            <i class="fas fa-gamepad fa-3x text-muted"></i>
                        </div>
                    @endif
                    
                    <div class="card-body d-flex flex-column">
                        <!-- Game Title & Genre -->
                        <h5 class="card-title fw-bold mb-2" style="color:#000">{{ Str::limit($game->title, 30) }}</h5>
                        <span class="badge badge-accent mb-2 align-self-start">{{ $game->genre }}</span>
                        
                        <!-- Description -->
                        <p class="card-text text-muted small flex-grow-1 mb-3">
                            {{ Str::limit($game->description, 80) }}
                        </p>
                        
                        <!-- Price & Developer -->
                        <div class="mt-auto">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="h5 fw-bold mb-0" style="color:var(--accent)">Rp {{ number_format($game->price) }}</span>
                                <span class="badge bg-info">
                                    <i class="fas fa-code me-1"></i>
                                    {{ Str::limit($game->developer, 15) }}
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- View Details Button -->
                    <div class="card-footer bg-transparent border-0 pt-0">
                        <a href="{{ route('games.show', $game) }}" class="btn btn-outline-light w-100" style="border-color: rgba(255,255,255,0.06);">
                            <i class="fas fa-eye me-2"></i>Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <!-- Empty State -->
            <div class="col-12">
                <div class="text-center py-5">
                    <i class="fas fa-gamepad fa-4x text-muted mb-4"></i>
                    <h3 class="text-muted">Belum ada game tersedia</h3>
                    <p class="text-muted mb-4">Silakan kembali lagi nanti untuk melihat game terbaru</p>
                    @auth
                        @if(Auth::user()->isAdmin())
                            <a href="{{ route('games.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i>Tambah Game Pertama
                            </a>
                        @endif
                    @endauth
                </div>
            </div>
        @endforelse
    </div>
</div>

<style>
.game-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border: 1px solid #e9ecef;
}

.game-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
}

.card-img-top {
    border-radius: 8px 8px 0 0;
}

.badge {
    font-size: 0.75em;
}

.card-body {
    padding: 1.25rem;
}

.card-footer {
    padding: 1rem 1.25rem;
}
</style>
@endsection