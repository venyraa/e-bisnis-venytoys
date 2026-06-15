<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') - Veny Toys</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --sidebar-w: 220px;
            --pink-light:  #FBEAF0;
            --pink-mid:    #F4C0D1;
            --pink-main:   #D4537E;
            --pink-dark:   #72243E;
            --pink-deeper: #993556;
            --mint-light:  #E1F5EE;
            --mint-mid:    #9FE1CB;
            --mint-dark:   #085041;
            --amber-light: #FAEEDA;
            --amber-dark:  #633806;
            --red-light:   #FCEBEB;
            --red-dark:    #791F1F;
            --gray-light:  #F1EFE8;
            --bg-page:     #fdf6fa;
            --border-c:    #e8d8ee;
            --text-main:   #2C2C2A;
            --text-muted:  #888780;
        }

        *, *::before, *::after { box-sizing: border-box; }
        html, body { min-height: 100%; }

        body {
            margin: 0;
            font-family: 'Segoe UI', system-ui, sans-serif;
            background: var(--bg-page);
            color: var(--text-main);
            overflow-x: hidden;
        }

        /* ── SIDEBAR ── */
        .sidebar {
            position: fixed; top: 0; left: 0;
            width: var(--sidebar-w); min-width: var(--sidebar-w);
            height: 100vh;
            background: var(--pink-light);
            border-right: 1px solid var(--border-c);
            display: flex; flex-direction: column;
            z-index: 1000; overflow-y: auto;
        }
        .sb-brand {
            display: flex; align-items: center; gap: 10px;
            padding: 18px 16px 14px;
            border-bottom: 1px solid var(--border-c);
        }
        .sb-logo {
            width: 36px; height: 36px;
            background: var(--pink-main); border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px; flex-shrink: 0;
        }
        .sb-name { font-size: 14px; font-weight: 700; color: var(--pink-dark); }
        .sb-sub  { font-size: 10px; color: var(--pink-deeper); margin-top: 1px; }

        .nav-section { padding: 14px 10px 0; }
        .nav-label {
            font-size: 9px; font-weight: 700;
            letter-spacing: .1em; text-transform: uppercase;
            color: var(--pink-main);
            padding: 0 6px; margin-bottom: 6px;
        }
        .nav-link-item {
            display: flex; align-items: center; gap: 9px;
            padding: 9px 10px; border-radius: 8px;
            font-size: 13px; color: var(--pink-dark);
            text-decoration: none; margin-bottom: 2px;
            transition: background .12s;
        }
        .nav-link-item i { font-size: 15px; width: 18px; text-align: center; }
        .nav-link-item:hover { background: var(--pink-mid); color: var(--pink-dark); }
        .nav-link-item.active { background: var(--pink-main); color: #fff; }

        .sb-footer {
            margin-top: auto; padding: 10px;
            border-top: 1px solid var(--border-c);
        }
        .user-pill {
            display: flex; align-items: center; gap: 9px;
            padding: 9px 10px; border-radius: 8px; cursor: pointer;
            transition: background .12s;
        }
        .user-pill:hover { background: var(--pink-mid); }
        .user-avatar {
            width: 32px; height: 32px; border-radius: 50%;
            background: var(--pink-main);
            display: flex; align-items: center; justify-content: center;
            font-size: 12px; font-weight: 700; color: #fff; flex-shrink: 0;
        }
        .user-name { font-size: 13px; font-weight: 600; color: var(--pink-dark); }
        .user-role { font-size: 10px; color: var(--pink-deeper); }

        /* ── MAIN ── */
        .main-wrapper {
            margin-left: var(--sidebar-w);
            min-height: 100vh;
            display: flex; flex-direction: column;
        }

        /* ── TOPBAR ── */
        .topbar {
            position: sticky; top: 0; z-index: 900;
            height: 52px; background: #fff;
            border-bottom: 1px solid var(--border-c);
            display: flex; align-items: center;
            justify-content: space-between;
            padding: 0 24px;
        }
        .topbar-title { font-size: 15px; font-weight: 700; color: var(--pink-dark); }
        .hello-chip {
            display: flex; align-items: center; gap: 7px;
            background: var(--pink-light); border: 1px solid var(--pink-mid);
            border-radius: 20px; padding: 5px 14px;
            font-size: 12px; font-weight: 600; color: var(--pink-dark);
        }
        .hello-chip .dot {
            width: 8px; height: 8px;
            background: var(--pink-main); border-radius: 50%;
        }
        .icon-btn {
            width: 34px; height: 34px;
            border: 1px solid var(--border-c); border-radius: 8px;
            background: transparent; color: var(--pink-dark);
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; transition: background .1s;
        }
        .icon-btn:hover { background: var(--pink-light); }

        /* ── CONTENT ── */
        .page-content { padding: 24px; flex: 1; }

        @media (max-width: 992px) {
            .sidebar {
                position: relative;
                width: 100%; min-width: auto;
                height: auto;
                border-right: none;
                border-bottom: 1px solid var(--border-c);
            }
            .main-wrapper { margin-left: 0; }
            .topbar { position: relative; padding: 0 18px; }
            .page-content { padding: 18px; }
            .nav-section { padding: 12px 12px 0; }
            .nav-link-item { padding: 11px 14px; }
            .hello-chip { padding: 5px 12px; }
            .sb-footer { padding: 14px; }
        }

        /* ── SHARED COMPONENTS ── */
        .vt-card {
            background: #fff; border: 1px solid var(--border-c);
            border-radius: 12px; overflow: hidden; margin-bottom: 20px;
        }
        .vt-card-header {
            padding: 12px 18px;
            font-size: 12px; font-weight: 700;
            letter-spacing: .05em; text-transform: uppercase;
            background: var(--pink-light); color: var(--pink-deeper);
            border-bottom: 1px solid var(--border-c);
        }
        .vt-card-header.danger {
            background: var(--red-light); color: var(--red-dark);
            border-color: #F7C1C1;
        }
        .vt-card-body { padding: 18px; }

        .btn-vt-primary {
            background: var(--pink-main); color: #fff;
            border: none; border-radius: 8px;
            padding: 8px 18px; font-size: 13px; font-weight: 600;
            cursor: pointer; text-decoration: none;
            display: inline-flex; align-items: center; gap: 5px;
        }
        .btn-vt-primary:hover { background: var(--pink-deeper); color: #fff; }

        .btn-vt-edit {
            background: var(--amber-light); color: var(--amber-dark);
            border: none; border-radius: 6px;
            padding: 5px 12px; font-size: 12px; font-weight: 600;
            cursor: pointer; text-decoration: none;
            display: inline-flex; align-items: center; gap: 4px;
        }
        .btn-vt-edit:hover { background: #FAC775; color: var(--amber-dark); }

        .btn-vt-off {
            background: var(--gray-light); color: #444441;
            border: none; border-radius: 6px;
            padding: 5px 12px; font-size: 12px; font-weight: 600;
            cursor: pointer; width: 100%;
        }
        .btn-vt-restore {
            background: var(--mint-light); color: var(--mint-dark);
            border: none; border-radius: 6px;
            padding: 5px 12px; font-size: 12px; font-weight: 600;
            cursor: pointer; width: 100%;
        }
        .btn-vt-danger {
            background: var(--red-light); color: var(--red-dark);
            border: none; border-radius: 6px;
            padding: 5px 12px; font-size: 12px; font-weight: 600;
            cursor: pointer; width: auto;
        }

        .vt-alert-success {
            background: var(--mint-light); border: 1px solid var(--mint-mid);
            border-radius: 8px; padding: 10px 16px;
            font-size: 13px; color: var(--mint-dark);
            margin-bottom: 16px;
            display: flex; align-items: center; gap: 8px;
        }

        .vt-table { width: 100%; border-collapse: collapse; font-size: 13px; }
        .vt-table thead th {
            background: var(--pink-light); color: var(--pink-deeper);
            font-weight: 700; font-size: 11px;
            text-transform: uppercase; letter-spacing: .05em;
            padding: 10px 14px; border-bottom: 1px solid var(--border-c);
            text-align: left;
        }
        .vt-table tbody td {
            padding: 10px 14px; border-bottom: 1px solid #f5edf8;
            color: var(--text-main); vertical-align: middle;
        }
        .vt-table tbody tr:last-child td { border-bottom: none; }
        .vt-table tbody tr:hover td { background: #fdf0f6; }

        /* stat cards untuk dashboard */
        .stat-card {
            background: #fff; border: 1px solid var(--border-c);
            border-radius: 12px; padding: 18px 20px;
        }
        .stat-label {
            font-size: 11px; text-transform: uppercase;
            letter-spacing: .05em; color: var(--text-muted); margin-bottom: 6px;
        }
        .stat-value { font-size: 28px; font-weight: 700; color: var(--pink-dark); line-height: 1; }
        .stat-sub   { font-size: 11px; color: var(--text-muted); margin-top: 4px; }
    </style>
    @stack('styles')
</head>
<body>

{{-- SIDEBAR --}}
<aside class="sidebar">
    <div class="sb-brand">
        <div class="sb-logo">🧸</div>
        <div>
            <div class="sb-name">Veny Toys</div>
            <div class="sb-sub">Admin Panel</div>
        </div>
    </div>

    <div class="nav-section">
        <div class="nav-label">Menu Utama</div>
        <a href="{{ route('admin.dashboard') }}"
           class="nav-link-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2"></i> Dashboard
        </a>
        <a href="{{ route('admin.products.index') }}"
           class="nav-link-item {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
            <i class="bi bi-box-seam"></i> Produk
        </a>
    </div>  

    <div class="nav-section" style="margin-top:8px;">
        <div class="nav-label">Katalog</div>
        <a href="{{ route('admin.kategori.index') }}"
           class="nav-link-item {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}">
            <i class="bi bi-tag"></i> Kategori
        </a>
        <a href="{{ route('admin.bahan.index') }}"
           class="nav-link-item {{ request()->routeIs('admin.bahan.*') ? 'active' : '' }}">
            <i class="bi bi-layers"></i> Bahan
        </a>
                <a href="{{ route('admin.agenda.index') }}"
           class="nav-link-item {{ request()->routeIs('admin.agenda.*') ? 'active' : '' }}">
            <i class="bi bi-layers"></i> Edukasi & Kunjungan
        </a>
    </div>

    <div class="sb-footer">
        <div class="user-pill">
            <div class="user-avatar">
                {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 2)) }}
            </div>
            <div>
                <div class="user-name">{{ Auth::user()->name ?? 'Admin' }}</div>
                <div class="user-role">Super Admin</div>
            </div>
        </div>
    </div>
</aside>

{{-- MAIN --}}
<div class="main-wrapper">

    <header class="topbar">
        <span class="topbar-title">@yield('title')</span>
        <div class="d-flex align-items-center gap-2">
            <div class="hello-chip">
                <div class="dot"></div>
                Halo, {{ Auth::user()->name ?? 'Admin' }}!
            </div>
            <a href="/admin/login" class="icon-btn" title="Logout">
    <i class="bi bi-box-arrow-right" style="font-size:15px;"></i>
        </a>
        </div>
    </header>

    {{-- INI YANG PENTING - JANGAN SAMPAI HILANG --}}
    <main class="page-content">

        @if(session('success'))
            <div class="vt-alert-success">
                <i class="bi bi-check-circle-fill"></i>
                {{ session('success') }}
            </div>
        @endif

        @yield('content')

    </main>

</div>

@include('admin.components.admin-ui', ['type' => 'delete-modal'])
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>