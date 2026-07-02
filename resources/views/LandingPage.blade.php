<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <link rel="stylesheet" href="assets/style/style.css">
</head>
<body>
    <header>
        <nav class="navbar navbar-expand-lg bg-white fixed-top border-bottom">
            <div class="container-fluid">
                <a class="navbar-brand" href="#">SECONDHAND</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
                    aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item ">
                            <a class="nav-link active" aria-current="page" href="index.html">Beranda</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="toko.html">Toko</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                                aria-expanded="false">
                                Produk
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="baju.html">Baju</a></li>
                                <li><a class="dropdown-item" href="#">Celana</a></li>
                                <li><a class="dropdown-item" href="#">Topi</a></li>
                                <li><a class="dropdown-item" href="#">Vest</a></li>
                                <li><a class="dropdown-item" href="#">Sabuk</a></li>
                                <li><a class="dropdown-item" href="#">Tas</a></li>
                                <li><a class="dropdown-item" href="#">Sepatu</a></li>
                                <li><a class="dropdown-item" href="#">Baju</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item" href="#">Aksesoris</a></li>
                            </ul>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Hiburan
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="buku.html">Buku</a></li>
                                <li><a class="dropdown-item" href="#">Musik</a></li>
                            </ul>
                        </li>
                    </ul>
                    <form class="d-flex m-1" role="search">
                        <input class="form-control me-2 form_search" type="search" placeholder="Search" aria-label="Search" />
                        <button class="btn btn-outline-dark button_search" type="submit"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                            <path fill="currentColor"
                                d="m19.6 21l-6.3-6.3q-.75.6-1.725.95T9.5 16q-2.725 0-4.612-1.888T3 9.5t1.888-4.612T9.5 3t4.613 1.888T16 9.5q0 1.1-.35 2.075T14.7 13.3l6.3 6.3zM9.5 14q1.875 0 3.188-1.312T14 9.5t-1.312-3.187T9.5 5T6.313 6.313T5 9.5t1.313 3.188T9.5 14" />
                        </svg></button>
                    </form>
                    <div>
                        <a href="login.html#form" class="btn btn-outline-dark button_search" type="submit">
                            Login
                        </a>
                        <a href="daftar.html#form" class="btn btn-outline-dark button_search" type="submit">Daftar
                        </a>
                    </div>
                </div>
            </div>
        </nav>
    </header>
    <div aria-label="breadcrumb" style="padding-top: 80px;">
        <ol class="breadcrumb page-container">
            <li class="breadcrumb-item"><a href="#">Beranda</a></li>
        </ol>
    </div>
    <div class="page-container">
        <section>
        <div id="carouselExample" class="carousel slide mt" data-bs-ride="carousel">
            <div class="carousel-inner ">
                <div class="carousel-item active ">
                    <div class="card text-bg-dark">
                        <img src="assets/img/Slider/s3.png" class="card-img" alt="...">
                    </div>
                </div>
                <div class="carousel-item">
                    <div class="card text-bg-dark">
                        <img src="assets/img/Slider/s2.png" class="card-img" alt="...">
                        <div class="card-img-overlay p-5">
                        </div>
                    </div>
                </div>
            </div>
        
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>
        
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
        </div>
        </section><br><br><br><br>
        <section id="hot_items">
            <h4 class="mb-4 d-flex align-items-center gap-2">
                <a href="hotitems.html" class="text-decoration-none text-black">
                    Hot Items
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                        <path fill="currentColor" d="M12.172 12L9.343 9.173l1.415-1.414L15 12l-4.242 4.242l-1.415-1.414z" />
                    </svg>
                </a>
            </h4>

            <div class="row row-cols-1 row-cols-md-5 g-4">
                <div class="col">
                    <a href="produk.html" class="card text-decoration-none">
                        <img src="assets/img/j1.jpeg" class="card-img-top" alt="...">
                        <div class="card-body">
                            <h6 class="card-title">Rp.150.000</h6>
                            <p class="card-text">Summer</p>
                        </div>
                    </a>
                </div>
                <div class="col">
                    <div class="card">
                        <img src="assets/img/j2.jpeg" class="card-img-top" alt="...">
                        <div class="card-body">
                            <h6 class="card-title">Rp.150.000</h6>
                            <p class="card-text">Summer</p>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card">
                        <img src="assets/img/j3.jpeg" class="card-img-top" alt="...">
                        <div class="card-body">
                            <h6 class="card-title">Rp.150.000</h6>
                            <p class="card-text">Summer</p>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card">
                        <img src="assets/img/c1.jpeg" class="card-img-top" alt="...">
                        <div class="card-body">
                            <h6 class="card-title">Rp.150.000</h6>
                            <p class="card-text">Summer</p>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card">
                        <img src="assets/img/c2.jpeg" class="card-img-top" alt="...">
                        <div class="card-body">
                            <h6 class="card-title">Rp.150.000</h6>
                            <p class="card-text">Summer</p>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card">
                        <img src="assets/img/kaos/k10.jpeg" class="card-img-top" alt="...">
                        <div class="card-body">
                            <h6 class="card-title">Rp.150.000</h6>
                            <p class="card-text">Summer</p>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card">
                        <img src="assets/img/t1.jpeg" class="card-img-top" alt="...">
                        <div class="card-body">
                            <h6 class="card-title">Rp.150.000</h6>
                            <p class="card-text">Summer</p>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card">
                        <img src="assets/img/t2.jpeg" class="card-img-top" alt="...">
                        <div class="card-body">
                            <h6 class="card-title">Rp.150.000</h6>
                            <p class="card-text">Summer</p>
                        </div>
                    </div>
                </div>
            </div>
        </section><br><br><br><br>
        <section id="rekomendasi_seller" class="py-4 position-relative">
            <h4 class="mb-4 d-flex align-items-center gap-2">
                <a href="toko.html" class="text-decoration-none text-black">
                    Rekomendasi Seller
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                        <path fill="currentColor" d="M12.172 12L9.343 9.173l1.415-1.414L15 12l-4.242 4.242l-1.415-1.414z" />
                    </svg>
                </a>
            </h4>
        
            <button class="scroll-btn prev" onclick="scrollSeller(-1)">‹</button>
            <button class="scroll-btn next" onclick="scrollSeller(1)">›</button>
        
            <div class="seller-scroll d-flex gap-3 overflow-hidden">
                <div class="seller-card text-center">
                    <img src="assets/img/d1.jpeg" class="seller-cover">
                    <img src="assets/img/profile1.jpeg" class="seller-avatar">
                    <p class="seller-name">100words</p>
                </div>
                <div class="seller-card text-center">
                    <img src="assets/img/d2.jpeg" class="seller-cover">
                    <img src="assets/img/profile2.jpeg" class="seller-avatar">
                    <p class="seller-name">80s Closet</p>
                </div>
                <div class="seller-card text-center">
                    <img src="assets/img/d3.jpeg" class="seller-cover">
                    <img src="assets/img/profile3.jpeg" class="seller-avatar">
                    <p class="seller-name">Ayu Bunga</p>
                </div>
                <div class="seller-card text-center">
                    <img src="assets/img/seller/header/1.jpeg" class="seller-cover">
                    <img src="assets/img/seller/profile/1.jpeg" class="seller-avatar">
                    <p class="seller-name">Raka Archive</p>
                </div>
                <div class="seller-card text-center">
                    <img src="assets/img/seller/header/2.jpeg" class="seller-cover">
                    <img src="assets/img/seller/profile/2.jpeg" class="seller-avatar">
                    <p class="seller-name">Dina Secondwear</p>
                </div>
                <div class="seller-card text-center">
                    <img src="assets/img/seller/header/3.jpeg" class="seller-cover">
                    <img src="assets/img/seller/profile/3.jpeg" class="seller-avatar">
                    <p class="seller-name">Adit Thrift Lab</p>
                </div>
                <div class="seller-card text-center">
                    <img src="assets/img/seller/header/4.jpeg" class="seller-cover">
                    <img src="assets/img/seller/profile/4.jpeg" class="seller-avatar">
                    <p class="seller-name">By Nanda</p>
                </div>
                <div class="seller-card text-center">
                    <img src="assets/img/seller/header/5.jpeg" class="seller-cover">
                    <img src="assets/img/seller/profile/5.jpeg" class="seller-avatar">
                    <p class="seller-name">Fajar Collective</p>
                </div>
                <div class="seller-card text-center">
                    <img src="assets/img/seller/header/6.jpeg" class="seller-cover">
                    <img src="assets/img/seller/profile/6.jpeg" class="seller-avatar">
                    <p class="seller-name">Alya Goods</p>
                </div>
            </div>
        </section><br><br><br><br>

        <section id="koleksi_pilihan">
            <h4 class="mb-4 d-flex align-items-center gap-2">
                <a class="text-decoration-none text-black" href="koleksi.html">Koleksi Pilihan
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                        <path fill="currentColor" d="M12.172 12L9.343 9.173l1.415-1.414L15 12l-4.242 4.242l-1.415-1.414z" />
                    </svg>
                </a>
            </h4>

            <div class="row row-cols-1 row-cols-md-3 g-4">
                <div class="col">
                    <div class="card h-100">
                        <img src="assets/img/Gang/y2k outfits.png" class="card-img-top" alt="...">
                        <div class="card-body">
                            <h5 class="card-title">y2k</h5>
                            <p class="card-text">This is a longer card with supporting text below as a natural lead-in to additional
                                content. This content is a little bit longer.</p>
                        </div>
                    </div>
                </div>

                <div class="col">
                    <div class="card h-100">
                        <img src="assets/img/Gang/retro gang.png" class="card-img-top" alt="...">
                        <div class="card-body">
                            <h5 class="card-title">80s</h5>
                            <p class="card-text">This is a short card.</p>
                        </div>
                    </div>
                </div>

                <div class="col">
                    <div class="card h-100">
                        <img src="assets/img/Gang/gothic gang.png" class="card-img-top" alt="...">
                        <div class="card-body">
                            <h5 class="card-title">Gothic</h5>
                            <p class="card-text">This is a longer card with supporting text below as a natural lead-in to additional
                                content.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section><br><br><br><br><br>
    </div>
    <div class="container">
        <footer class="row row-cols-1 row-cols-sm-2 row-cols-md-5 py-5 my-5 border-top">
            <div class="col mb-3">
                <h5>SECONDHAND</h5>
                <p class="text-body-secondary small">
                    Platform jual beli barang secondhand berkualitas dari seller terpercaya.
                </p>
                <p class="text-body-secondary">© 2025 SECONDHAND</p>
            </div>
    
            <div class="col mb-3"></div>

            <div class="col mb-3">
                <h6>Menu</h6>
                <ul class="nav flex-column">
                    <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">Beranda</a></li>
                    <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">Toko</a></li>
                    <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">Kategori</a></li>
                    <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">Seller</a></li>
                </ul>
            </div>

            <div class="col mb-3">
                <h6>Bantuan</h6>
                <ul class="nav flex-column">
                    <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">Cara Belanja</a></li>
                    <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">FAQ</a></li>
                    <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">Pengembalian</a></li>
                    <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">Hubungi Kami</a></li>
                </ul>
            </div>

            <div class="col mb-3">
                <h6>Informasi</h6>
                <ul class="nav flex-column">
                    <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">Tentang Kami</a></li>
                    <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">Syarat & Ketentuan</a>
                    </li>
                    <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">Kebijakan Privasi</a>
                    </li>
                </ul>
            </div>
    
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function scrollSeller(direction) {
            const container = document.querySelector('.seller-scroll');
            const cardWidth = 180; // width + gap
            container.scrollLeft += direction * cardWidth;
        }
    </script>

</body>
</html>