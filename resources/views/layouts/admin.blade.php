<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel - RS Harapan Sehat')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f8fb;
            color: #1e293b;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .admin-topbar {
            background-color: #0d6efd;
            color: #ffffff;
            min-height: 58px;
        }
        .admin-wrapper {
            display: flex;
            flex: 1;
        }
        .admin-sidebar {
            width: 240px;
            flex-shrink: 0;
            background-color: #1e293b;
            color: #cbd5e1;
            padding: 1.25rem 0.75rem;
        }
        .sidebar-label {
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            color: #94a3b8;
            padding: 0 0.75rem;
            margin-bottom: 0.5rem;
            text-transform: uppercase;
        }
        .admin-sidebar .nav-link {
            color: #e2e8f0;
            border-radius: 8px;
            padding: 0.6rem 0.85rem;
            font-weight: 500;
            margin-bottom: 0.25rem;
        }
        .admin-sidebar .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.08);
            color: #ffffff;
        }
        .admin-sidebar .nav-link.active {
            background-color: #0d6efd;
            color: #ffffff;
        }
        .admin-content {
            flex: 1;
            padding: 1.75rem;
        }
        .admin-footer {
            background-color: #ffffff;
            border-top: 1px solid #e2e8f0;
            padding: 0.9rem 1.75rem;
            font-size: 0.85rem;
            color: #64748b;
        }
        .thumb-img {
            width: 52px;
            height: 52px;
            object-fit: cover;
            border-radius: 8px;
        }
        svg {
            max-width: 24px;
            max-height: 24px;
        }
        @media (max-width: 767.98px) {
            .admin-wrapper {
                flex-direction: column;
            }
            .admin-sidebar {
                width: 100%;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
<header class="admin-topbar d-flex align-items-center justify-content-between px-4 shadow-sm">
    <div class="d-flex align-items-center gap-2 fw-bold">
        <span>+ RS Harapan Sehat</span>
        <span class="badge text-bg-light text-primary">Admin</span>
    </div>

    <div class="d-flex align-items-center gap-3">
        <span class="d-none d-sm-inline small text-white-50">{{ auth()->user()->email ?? '' }}</span>
        <form action="{{ route('logout') }}" method="POST" class="d-inline m-0">
            @csrf
            <button type="submit" class="btn btn-sm btn-light text-primary fw-semibold">Logout</button>
        </form>
    </div>
</header>

<div class="admin-wrapper">
    <aside class="admin-sidebar">
        <div class="sidebar-label">Menu Admin</div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                    Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('rekam-medis.*') ? 'active' : '' }}" href="{{ route('rekam-medis.index') }}">
                    Kelola Data Pasien
                </a>
            </li>
        </ul>
    </aside>

    <main class="admin-content">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Periksa kembali inputan Anda:</strong>
                <ul class="mb-0 mt-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>
</div>

<footer class="admin-footer text-center">
    RS Harapan Sehat · Sistem Informasi Rekam Medis Pasien
</footer>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
@stack('scripts')
</body>
</html>