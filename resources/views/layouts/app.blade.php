<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Frozeria - Manajemen Stok</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2 family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8f9fa;
        }
        
        /* Pembatas Vertikal Elegan */
        .brand-divider {
            width: 1px;
            height: 24px;
            background-color: rgba(255, 255, 255, 0.25);
            display: inline-block;
        }

        /* Gaya Menu Navigasi */
        .navbar-nav .nav-link {
            color: rgba(255, 255, 255, 0.75) !important;
            font-size: 0.95rem;
            font-weight: 500;
            padding: 0.5rem 0.75rem !important;
            border-radius: 20px;
            transition: all 0.2s ease;
        }
        
        /* Efek Hover & Aktif yang Minimalis */
        .navbar-nav .nav-link:hover {
            color: #ffffff !important;
            background-color: rgba(255, 255, 255, 0.1);
        }
        
        .navbar-nav .nav-link.active {
            color: #ffffff !important;
            font-weight: 600;
            background-color: rgba(255, 255, 255, 0.15);
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark py-3 shadow-sm" style="background-color: #007bff;">
        <div class="container">
            
            <div class="d-flex align-items-center">
                <a class="navbar-brand fw-bold d-flex align-items-center gap-2 text-white fs-4 m-0" href="{{ route('dashboard') }}">
                    Frozeria
                </a>
                
                <div class="brand-divider mx-4 d-none d-lg-block"></div>
                
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav gap-2">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}" href="{{ route('categories.index') }}">Kategori</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('bantuan') ? 'active' : '' }}" href="{{ route('bantuan') }}">Bantuan</a>
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="d-flex align-items-center">
                <button class="navbar-toggler border-0 me-2" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>

                {{-- Tombol Tambah Barang/Kategori --}}
                @if(request()->routeIs('dashboard'))
                    <a href="{{ route('items.create') }}" class="btn btn-dark rounded-pill px-4 py-2 shadow-sm text-sm fw-medium" style="background-color: #1a1a1a; border: none;">
                        + Tambah Barang
                    </a>
                @elseif(request()->routeIs('categories.index'))
                    <a href="{{ route('categories.create') }}" class="btn btn-dark rounded-pill px-4 py-2 shadow-sm text-sm fw-medium" style="background-color: #1a1a1a; border: none;">
                        + Tambah Kategori
                    </a>
                @endif
            </div>

        </div>
    </nav>

    <main class="py-4">
        <div class="container">
            @yield('content')
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>