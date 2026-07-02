<aside class="app-sidebar app-barsamping kotak-putih" data-bs-theme="dark">
  <div class="sidebar-brand kotak-putih" style="border-bottom: none !important;">
    <a href="{{ route('LandingPage') }}" class="brand-link">
      <span class="brand-text teks-tebal teks-biru">PRELOVED</span>
      </a>
    </div>
  <div class="sidebar-wrapper d-flex flex-column justify-content-between" style="height: calc(100vh - 50px) !important;">
    
    <nav class="mt-2">
      <ul
        class="nav sidebar-menu flex-column"
        data-lte-toggle="treeview"
        role="navigation"
        aria-label="Main navigation"
        data-accordion="false"
        id="navigation"
      >
        <li class="nav-item teks-biru">
          <a href="{{ route('main') }}" class="nav-link">
            <p class="teks-biru teks-sedang">Dashboard</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="./docs/introduction.html" class="nav-link">
            <p class="teks-biru teks-sedang">Verifikasi Barang</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="./docs/introduction.html" class="nav-link">
            <p class="teks-biru teks-sedang">Data Pengguna</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="#" class="nav-link">
            <p class="teks-biru teks-sedang">
              Manajemen Produk
              <i class="nav-arrow bi bi-chevron-right"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="{{route('produk.index')}}" class="nav-link">
                <i class="nav-icon bi bi-circle teks-biru"></i>
                <p class="teks-biru teks-sedang">Semua Produk</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="{{route('kategori.index')}}" class="nav-link">
                <i class="nav-icon bi bi-circle teks-biru"></i>
                <p class="teks-biru teks-sedang">Kategori Produk</p>
              </a>
            </li>
          </ul>
        </li>
        <li class="nav-item">
          <a href="#" class="nav-link">
            <p class="teks-biru teks-sedang">
              Manajemen Transaksi
              <i class="nav-arrow bi bi-chevron-right"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="./widgets/small-box.html" class="nav-link">
                <i class="nav-icon bi bi-circle teks-biru"></i>
                <p class="teks-biru teks-sedang">Pesanan Masuk</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="{{route('riwayat.index')}}" class="nav-link">
                <i class="nav-icon bi bi-circle teks-biru"></i>
                <p class="teks-biru teks-sedang">Riwayat Penjualan</p>
              </a>
            </li>
          </ul>
        </li>
      </ul>
    </nav>

    <div class="kotak-abu-pastel d-flex align-items-center justify-content-between" 
         style="
            position: absolute !important;
            bottom: 15px !important;
            left: 15px !important;
            right: 15px !important;
            border-radius: 12px !important;
            padding: 1rem !important;
            z-index: 999 !important;
         ">
      <div class="d-flex align-items-center">
        <div class="bg-dark rounded-circle d-flex align-items-center justify-content-center teks-putih teks-tebal" style="width: 35px; height: 35px; font-size: 0.8rem;">
          {{ strtoupper(substr(Auth::user()->name ?? 'AD', 0, 2)) }}
        </div>
        <div class="ms-2">
          <span class="d-block small teks-tebal teks-gelap" style="line-height: 1.2;">{{ Auth::user()->name ?? 'Admin Preloved Space' }}</span>
          <span class="teks-hitam " style="font-size: 0.7rem;">Super Admin</span>
        </div>
      </div>
      <a href="#" class="teks-gelap" title="Keluar"><i class="bi bi-box-arrow-right fs-5"></i></a>
    </div>

  </div>
  </aside>