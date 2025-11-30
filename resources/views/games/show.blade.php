<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Game Detail - {{ $game->title }}</title>
    <!-- LOAD BOOTSTRAP MANUAL -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', sans-serif; }
        .card { border-radius: 10px; }
        .bg-custom { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
    </style>
</head>
<body>
    <!-- Simple Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-custom">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/">
                <i class="fas fa-gamepad me-2"></i>GameStore
            </a>
            <div class="navbar-nav ms-auto">
                @auth
                    <span class="navbar-text me-3">Hi, {{ Auth::user()->name }}</span>
                    <a href="{{ route('store') }}" class="btn btn-outline-light btn-sm me-2">Store</a>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm me-2">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-light btn-sm">Register</a>
                @endauth
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <!-- Game Info -->
        <div class="card shadow-lg mb-4">
            <div class="row g-0">
                <div class="col-md-4">
                    @if($game->image)
                        <img src="{{ asset('storage/' . $game->image) }}" class="img-fluid rounded-start" alt="{{ $game->title }}" style="height: 300px; object-fit: cover;">
                    @else
                        <div class="bg-light d-flex align-items-center justify-content-center rounded-start" style="height: 300px;">
                            <i class="fas fa-gamepad fa-5x text-muted"></i>
                        </div>
                    @endif
                </div>
                <div class="col-md-8">
                    <div class="card-body">
                        <h1 class="card-title fw-bold text-primary">{{ $game->title }}</h1>
                        <div class="mb-3">
                            <span class="badge bg-primary fs-6">{{ $game->genre }}</span>
                            <span class="badge bg-info fs-6 ms-2">{{ $game->developer }}</span>
                        </div>
                        <h3 class="text-success fw-bold mb-3">Rp {{ number_format($game->price) }}</h3>
                        <p class="card-text fs-5">{{ $game->description }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Reviews & Ratings Section -->
        <div class="card shadow border-0">
            <div class="card-header bg-primary text-white py-3">
                <h3 class="mb-0"><i class="fas fa-star me-2"></i>Ulasan & Rating</h3>
            </div>
            <div class="card-body p-4">
                
                <!-- Rating Summary -->
                <div class="row mb-4">
                    <div class="col-md-4 text-center">
                        <div class="bg-light rounded p-3">
                            <h2 class="text-warning fw-bold">{{ number_format($game->averageRating(), 1) }}/5</h2>
                            <div class="text-warning mb-2">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star {{ $i <= round($game->averageRating()) ? 'text-warning' : 'text-muted' }}"></i>
                                @endfor
                            </div>
                            <p class="text-muted mb-0">{{ $game->totalReviews() }} ulasan</p>
                        </div>
                    </div>
                    <div class="col-md-8">
                        @for($rating = 5; $rating >= 1; $rating--)
                            @php
                                $count = $game->reviews->where('rating', $rating)->count();
                                $percentage = $game->totalReviews() > 0 ? ($count / $game->totalReviews()) * 100 : 0;
                            @endphp
                            <div class="d-flex align-items-center mb-2">
                                <span class="text-warning me-2" style="width: 80px;">
                                    {{ $rating }} <i class="fas fa-star text-warning"></i>
                                </span>
                                <div class="progress flex-grow-1 me-2" style="height: 8px;">
                                    <div class="progress-bar bg-warning" style="width: {{ $percentage }}%"></div>
                                </div>
                                <span class="text-muted" style="width: 40px;">{{ $count }}</span>
                            </div>
                        @endfor
                    </div>
                </div>

                <!-- Add Review Form -->
                @auth
                    @if(!auth()->user()->hasReviewed($game->id))
                        <div class="card border mb-4">
                            <div class="card-header bg-success text-white">
                                <h5 class="mb-0"><i class="fas fa-edit me-2"></i>Beri Rating</h5>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('reviews.store', $game) }}" method="POST">
                                    @csrf
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Rating:</label>
                                        <div class="d-flex gap-2 mb-2">
                                            @for($i = 1; $i <= 5; $i++)
                                                <input type="radio" name="rating" value="{{ $i }}" id="rating{{ $i }}" 
                                                       class="btn-check" {{ $i == 5 ? 'checked' : '' }}>
                                                <label for="rating{{ $i }}" class="btn btn-outline-warning">
                                                    <i class="fas fa-star me-1"></i>{{ $i }}
                                                </label>
                                            @endfor
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="comment" class="form-label fw-bold">Komentar:</label>
                                        <textarea name="comment" class="form-control" rows="3" placeholder="Bagikan pengalaman Anda..."></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-success">
                                        <i class="fas fa-paper-plane me-2"></i>Kirim Ulasan
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>Anda sudah memberikan ulasan untuk game ini.
                        </div>
                    @endif
                @else
                    <div class="alert alert-warning text-center">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <a href="{{ route('login') }}" class="alert-link">Login</a> untuk memberikan ulasan.
                    </div>
                @endauth

                <!-- Reviews List -->
                <h4 class="fw-bold mb-3"><i class="fas fa-comments me-2"></i>Ulasan Pengguna</h4>
                
                @if($game->reviews->count() > 0)
                    @foreach($game->reviews()->with('user')->latest()->get() as $review)
                        <div class="card border mb-3">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" 
                                             style="width: 40px; height: 40px;">
                                            {{ strtoupper(substr($review->user->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <h6 class="fw-bold mb-1">{{ $review->user->name }}</h6>
                                            <div class="text-warning">
                                                @for($i = 1; $i <= 5; $i++)
                                                    <i class="fas fa-star {{ $i <= $review->rating ? 'text-warning' : 'text-muted' }}"></i>
                                                @endfor
                                                <span class="text-muted ms-2">{{ $review->rating }}/5</span>
                                            </div>
                                        </div>
                                    </div>
                                    <small class="text-muted">{{ $review->created_at->format('d M Y') }}</small>
                                </div>
                                @if($review->comment)
                                    <p class="mb-0 mt-2">{{ $review->comment }}</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-comment-slash fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Belum ada ulasan untuk game ini.</p>
                    </div>
                @endif

            </div>
        </div>

    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Simple rating selection
        document.querySelectorAll('input[name="rating"]').forEach(radio => {
            radio.addEventListener('change', function() {
                document.querySelectorAll('label.btn-outline-warning').forEach(label => {
                    label.classList.remove('btn-warning', 'text-dark');
                    label.classList.add('btn-outline-warning');
                });
                
                for(let i = 1; i <= this.value; i++) {
                    const label = document.querySelector(`label[for="rating${i}"]`);
                    label.classList.add('btn-warning', 'text-dark');
                    label.classList.remove('btn-outline-warning');
                }
            });
        });
    </script>
</body>
</html>