@php
    $type = $type ?? 'sidebar';
    $params = $params ?? [];
@endphp

@switch($type)

    {{-- ================= SIDEBAR ================= --}}
    @case('sidebar')
        <aside class="veny-sidebar text-white p-0">
            <div class="veny-logo">
                <h5><span>Veny Toys</span></h5>
            </div>

            <ul class="nav flex-column">

                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}"
                       class="veny-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2 veny-nav-icon"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.kategori.index') }}"
                       class="veny-nav-link {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}">
                        <i class="bi bi-tags veny-nav-icon"></i>
                        <span>Kategori Boneka</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.products.index') }}"
                       class="veny-nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                        <i class="bi bi-box-seam veny-nav-icon"></i>
                        <span>Produk</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.bahan.index') }}"
                       class="veny-nav-link {{ request()->routeIs('admin.bahan.*') ? 'active' : '' }}">
                        <i class="bi bi-box veny-nav-icon"></i>
                        <span>Bahan</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('admin.agenda.index') }}"
                       class="veny-nav-link {{ request()->routeIs('admin.agenda.*') ? 'active' : '' }}">
                        <i class="bi bi-calendar-event veny-nav-icon"></i>
                        <span>Agenda Edukasi</span>
                    </a>
                </li>

                {{-- Extra dynamic links --}}
                @isset($params['extra_links'])
                    @foreach($params['extra_links'] as $link)
                        <li class="nav-item">
                            <a href="{{ $link['url'] ?? '#' }}"
                               class="veny-nav-link {{ request()->routeIs($link['active'] ?? '') ? 'active' : '' }}">
                                <i class="bi {{ $link['icon'] ?? 'bi-link' }} veny-nav-icon"></i>
                                <span>{{ $link['text'] ?? 'Menu' }}</span>
                            </a>
                        </li>
                    @endforeach
                @endisset

            </ul>

            <div class="veny-footer-decoration mt-auto p-3">
                <small>Veny Toys Admin &copy; {{ date('Y') }}</small>
            </div>
        </aside>
    @break


    {{-- ================= TOPBAR ================= --}}
    @case('topbar')
        <header class="veny-topbar d-flex justify-content-between align-items-center px-4 py-3">
            <h6 class="veny-page-title mb-0">
                {{ $params['title'] ?? 'Dashboard' }}
            </h6>

            <div class="veny-admin-badge">
                <i class="bi bi-person-circle me-1"></i>
                <span>{{ $params['badge_text'] ?? 'Admin Panel' }}</span>
            </div>
        </header>
    @break


    {{-- ================= DELETE MODAL ================= --}}
    @case('delete-modal')
        <div class="modal fade" id="deleteModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content veny-modal-content">
                    <form method="POST" id="deleteForm">
                        @csrf
                        @method('DELETE')

                        <div class="modal-header veny-modal-header">
                            <h5 class="modal-title">
                                <i class="bi bi-exclamation-triangle me-2"></i>
                                {{ $params['modal_title'] ?? 'Konfirmasi Hapus' }}
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body p-4 text-center">
                            <i class="bi bi-trash3 text-danger fs-1 mb-3"></i>
                            <p id="deleteText" class="fs-5">
                                {{ $params['default_text'] ?? 'Yakin ingin menghapus data ini?' }}
                            </p>
                            <small class="text-muted">
                                {{ $params['warning_text'] ?? 'Data yang dihapus tidak dapat dikembalikan.' }}
                            </small>
                        </div>

                        <div class="modal-footer border-0">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                Batal
                            </button>
                            <button type="submit" class="veny-btn-danger">
                                Hapus
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @break


    {{-- ================= DEFAULT ================= --}}
    @default
        <div class="alert alert-warning">
            Component type "{{ $type }}" tidak dikenali.
        </div>

@endswitch
