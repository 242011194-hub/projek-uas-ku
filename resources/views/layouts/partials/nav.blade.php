<nav class="app-header navbar navbar-expand kotak-putih mb-4 shadow-sm">
  <div class="container-fluid">
    <ul class="navbar-nav align-items-center">
      <li class="nav-item">
        <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
          <i class="bi bi-list fs-5"></i>
        </a>
      </li>
      <li class="nav-item d-none d-md-block ms-2">
        <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3">
          <i class="bi bi-circle-fill me-1 small"></i> Sistem Monitor Aktif
        </span>
      </li>
    </ul>

    <ul class="navbar-nav ms-auto align-items-center">
      
      <li class="nav-item">
        <a class="nav-link" data-widget="navbar-search" href="#" role="button" title="Cari data...">
          <i class="bi bi-search"></i>
        </a>
      </li>

      <li class="nav-item dropdown">
        <a class="nav-link" data-bs-toggle="dropdown" href="#" title="Pesan Masuk">
          <i class="bi bi-chat-left-text"></i>
          <span class="navbar-badge badge text-bg-danger">3</span>
        </a>
        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
          <span class="dropdown-item dropdown-header fw-bold">3 Pesan Belum Dibaca</span>
          <div class="dropdown-divider"></div>
          
          <a href="#" class="dropdown-item">
            <div class="d-flex align-items-center">
              <div class="flex-grow-1">
                <h3 class="dropdown-item-title fw-bold fs-7">
                  Rian (Seller)
                  <span class="float-end text-muted fs-8">10 mnt lalu</span>
                </h3>
                <p class="fs-7 text-truncate mb-0">"Kapan sepatu preloved saya diverifikasi ya?"</p>
              </div>
            </div>
          </a>
          
          <div class="dropdown-divider"></div>
          <a href="#" class="dropdown-item">
            <div class="d-flex align-items-center">
              <div class="flex-grow-1">
                <h3 class="dropdown-item-title fw-bold fs-7">
                  Siti (Buyer)
                  <span class="float-end text-muted fs-8">1 jam lalu</span>
                </h3>
                <p class="fs-7 text-truncate mb-0">"Resi pengiriman baju rajut tidak valid..."</p>
              </div>
            </div>
          </a>
          
          <div class="dropdown-divider"></div>
          <a href="#" class="dropdown-item dropdown-footer text-primary">Lihat Semua Chat</a>
        </div>
      </li>

      <li class="nav-item dropdown">
        <a class="nav-link" data-bs-toggle="dropdown" href="#" title="Notifikasi Sistem">
          <i class="bi bi-bell"></i>
          <span class="navbar-badge badge text-bg-danger">5</span>
        </a>
        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
          <span class="dropdown-item dropdown-header fw-bold">5 Pemberitahuan Baru</span>
          <div class="dropdown-divider"></div>
          
          <a href="#" class="dropdown-item fs-7">
            <i class="bi bi-box-seam text-primary me-2"></i> 3 Barang Baru Menunggu Verifikasi
            <span class="float-end text-secondary fs-8">Just now</span>
          </a>
          
          <div class="dropdown-divider"></div>
          
          <a href="#" class="dropdown-item fs-7">
            <i class="bi bi-cash-coin text-success me-2"></i> 2 Transaksi Baru Perlu Diproses
            <span class="float-end text-secondary fs-8">2 jam lalu</span>
          </a>
          
          <div class="dropdown-divider"></div>
          <a href="#" class="dropdown-item dropdown-footer text-primary">Lihat Semua Notifikasi</a>
        </div>
      </li>

      <li class="nav-item dropdown user-menu">
        <a href="#" class="nav-link dropdown-toggle d-flex align-items-center" data-bs-toggle="dropdown">
          <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 32px; height: 32px; font-weight: bold; font-size: 0.85rem;">
            {{ strtoupper(substr(Auth::user()->name ?? 'AD', 0, 2)) }}
          </div>
          <span class="d-none d-md-inline ms-2 fw-medium">{{ Auth::user()->name ?? 'Admin Preloved' }}</span>
        </a>
        <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
          <li class="user-header bg-light d-flex flex-column align-items-center justify-content-center">
            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center shadow mb-2" style="width: 60px; height: 60px; font-weight: bold; font-size: 1.5rem;">
              {{ strtoupper(substr(Auth::user()->name ?? 'AD', 0, 2)) }}
            </div>
            <p class="text-dark m-0 fw-bold">{{ Auth::user()->name ?? 'Admin Preloved Space' }}</p>
            <small class="text-muted">Hak Akses: Super Admin</small>
          </li>
          <li class="user-footer border-top p-3">
            <a href="#" class="btn btn-sm btn-outline-secondary px-3">Profil</a>
            
            <form action="{{ route('logout') }}" method="POST" class="d-inline float-end">
                @csrf
                <button type="submit" class="btn btn-sm btn-danger px-3">Keluar</button>
            </form>
          </li>
        </ul>
      </li>
    </ul>
  </div>
</nav>