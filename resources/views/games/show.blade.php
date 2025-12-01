@extends('layouts.app')

@section('content')

<style>
    body {
        background: #1b2838 !important;
        color: #c7d5e0 !important;
        font-family: "Motiva Sans", Arial, sans-serif;
    }
    .steam-card {
        background: rgba(23, 26, 33, 0.9);
        border: 1px solid #2a475e;
        border-radius: 6px;
        padding: 20px;
        box-shadow: 0 0 15px rgba(0,0,0,0.6);
    }
    .steam-title {
        font-size: 28px;
        font-weight: bold;
        color: #000000;
        margin-bottom: 15px;
    }
    .steam-label {
        font-weight: 600;
        color: #66c0f4;
        font-size: 16px;
    }
    .steam-value {
        margin-top: 3px;
        font-size: 18px;
        color: #c7d5e0;
    }
    .steam-badge {
        background: #2a475e;
        color: #66c0f4;
        padding: 6px 14px;
        border-radius: 4px;
        font-size: 14px;
        font-weight: bold;
    }
    .steam-btn {
        background: #2a475e;
        color: #c7d5e0;
        padding: 10px 18px;
        border-radius: 4px;
        text-decoration: none;
        font-weight: bold;
        transition: 0.2s;
    }
    .steam-btn:hover {
        background: #1b2838;
        color: #ffffff;
        border: 1px solid #66c0f4;
    }
    .steam-section {
        margin-bottom: 20px;
        border-bottom: 1px solid #2a475e;
        padding-bottom: 15px;
    }
    /* Modal styles */
    .steam-modal-bg {
        display: none;
        position: fixed;
        z-index: 9999;
        left: 0; top: 0; width: 100vw; height: 100vh;
        background: rgba(0,0,0,0.7);
        justify-content: center;
        align-items: center;
    }
    .steam-modal-bg.active {
        display: flex;
    }
    .steam-modal-content {
        background: #23262e;
        border-radius: 8px;
        padding: 30px 24px;
        min-width: 320px;
        max-width: 90vw;
        box-shadow: 0 0 24px rgba(0,0,0,0.7);
        color: #c7d5e0;
        position: relative;
    }
    .steam-modal-close {
        position: absolute;
        top: 10px; right: 14px;
        background: none;
        border: none;
        color: #66c0f4;
        font-size: 22px;
        cursor: pointer;
    }
</style>

<div class="container mt-5">
    <div class="steam-card">

        <!-- TITLE -->
        <div class="steam-title">{{ $game->title }}</div>

        <!-- EMAIL -->
        <div class="steam-section">
            <div class="steam-label">Developer</div>
            <div class="steam-value">{{ $game->developer }}</div>
        </div>

        <!-- ROLE -->
        <div class="steam-section">
            <div class="steam-label">Genre</div>
            <span class="steam-badge">{{ strtoupper($game->genre) }}</span>
        </div>

        <!-- CREATED AT -->
        <div class="steam-section">
            <div class="steam-label">Tanggal Dibuat</div>
            <div class="steam-value">
                {{ \Carbon\Carbon::parse($game->created_at)->format('d M Y, H:i') }}
            </div>
        </div>

        <!-- LIHAT DETAIL BUTTON -->
        <button class="steam-btn" id="showDescBtn">Lihat Detail</button>
        <!-- BACK BUTTON -->
        <a href="{{ route('games.index') }}" class="steam-btn">⬅ Kembali</a>

    </div>
</div>

<!-- MODAL DESKRIPSI -->
<div class="steam-modal-bg" id="descModal">
    <div class="steam-modal-content">
        <button class="steam-modal-close" id="closeDescBtn">&times;</button>
        <h4 style="color:#66c0f4; margin-bottom:12px;">Deskripsi</h4>
        <div>
            {{ $game->description ?? 'Tidak ada deskripsi.' }}
        </div>
    </div>
</div>

<script>
    document.getElementById('showDescBtn').onclick = function() {
        document.getElementById('descModal').classList.add('active');
    };
    document.getElementById('closeDescBtn').onclick = function() {
        document.getElementById('descModal').classList.remove('active');
    };
    // Optional: close modal on background click
    document.getElementById('descModal').onclick = function(e) {
        if (e.target === this) this.classList.remove('active');
    };
</script>

@endsection
