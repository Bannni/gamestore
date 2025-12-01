@extends('layouts.app')

@section('title', 'Edit Game')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="text-center mb-5">
                <h1 class="display-6 fw-bold" style="color:var(--accent)">
                    <i class="fas fa-edit me-2"></i>Edit Game
                </h1>
                <p class="text-muted">Update informasi game</p>
            </div>

            <div class="card shadow-lg border-0" style="background:linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01)); border:1px solid rgba(255,255,255,0.04); color:#eaf6ff;">
                <div class="card-header py-3" style="background:linear-gradient(90deg,var(--accent), var(--accent-dark)); color:#051423;">
                    <h5 class="mb-0">
                        <i class="fas fa-gamepad me-2"></i>Edit Informasi Game
                    </h5>
                </div>
                
                <div class="card-body p-4">
                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Perhatikan error berikut:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="{{ route('games.update', $game) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                <i class="fas fa-heading me-2 text-primary"></i>Nama Game
                                <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="title" class="form-control form-control-lg" 
                                   value="{{ old('title', $game->title) }}" 
                                   placeholder="Contoh: The Legend of Zelda: Breath of the Wild"
                                   required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-semibold">
                                    <i class="fas fa-tags me-2 text-primary"></i>Genre
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="genre" class="form-control" 
                                       value="{{ old('genre', $game->genre) }}" 
                                       placeholder="Contoh: Action, Adventure, RPG"
                                       required>
                            </div>
                            
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-semibold">
                                    <i class="fas fa-tag me-2 text-primary"></i>Harga (Rp)
                                    <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light">Rp</span>
                                    <input type="number" name="price" class="form-control" 
                                           value="{{ old('price', $game->price) }}" 
                                           min="0" step="1000" 
                                           placeholder="100000"
                                           required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-semibold">
                                    <i class="fas fa-code me-2 text-primary"></i>Developer
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="developer" class="form-control" 
                                       value="{{ old('developer', $game->developer) }}" 
                                       placeholder="Contoh: Nintendo, Rockstar Games, Ubisoft"
                                       required>
                            </div>
                            
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-semibold">
                                    <i class="fas fa-image me-2 text-primary"></i>Gambar Game
                                </label>
                                <input type="file" name="image" class="form-control" 
                                       accept="image/*">
                                <div class="form-text">
                                    Biarkan kosong jika tidak ingin mengubah gambar
                                </div>
                                
                                @if($game->image)
                                    <div class="mt-3">
                                        <p class="text-muted mb-2">Gambar saat ini:</p>
                                        <img src="{{ asset('storage/' . $game->image) }}" 
                                             class="img-thumbnail" 
                                             style="max-height: 150px;">
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                <i class="fas fa-align-left me-2 text-primary"></i>Deskripsi Game
                                <span class="text-danger">*</span>
                            </label>
                            <textarea name="description" class="form-control" rows="5" 
                                      placeholder="Deskripsikan game secara detail..." 
                                      required>{{ old('description', $game->description) }}</textarea>
                        </div>

                        <div class="d-flex justify-content-between align-items-center pt-3 border-top">
    <a href="{{ route('store') }}" class="btn btn-outline-light" style="border-color: rgba(255,255,255,0.06);">
        <i class="fas fa-arrow-left me-2"></i>Kembali ke Beranda
    </a>
    <button type="submit" class="btn" style="background:var(--accent); color:#051423; font-weight:700;" >
        <i class="fas fa-save me-2"></i>Update Game
    </button>
</div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection