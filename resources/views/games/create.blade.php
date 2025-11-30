@extends('layouts.app')

@section('title', 'Tambah Game Baru - GameStore')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Header -->
            <div class="text-center mb-5">
                <h1 class="display-6 fw-bold text-primary">
                    <i class="fas fa-plus-circle me-2"></i>Tambah Game Baru
                </h1>
                <p class="text-muted">Isi informasi game yang akan ditambahkan ke store</p>
            </div>

            <!-- Form Card -->
            <div class="card shadow-lg border-0">
                <div class="card-header bg-primary text-white py-3">
                    <h5 class="mb-0">
                        <i class="fas fa-gamepad me-2"></i>Informasi Game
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

                    <form action="{{ route('games.store') }}" method="POST" enctype="multipart/form-data" id="gameForm">
                        @csrf
                        
                        <!-- Game Title -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                <i class="fas fa-heading me-2 text-primary"></i>Nama Game
                                <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="title" class="form-control form-control-lg" 
                                   value="{{ old('title') }}" 
                                   placeholder="Contoh: The Legend of Zelda: Breath of the Wild"
                                   required>
                            <div class="form-text">Masukkan nama game yang menarik dan deskriptif</div>
                        </div>

                        <!-- Genre & Price Row -->
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-semibold">
                                    <i class="fas fa-tags me-2 text-primary"></i>Genre
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="genre" class="form-control" 
                                       value="{{ old('genre') }}" 
                                       placeholder="Contoh: Action, Adventure, RPG"
                                       required>
                                <div class="form-text">Kategori game</div>
                            </div>
                            
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-semibold">
                                    <i class="fas fa-tag me-2 text-primary"></i>Harga (Rp)
                                    <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light">Rp</span>
                                    <input type="number" name="price" class="form-control" 
                                           value="{{ old('price') }}" 
                                           min="0" step="1000" 
                                           placeholder="100000"
                                           required>
                                </div>
                                <div class="form-text">Harga dalam Rupiah</div>
                            </div>
                        </div>

                        <!-- Developer Field -->
<div class="col-md-6 mb-4">
    <label class="form-label fw-semibold">
        <i class="fas fa-code me-2 text-primary"></i>Developer
        <span class="text-danger">*</span>
    </label>
    <input type="text" name="developer" class="form-control" 
           value="{{ old('developer') }}" 
           placeholder="Contoh: Nintendo, Rockstar Games, Ubisoft"
           required>
    <div class="form-text">Nama developer/publisher game</div>
</div>
                            
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-semibold">
                                    <i class="fas fa-image me-2 text-primary"></i>Gambar Game
                                </label>
                                <input type="file" name="image" class="form-control" 
                                       accept="image/*" 
                                       id="imageInput">
                                <div class="form-text">
                                    Format: JPG, PNG, GIF (Maks: 2MB)
                                </div>
                                
                                <!-- Image Preview -->
                                <div class="mt-3 text-center" id="imagePreview" style="display: none;">
                                    <img id="preview" class="img-thumbnail" style="max-height: 150px;">
                                    <button type="button" class="btn btn-sm btn-outline-danger mt-2" onclick="removeImage()">
                                        <i class="fas fa-times me-1"></i>Hapus Gambar
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                <i class="fas fa-align-left me-2 text-primary"></i>Deskripsi Game
                                <span class="text-danger">*</span>
                            </label>
                            <textarea name="description" class="form-control" rows="5" 
                                      placeholder="Deskripsikan game secara detail. Fitur apa yang menarik? Cerita seperti apa?..." 
                                      required>{{ old('description') }}</textarea>
                            <div class="form-text">Buat deskripsi yang menarik untuk calon pembeli</div>
                        </div>

                        <!-- Action Buttons -->
                       <div class="d-flex justify-content-between align-items-center pt-3 border-top">
    <a href="{{ route('store') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-2"></i>Kembali ke Beranda
    </a>
    <button type="submit" class="btn btn-success btn-lg px-4">
        <i class="fas fa-save me-2"></i>Simpan Game
    </button>
</div>

            <!-- Info Box -->
            <div class="alert alert-info mt-4">
                <div class="d-flex">
                    <i class="fas fa-info-circle fa-2x me-3 text-info"></i>
                    <div>
                        <h6 class="alert-heading mb-2">Tips Menambah Game</h6>
                        <ul class="mb-0">
                            <li>Gunakan nama game yang jelas dan mudah dicari</li>
                            <li>Pilih gambar yang menarik dan relevan</li>
                            <li>Deskripsi yang detail membantu pengguna memahami game</li>
                            <li>Pastikan harga sesuai dengan kualitas game</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript untuk Image Preview -->
<script>
document.getElementById('imageInput').addEventListener('change', function(e) {
    const preview = document.getElementById('preview');
    const previewContainer = document.getElementById('imagePreview');
    
    if (this.files && this.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            preview.src = e.target.result;
            previewContainer.style.display = 'block';
        }
        
        reader.readAsDataURL(this.files[0]);
    }
});

function removeImage() {
    document.getElementById('imageInput').value = '';
    document.getElementById('imagePreview').style.display = 'none';
}

// Form validation
document.getElementById('gameForm').addEventListener('submit', function(e) {
    const price = document.querySelector('input[name="price"]').value;
    const stock = document.querySelector('input[name="stock"]').value;
    
    if (price < 0) {
        alert('Harga tidak boleh negatif');
        e.preventDefault();
    }
    
    if (stock < 0) {
        alert('Stok tidak boleh negatif');
        e.preventDefault();
    }
});
</script>

<style>
.card {
    border-radius: 15px;
    overflow: hidden;
}

.card-header {
    border-radius: 0 !important;
}

.form-control, .form-select {
    border-radius: 8px;
    border: 1px solid #dee2e6;
    transition: all 0.3s ease;
}

.form-control:focus, .form-select:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.1);
}

.btn {
    border-radius: 8px;
    font-weight: 500;
}

.alert {
    border-radius: 10px;
    border: none;
}
</style>
@endsection