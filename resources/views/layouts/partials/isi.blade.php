@extends('main')

@section('content')
<main class="app-main">
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-sm-6">
                <h2 class="mb-4 fw-bold">Dashboard</h2>
              </div>
              <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                  <li class="breadcrumb-item"><a href="#">Beranda</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
                </ol>
              </div>
            </div>
            <!--end::Row-->
          </div>
          <!--end::Container-->
        </div>
        <div class="app-content">
          <div class="container-fluid">
            <div class="row ">
              <div class="col-12 col-sm-6 col-md-3 mb-4">
                <div class="kotak-biru-utama p-4 d-flex flex-column justify-content-between h-100" style="border-radius: 20px !important;">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="d-flex align-items-center justify-content-center kotak-abu-pastel text-dark" style="width: 45px; height: 45px; border-radius: 50% !important;">
                            <i class="bi bi-gear-fill"></i>
                        </span>
                        <span class="teks-putih"><i class="bi bi-arrow-up-right"></i></span>
                    </div>

                    <div class="mt-2">
                        <span class="text-muted d-block small mb-1 teks-abu-abu">Produk Aktif</span>
                        <h2 class="fw-bold m-0 teks-putih" style="font-size: 2rem;">10%</h2>
                    </div>
                </div>
              </div>
              <div class="col-12 col-sm-6 col-md-3 mb-4">
                <div class="kotak-abu-pastel p-4 d-flex flex-column justify-content-between h-100" style="border-radius: 20px !important;">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="d-flex align-items-center justify-content-center kotak-abu-pastel text-dark" style="width: 45px; height: 45px; border-radius: 50% !important;">
                            <i class="bi bi-hand-thumbs-up-fill fs-5 teks-biru"></i>
                        </span>
                        <span class="teks-biru"><i class="bi bi-arrow-up-right"></i></span>
                    </div>

                    <div class="mt-2">
                        <span class="text-muted d-block small mb-1 teks-abu-abu">Menunggu Persetujuan</span>
                        <h2 class="fw-bold m-0 teks-biru" style="font-size: 2rem;">41,410</h2>
                    </div>
                </div>
              </div>
              <div class="col-12 col-sm-6 col-md-3 mb-4">
                <div class="kotak-abu-pastel p-4 d-flex flex-column justify-content-between h-100" style="border-radius: 20px !important;">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="d-flex align-items-center justify-content-center kotak-abu-pastel text-dark" style="width: 45px; height: 45px; border-radius: 50% !important;">
                            <i class="bi bi-cart-fill fs-5 teks-biru"></i>
                        </span>
                        <span class="teks-biru"><i class="bi bi-arrow-up-right"></i></span>
                    </div>

                    <div class="mt-2">
                        <span class="text-muted d-block small mb-1 teks-abu-abu">Total Transaksi atau Omset Hari Ini</span>
                        <h2 class="fw-bold m-0 teks-biru" style="font-size: 2rem;">760</h2>
                    </div>
                </div>
              </div>
              <div class="col-12 col-sm-6 col-md-3 mb-4">
                <div class="kotak-abu-pastel p-4 d-flex flex-column justify-content-between h-100" style="border-radius: 20px !important;">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="d-flex align-items-center justify-content-center kotak-abu-pastel text-dark" style="width: 45px; height: 45px; border-radius: 50% !important;">
                            <i class="bi bi-people-fill fs-5 teks-biru"></i>
                        </span>
                        <span class="teks-biru"><i class="bi bi-arrow-up-right"></i></span>
                    </div>

                    <div class="mt-2">
                        <span class="text-muted d-block small mb-1 teks-abu-abu">Total Member</span>
                        <h2 class="fw-bold m-0 teks-biru" style="font-size: 2rem;">2,000</h2>
                    </div>
                </div>
              </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card mb-4 kotak-putih kartu-rekap-modern">
                    
                    <div class="card-header d-flex align-items-center pt-3 px-3 bg-transparent border-0">
                      <h5 class="card-title mb-0 teks-tebal teks-gelap me-auto" style="font-size: 1.25rem;">Laporan Rekap Bulanan</h5>

                      <div class="card-tools d-flex align-items-center gap-1 ms-auto">
                        
                        <button type="button" class="btn btn-tool p-1 text-secondary" data-lte-toggle="card-collapse">
                          <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                          <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                        </button>
                        
                        <div class="btn-group">
                          <button type="button" class="btn btn-tool p-1 text-secondary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-wrench"></i>
                          </button>
                          <div class="dropdown-menu dropdown-menu-end" role="menu">
                            <a href="#" class="dropdown-item">Aksi</a>
                            <a href="#" class="dropdown-item">Aksi Lainnya</a>
                            <div class="dropdown-divider"></div>
                            <a href="#" class="dropdown-item">Tautan Terpisah</a>
                          </div>
                        </div>
                        
                        <button type="button" class="btn btn-tool p-1 text-secondary" data-lte-toggle="card-remove">
                          <i class="bi bi-x-lg"></i>
                        </button>
                        
                      </div>
                    </div>

                    <div class="card-body px-3">
                        <div class="row align-items-center">
                        
                        <div class="col-md-8">
                            <p class="text-start mb-4 teks-sedang teks-abu-abu">
                            Periode Penjualan: <span class="teks-gelap">1 Januari 2026 – 31 Mei 2026</span>
                            </p>
                            <div id="sales-chart"></div>
                        </div>

                        <div class="col-md-4 ps-md-4">
                            <p class="text-start mb-4 teks-tebal teks-gelap" style="font-size: 1rem;">
                            Target Operasional Bulanan
                            </p>

                            <div class="progress-group mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="teks-sedang teks-gelap fs-7">Produk Lolos Verifikasi</span>
                                <span class="teks-abu-abu fs-7"><b class="teks-gelap">160</b>/200</span>
                            </div>
                            <div class="progress">
                                <div class="progress-bar" style="width: 80%; background-color: #263A99 !important;"></div>
                            </div>
                            </div>

                            <div class="progress-group mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="teks-sedang teks-gelap fs-7">Transaksi Selesai</span>
                                <span class="teks-abu-abu fs-7"><b class="teks-gelap">310</b>/400</span>
                            </div>
                            <div class="progress">
                                <div class="progress-bar" style="width: 75%; background-color: #97B4DE !important;"></div>
                            </div>
                            </div>

                            <div class="progress-group mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="teks-sedang teks-gelap fs-7">Pengajuan Dana Seller</span>
                                <span class="teks-abu-abu fs-7"><b class="teks-gelap">480</b>/800</span>
                            </div>
                            <div class="progress">
                                <div class="progress-bar" style="width: 60%; background-color: #8c857e !important;"></div>
                            </div>
                            </div>

                            <div class="progress-group mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="teks-sedang teks-gelap fs-7">Komplain / Retur Barang</span>
                                <span class="teks-abu-abu fs-7"><b class="teks-gelap">250</b>/500</span>
                            </div>
                            <div class="progress">
                                <div class="progress-bar" style="width: 50%; background-color: #2A2829 !important;"></div>
                            </div>
                            </div>

                        </div>
                        </div>
                    </div>

                    <div class="card-footer pb-3 px-3">
                        <div class="row text-center border-top pt-3" style="border-color: #F0EBE5 !important;">
                        
                        <div class="col-md-3 col-6 border-end" style="border-color: #F0EBE5 !important;">
                            <div class="text-success small fw-bold">
                            <i class="bi bi-caret-up-fill"></i> 17%
                            </div>
                            <h4 class="teks-tebal teks-gelap mb-0 mt-1" style="font-size: 1.3rem;">Rp 543.210.000</h4>
                            <span class="text-uppercase teks-tipis teks-abu-abu label-statis">Total Omset Toko</span>
                        </div>

                        <div class="col-md-3 col-6 border-end" style="border-color: #F0EBE5 !important;">
                            <div class="text-info small fw-bold">
                            <i class="bi bi-caret-left-fill"></i> 0%
                            </div>
                            <h4 class="teks-tebal teks-gelap mb-0 mt-1" style="font-size: 1.3rem;">Rp 488.890.000</h4>
                            <span class="text-uppercase teks-tipis teks-abu-abu label-statis">Pendapatan Seller</span>
                        </div>

                        <div class="col-md-3 col-6 border-end" style="border-color: #F0EBE5 !important;">
                            <div class="text-success small fw-bold">
                            <i class="bi bi-caret-up-fill"></i> 20%
                            </div>
                            <h4 class="teks-tebal teks-gelap mb-0 mt-1" style="font-size: 1.3rem;">Rp 54.320.000</h4>
                            <span class="text-uppercase teks-tipis teks-abu-abu label-statis">Komisi Aplikasi</span>
                        </div>

                        <div class="col-md-3 col-6">
                            <div class="text-danger small fw-bold">
                            <i class="bi bi-caret-down-fill"></i> 18%
                            </div>
                            <h4 class="teks-tebal teks-gelap mb-0 mt-1" style="font-size: 1.3rem;">1.200</h4>
                            <span class="text-uppercase teks-tipis teks-abu-abu label-statis">Target Operasional</span>
                        </div>

                        </div>
                    </div>

                    </div>
                </div>
            </div>
            <div class="row">
              <div class="col-md-12 mb-4">
                <div class="card mb-4 kotak-putih kartu-rekap-modern"> 
                  <div class="card bg-transparent border-0">
                    
                    <div class="card-header border-0 pt-3 px-3 d-flex align-items-center">
                      <h3 class="card-title mb-0 teks-tebal teks-gelap me-auto" style="font-size: 1.1rem;">Member Terbaru</h3>

                      <div class="card-tools d-flex align-items-center gap-2 ms-auto">
                        <span class="badge text-bg-danger rounded-pill px-2 lh-base">8 Member Baru</span>
                        <button type="button" class="btn btn-tool p-1" data-lte-toggle="card-collapse">
                          <i data-lte-icon="expand" class="bi bi-plus-lg text-secondary"></i>
                          <i data-lte-icon="collapse" class="bi bi-dash-lg text-secondary"></i>
                        </button>
                        <button type="button" class="btn btn-tool p-1" data-lte-toggle="card-remove">
                          <i class="bi bi-x-lg text-secondary"></i>
                        </button>
                      </div>
                    </div>
                    
                    <div class="card-body p-0 pt-2">
                      <div class="row text-center m-1">
                        
                        <div class="col-3 p-2 mb-3">
                          <div class="bingkai-foto-profil mb-2">
                            <img src="./assets/img/p1.jpeg" alt="User Image" class="foto-profil-fix" />
                          </div>
                          <a class="nama-member teks-sedang text-truncate" href="#">Alexander</a>
                          <span class="status-member teks-tipis teks-abu-abu mt-1">Hari Ini</span>
                        </div>

                        <div class="col-3 p-2 mb-3">
                          <div class="bingkai-foto-profil mb-2">
                            <img src="./assets/img/p2.jpeg" alt="User Image" class="foto-profil-fix" />
                          </div>
                          <a class="nama-member teks-sedang text-truncate" href="#">Norman</a>
                          <span class="status-member teks-tipis teks-abu-abu mt-1">Kemarin</span>
                        </div>

                        <div class="col-3 p-2 mb-3">
                          <div class="bingkai-foto-profil mb-2">
                            <img src="./assets/img/p3.jpeg" alt="User Image" class="foto-profil-fix" />
                          </div>
                          <a class="nama-member teks-sedang text-truncate" href="#">Jane</a>
                          <span class="status-member teks-tipis teks-abu-abu mt-1">12 Jan</span>
                        </div>

                        <div class="col-3 p-2 mb-3">
                          <div class="bingkai-foto-profil mb-2">
                            <img src="./assets/img/p4.jpeg" alt="User Image" class="foto-profil-fix" />
                          </div>
                          <a class="nama-member teks-sedang text-truncate" href="#">John</a>
                          <span class="status-member teks-tipis teks-abu-abu mt-1">12 Jan</span>
                        </div>

                        <div class="col-3 p-2">
                          <div class="bingkai-foto-profil mb-2">
                            <img src="./assets/img/p5.jpeg" alt="User Image" class="foto-profil-fix" />
                          </div>
                          <a class="nama-member teks-sedang text-truncate" href="#">Alexander</a>
                          <span class="status-member teks-tipis teks-abu-abu mt-1">13 Jan</span>
                        </div>

                        <div class="col-3 p-2">
                          <div class="bingkai-foto-profil mb-2">
                            <img src="./assets/img/p6.jpeg" alt="User Image" class="foto-profil-fix" />
                          </div>
                          <a class="nama-member teks-sedang text-truncate" href="#">Sarah</a>
                          <span class="status-member teks-tipis teks-abu-abu mt-1">14 Jan</span>
                        </div>

                        <div class="col-3 p-2">
                          <div class="bingkai-foto-profil mb-2">
                            <img src="./assets/img/p7.jpeg" alt="User Image" class="foto-profil-fix" />
                          </div>
                          <a class="nama-member teks-sedang text-truncate" href="#">Nora</a>
                          <span class="status-member teks-tipis teks-abu-abu mt-1">15 Jan</span>
                        </div>

                        <div class="col-3 p-2">
                          <div class="bingkai-foto-profil mb-2">
                            <img src="./assets/img/p8.jpeg" alt="User Image" class="foto-profil-fix" />
                          </div>
                          <a class="nama-member teks-sedang text-truncate" href="#">Nadia</a>
                          <span class="status-member teks-tipis teks-abu-abu mt-1">15 Jan</span>
                        </div>

                      </div>
                    </div>
                    <div class="card-footer text-center border-0 pb-3">
                      <a href="#" class="btn btn-sm btn-outline-secondary rounded-pill px-3 fs-8 teks-sedang">Lihat Semua Member</a>
                    </div>
                  </div>
                </div>
                <div class="card kotak-putih kartu-rekap-modern kartu-tabel-modern mb-4">
                  <div class="card-header border-0 pt-3 px-3 d-flex align-items-center bg-transparent">
                    <h3 class="card-title mb-0 teks-tebal teks-gelap me-auto" style="font-size: 1.1rem;">Transaksi Terbaru</h3>

                    <div class="card-tools d-flex align-items-center gap-2 ms-auto">
                      <button type="button" class="btn btn-tool p-1" data-lte-toggle="card-collapse">
                        <i data-lte-icon="expand" class="bi bi-plus-lg text-secondary"></i>
                        <i data-lte-icon="collapse" class="bi bi-dash-lg text-secondary"></i>
                      </button>
                      <button type="button" class="btn btn-tool p-1" data-lte-toggle="card-remove">
                        <i class="bi bi-x-lg text-secondary"></i>
                      </button>
                    </div>
                  </div>
  
                  <div class="card-body p-0">
                    <div class="table-responsive">
                      <table class="table tabel-modern m-0">
                        <thead>
                          <tr>
                            <th>Order ID</th>
                            <th>Produk Preloved</th>
                            <th>Status</th>
                            <th>Popularitas</th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr>
                            <td><a href="#" class="link-order">PRV-9842</a></td>
                            <td class="teks-sedang">Jaket Denim Levi's Vintage</td>
                            <td><span class="badge-modern bg-status-shipped">Shipped</span></td>
                            <td><div id="table-sparkline-1"></div></td>
                          </tr>
                          <tr>
                            <td><a href="#" class="link-order">PRV-1848</a></td>
                            <td class="teks-sedang">Kamera Analog Canon AE-1</td>
                            <td><span class="badge-modern bg-status-pending">Pending</span></td>
                            <td><div id="table-sparkline-2"></div></td>
                          </tr>
                          <tr>
                            <td><a href="#" class="link-order">PRV-7429</a></td>
                            <td class="teks-sedang">Sepatu Docmart 1460 Smooth</td>
                            <td><span class="badge-modern bg-status-delivered">Delivered</span></td>
                            <td><div id="table-sparkline-3"></div></td>
                          </tr>
                          <tr>
                            <td><a href="#" class="link-order">PRV-7430</a></td>
                            <td class="teks-sedang">Crewneck Nike Center Logo</td>
                            <td><span class="badge-modern bg-status-processing">Processing</span></td>
                            <td><div id="table-sparkline-4"></div></td>
                          </tr>
                          <tr>
                            <td><a href="#" class="link-order">PRV-1849</a></td>
                            <td class="teks-sedang">Kacamata Rayban Wayfarer</td>
                            <td><span class="badge-modern bg-status-pending">Pending</span></td>
                            <td><div id="table-sparkline-5"></div></td>
                          </tr>
                          <tr>
                            <td><a href="#" class="link-order">PRV-7431</a></td>
                            <td class="teks-sedang">Celana Cargo Baggy Uniqlo</td>
                            <td><span class="badge-modern bg-status-delivered">Delivered</span></td>
                            <td><div id="table-sparkline-6"></div></td>
                          </tr>
                          <tr>
                            <td><a href="#" class="link-order">PRV-9843</a></td>
                            <td class="teks-sedang">Topi Snapback Stussy Original</td>
                            <td><span class="badge-modern bg-status-shipped">Shipped</span></td>
                            <td><div id="table-sparkline-7"></div></td>
                          </tr>
                        </tbody>
                      </table>
                    </div>
                  </div>
  
                  <div class="card-footer border-0 bg-transparent pb-3 pt-2">
  
                    <div class="d-flex justify-content-between align-items-center w-100">
                      
                      <a href="javascript:void(0)" class="btn btn-sm btn-primary rounded-pill px-3 teks-sedang">
                        Tambah Transaksi
                      </a>
                      
                      <a href="javascript:void(0)" class="btn btn-sm btn-outline-secondary rounded-pill px-3 teks-sedang">
                        Lihat Semua Transaksi
                      </a>
                      
                    </div>
                    
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
</main>
@endsection
