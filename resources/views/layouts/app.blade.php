<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Aplikasi Toko')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --toko-bg: #f6f7f9;
            --toko-surface: #ffffff;
            --toko-border: #e4e7ec;
            --toko-border-strong: #d0d5dd;
            --toko-ink: #101828;
            --toko-ink-secondary: #475467;
            --toko-muted: #667085;
            --toko-accent: #0f766e;
            --toko-accent-hover: #115e59;
            --toko-accent-soft: #f0fdfa;
            --toko-accent-border: #99f6e4;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background-color: var(--toko-bg);
            color: var(--toko-ink);
            -webkit-font-smoothing: antialiased;
        }

        .font-mono-num {
            font-family: 'JetBrains Mono', ui-monospace, SFMono-Regular, Menlo, monospace;
            font-variant-numeric: tabular-nums;
        }

        .tabular-nums {
            font-variant-numeric: tabular-nums;
        }

        .app-navbar {
            background-color: var(--toko-surface);
            border-bottom: 1px solid var(--toko-border);
        }

        .brand-mark {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            background-color: var(--toko-accent);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
        }

        .app-navbar .nav-link {
            color: var(--toko-ink-secondary);
            font-weight: 500;
            font-size: 0.925rem;
            padding: 0.45rem 0.85rem;
            border-radius: 8px;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .app-navbar .nav-link:hover {
            color: var(--toko-ink);
            background-color: #f2f4f7;
        }

        .app-navbar .nav-link.active {
            color: var(--toko-accent);
            background-color: var(--toko-accent-soft);
            font-weight: 600;
        }

        .app-card {
            background-color: var(--toko-surface);
            border: 1px solid var(--toko-border);
            border-radius: 12px;
            box-shadow: 0 1px 2px rgba(16, 24, 40, 0.04);
        }

        .stat-card {
            background-color: var(--toko-surface);
            border: 1px solid var(--toko-border);
            border-radius: 12px;
            padding: 1rem 1.25rem;
            box-shadow: 0 1px 2px rgba(16, 24, 40, 0.03);
        }

        .stat-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            flex-shrink: 0;
        }

        .btn-toko {
            background-color: var(--toko-accent);
            border-color: var(--toko-accent);
            color: #ffffff;
            font-weight: 600;
            border-radius: 8px;
            padding: 0.5rem 1rem;
        }

        .btn-toko:hover,
        .btn-toko:focus {
            background-color: var(--toko-accent-hover);
            border-color: var(--toko-accent-hover);
            color: #ffffff;
        }

        .btn-toko-outline {
            background-color: var(--toko-surface);
            border: 1px solid var(--toko-border-strong);
            color: var(--toko-ink-secondary);
            font-weight: 500;
            border-radius: 8px;
        }

        .btn-toko-outline:hover {
            background-color: #f9fafb;
            border-color: #98a2b3;
            color: var(--toko-ink);
        }

        .table-toko thead th {
            background-color: #f9fafb;
            color: var(--toko-muted);
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            border-bottom: 1px solid var(--toko-border);
            padding: 0.85rem 1rem;
            white-space: nowrap;
        }

        .table-toko tbody td {
            padding: 0.9rem 1rem;
            border-bottom: 1px solid #f2f4f7;
            vertical-align: middle;
        }

        .table-toko tbody tr:last-child td {
            border-bottom: 0;
        }

        .table-toko tbody tr:hover {
            background-color: #fcfcfd;
        }

        .code-pill {
            display: inline-block;
            background-color: #f2f4f7;
            color: var(--toko-ink);
            border: 1px solid var(--toko-border);
            border-radius: 6px;
            padding: 0.18rem 0.5rem;
            font-size: 0.8rem;
        }

        .badge-kategori {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.3rem 0.65rem;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 600;
            border: 1px solid transparent;
            white-space: nowrap;
        }

        .badge-kategori-makanan {
            background-color: #fef3c7;
            color: #92400e;
            border-color: #fde68a;
        }

        .badge-kategori-minuman {
            background-color: #e0f2fe;
            color: #075985;
            border-color: #bae6fd;
        }

        .badge-kategori-alat-tulis {
            background-color: #eef2ff;
            color: #3730a3;
            border-color: #c7d2fe;
        }

        .badge-kategori-elektronik {
            background-color: #f0fdfa;
            color: #115e59;
            border-color: #99f6e4;
        }

        .badge-kategori-lainnya {
            background-color: #f1f5f9;
            color: #334155;
            border-color: #cbd5e1;
        }

        .form-container {
            max-width: 760px;
        }

        .form-label {
            font-weight: 600;
            font-size: 0.875rem;
            color: var(--toko-ink);
            margin-bottom: 0.4rem;
        }

        .form-control,
        .form-select {
            border-color: var(--toko-border-strong);
            border-radius: 8px;
            padding: 0.55rem 0.85rem;
            font-size: 0.94rem;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--toko-accent);
            box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.14);
        }

        .input-group-text {
            background-color: #f9fafb;
            border-color: var(--toko-border-strong);
            color: var(--toko-ink-secondary);
            font-weight: 600;
            border-radius: 8px 0 0 8px;
        }

        .alert-toko-success {
            background-color: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
            border-radius: 10px;
        }
    </style>
</head>
<body class="min-vh-100 d-flex flex-column">

    <nav class="navbar navbar-expand-lg app-navbar sticky-top">
        <div class="container py-1">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold text-dark" href="{{ route('products.index') }}">
                <span class="brand-mark">
                    <i class="bi bi-shop"></i>
                </span>
                <span>Aplikasi Toko</span>
            </a>

            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#menuUtama" aria-controls="menuUtama" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menuUtama">
                <ul class="navbar-nav ms-lg-3 me-auto gap-1 mt-2 mt-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('products.index', 'home') ? 'active' : '' }}" href="{{ route('products.index') }}">
                            <i class="bi bi-box-seam me-1"></i>Daftar Produk
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('products.create') ? 'active' : '' }}" href="{{ route('products.create') }}">
                            <i class="bi bi-plus-circle me-1"></i>Tambah Produk
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    @if (session('success'))
        <div class="container mt-3">
            <div class="alert alert-toko-success alert-dismissible fade show d-flex align-items-center gap-2 mb-0 py-2 px-3" role="alert">
                <i class="bi bi-check-circle-fill fs-5"></i>
                <div class="fw-medium">{{ session('success') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        </div>
    @endif

    <main class="container py-4 flex-grow-1">
        @yield('content')
    </main>

    <footer class="bg-white border-top py-3 mt-auto">
        <div class="container d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
            <small class="text-muted">&copy; 2026 SMK Bina Mandiri Multimedia</small>
            <small class="text-muted">Sistem Manajemen Inventori Toko</small>
        </div>
    </footer>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
