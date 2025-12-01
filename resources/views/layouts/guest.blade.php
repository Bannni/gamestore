<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>banistore - @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- theme -->
    <style>
        body { background: linear-gradient(180deg,#07101a 0%, #0b1220 80%); color: #cfe8ff; }
        .navbar { background: rgba(12,18,25,0.85); border-bottom: 1px solid rgba(255,255,255,0.03); }
        .navbar-brand { color: #66c0f4 !important; font-weight:700; }
        a.btn-outline-primary { color:#cfe8ff; border-color: rgba(255,255,255,0.06); }
        a.btn-primary { background: #66c0f4; border-color: #66c0f4; color:#051423; }
        footer { background: #07101a; }
        /* navbar steam for guest */
        .navbar-steam {
            background: linear-gradient(90deg,#07101a 0%, #0b1220 60%);
            border-bottom: 1px solid rgba(255,255,255,0.03);
        }
        .navbar-steam .btn-outline-primary { color:#cfe8ff; border-color: rgba(255,255,255,0.06); }
        .navbar-steam .btn-primary { background: #66c0f4; border-color: #66c0f4; color:#051423; }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-steam navbar-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="/">
                <i class="fas fa-gamepad"></i> banistore
            </a>
            <a href="/games" class="btn btn-outline-primary">
                <i class="fas fa-cog"></i> Admin Panel
            </a>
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
</body>
</html>