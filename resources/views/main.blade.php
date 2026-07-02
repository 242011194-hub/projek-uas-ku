<!doctype html>
<html lang="en">
  <!--begin::Head-->
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Preloved Space | Dashboard</title>

    <!--begin::Accessibility Meta Tags-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <meta name="color-scheme" content="light dark" />
    <meta name="theme-color" content="#007bff" media="(prefers-color-scheme: light)" />
    <meta name="theme-color" content="#1a1a1a" media="(prefers-color-scheme: dark)" />
    <!--end::Accessibility Meta Tags-->

    <!--begin::Primary Meta Tags-->
    <meta name="title" content="AdminLTE | Dashboard v2" />
    <meta name="author" content="ColorlibHQ" />
    <meta
      name="description"
      content="AdminLTE is a Free Bootstrap 5 Admin Dashboard, 30 example pages using Vanilla JS. Fully accessible with WCAG 2.1 AA compliance."
    />
    <meta
      name="keywords"
      content="bootstrap 5, bootstrap, bootstrap 5 admin dashboard, bootstrap 5 dashboard, bootstrap 5 charts, bootstrap 5 calendar, bootstrap 5 datepicker, bootstrap 5 tables, bootstrap 5 datatable, vanilla js datatable, colorlibhq, colorlibhq dashboard, colorlibhq admin dashboard, accessible admin panel, WCAG compliant"
    />
    <!--end::Primary Meta Tags-->

    <!--begin::Accessibility Features-->
    <!-- Skip links will be dynamically added by accessibility.js -->
    <meta name="supported-color-schemes" content="light dark" />
    <link rel="stylesheet" href="{{asset('assets/css/adminlte.css')}}" as="style" />
    <!--end::Accessibility Features-->

    <!--begin::Fonts-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css"
      integrity="sha256-tXJfXfp6Ewt1ilPzLDtQnJV4hclT9XuaZUKyUvmyr+Q="
      crossorigin="anonymous"
      media="print"
      onload="this.media = 'all'"
    />
    <!--end::Fonts-->

    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/styles/overlayscrollbars.min.css"
      crossorigin="anonymous"
    />
    <!--end::Third Party Plugin(OverlayScrollbars)-->

    <!--begin::Third Party Plugin(Bootstrap Icons)-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
      crossorigin="anonymous"
    />
    <!--end::Third Party Plugin(Bootstrap Icons)-->

    <!--begin::Required Plugin(AdminLTE)-->
    <link rel="stylesheet" href="{{asset('assets/css/adminlte.css')}}" />
    <!--end::Required Plugin(AdminLTE)-->

    <!-- apexcharts -->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/apexcharts@3.37.1/dist/apexcharts.css"
      integrity="sha256-4MX+61mt9NVvvuPjUWdUdyfZfxSB1/Rf9WtqRHgG5S0="
      crossorigin="anonymous"
    />
    <style>
      /* ===================================================
        PENGATURAN FONT & FONDAST GLOBAL
        =================================================== */
      @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap');

      body, .app-wrapper {
          font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif !important;
          background-color: #F0EBE5 !important; /* Krem kalem dasar */
      }

      /* Layout Header & Sidebar AdminLTE */
      .app-header {
          background-color: #FFFFFF !important;
          border-bottom: 1px solid #DCD0BE;
      }

      .app-barsamping {
          background-color: #F0EBE5 !important; 
          border-right: 1px solid #DCD0BE !important; /* Garis pembatas kanan */
          box-shadow: none !important; /* Mematikan shadow default */
      }

      .sidebar-brand {
          background-color: #2A2829 !important;
          border-bottom: 1px solid #3a3839;
      }

      .sidebar-menu .nav-link.active {
          background-color: #263A99 !important;
          color: #FFFFFF !important;
      }

      /* ===================================================
        CLASS KOMPONEN KOTAK DAN TOMBOL (KUSTOM)
        =================================================== */

      /* Kotak statistik warna biru pekat */
      .kotak-biru-utama {
          background-color: #263A99 !important;
          color: #FFFFFF !important;
      }

      /* Kotak statistik warna biru langit */
      .kotak-biru-langit {
          background-color: #97B4DE !important;
          color: #2A2829 !important;
      }

      /* Kotak statistik warna abu pastel */
      .kotak-abu-pastel {
          background-color: #DCD0BE !important;
          color: #2A2829 !important;
      }

      /* PERBAIKAN: Kotak putih menggunakan kode #F9F6EF */
      .kotak-putih {
          background-color: #F9F6EF !important;
          color: #2A2829 !important;
      }

      /* Kotak tempat tabel/grafik (gantinya .card) */
      .kotak-konten {
          background-color: #F9F6EF !important; /* Diganti ke #F9F6EF agar senada */
          border: 1px solid #DCD0BE !important;
          border-radius: 8px !important;
      }

      /* Kepala kotaknya (gantinya .card-header) */
      .kepala-kotak {
          background-color: #F9F6EF !important; /* Diganti ke #F9F6EF */
          border-bottom: 1px solid #F0EBE5 !important;
      }

      /* Tombol utama web preloved */
      .tombol-utama {
          background-color: #263A99 !important;
          border-color: #263A99 !important;
          color: #FFFFFF !important;
      }

      .tombol-utama:hover {
          background-color: #1c2b73 !important;
          border-color: #1c2b73 !important;
      }

      /* ===================================================
        CLASS KHUSUS FONT (KETEBALAN TEKS)
        =================================================== */

      .teks-tipis {
          font-weight: 400 !important;
      }

      .teks-sedang {
          font-weight: 600 !important;
      }

      .teks-tebal {
          font-weight: 700 !important;
      }

      /* ===================================================
        CLASS KHUSUS WARNA FONT
        =================================================== */

      .teks-gelap {
          color: #2A2829 !important;
      }

      .teks-biru {
          color: #263A99 !important;
      }

      .teks-biru-langit {
          color: #97B4DE !important;
      }

      .teks-abu-abu {
          color: #8c857e !important; 
      }

      /* PERBAIKAN: Warna teks putih menggunakan kode #F9F6EF */
      .teks-putih {
          color: #F9F6EF !important;
      }

      /* --- STYLE KHUSUS KARTU LAPORAN MODERN --- */
      .kartu-rekap-modern {
          border: none !important;
          border-radius: 20px !important; /* Efek rounded melengkung tebal */
          box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02) !important; /* Shadow sangat tipis */
          overflow: hidden;
          padding: 10px;
      }

      /* Menghilangkan garis pembatas bawaan template */
      .kartu-rekap-modern .card-header, 
      .kartu-rekap-modern .card-footer {
          background-color: transparent !important;
          border: none !important;
      }

      /* Desain bar progress yang membulat penuh */
      .kartu-rekap-modern .progress {
          background-color: #EBE6DE !important; /* Background sisa progress bar */
          border-radius: 50px !important;
          height: 8px !important;
      }

      .kartu-rekap-modern .progress-bar {
          border-radius: 50px !important;
      }

      /* Ukuran kecil untuk label teks statis bawah */
      .label-statis {
          font-size: 0.75rem !important;
          letter-spacing: 0.5px;
          display: block;
          margin-top: 4px;
      }

      /* --- STYLE KHUSUS FOTO PROFIL LATEST MEMBERS --- */

      /* --- STYLE KHUSUS FOTO PROFIL LATEST MEMBERS --- */
      .bingkai-foto-profil {
          width: 60px;
          height: 60px;
          border-radius: 50% !important;
          overflow: hidden;
          margin: 0 auto;
          display: flex;
          align-items: center;
          justify-content: center;
      }

      .foto-profil-fix {
          width: 100%;
          height: 100%;
          object-fit: cover; 
      }

      /* Gaya teks nama member agar bersih dari padding tombol/garis samar */
      .nama-member {
          display: block;
          font-size: 0.85rem;
          color: #1a1a1a !important;
          text-decoration: none !important;
          margin-bottom: 2px;
      }

      .nama-member:hover {
          color: #000000 !important;
      }

      /* Status hari/tanggal dengan gap yang ideal */
      .status-member {
          font-size: 0.75rem !important;
          display: block;
      }

      /* --- MODERN TABEL STYLE --- */
      .kartu-tabel-modern {
          border-radius: 16px !important;
          overflow: hidden;
          border: none !important;
      }

      /* Membuat baris header tabel lebih elegan */
      .tabel-modern thead th {
          font-size: 0.85rem;
          text-transform: uppercase;
          letter-spacing: 0.5px;
          font-weight: 600;
          color: #7a7a7a;
          padding: 16px 20px !important;
          border-bottom: 2px solid #f1f1f1 !important;
      }

      /* Merapikan baris isi tabel */
      .tabel-modern tbody td {
          padding: 16px 20px !important;
          vertical-align: middle;
          font-size: 0.9rem;
          color: #2b2b2b;
          border-bottom: 1px solid #f8f9fa !important;
      }

      /* Efek hover halus pada baris */
      .tabel-modern tbody tr:hover {
          background-color: #faf9f6 !important;
      }

      /* Desain ulang ID Link agar bersih dari garis bawah kolot */
      .tabel-modern .link-order {
          font-weight: 600;
          color: #4a6fa5;
          text-decoration: none;
          transition: color 0.2s ease;
      }
      .tabel-modern .link-order:hover {
          color: #1a3a60;
          text-decoration: underline;
      }

      /* --- BADGE STATUS MODERN (PASTEL) --- */
      .badge-modern {
          padding: 6px 12px;
          font-size: 0.75rem;
          font-weight: 600;
          border-radius: 8px;
          display: inline-block;
      }
      .bg-status-shipped {
          background-color: #e2f5ec !important;
          color: #1b7a4b !important;
      }
      .bg-status-pending {
          background-color: #fff4e5 !important;
          color: #b26a00 !important;
      }
      .bg-status-delivered {
          background-color: #fce8e6 !important;
          color: #c5221f !important;
      }
      .bg-status-processing {
          background-color: #e8f0fe !important;
          color: #1a73e8 !important;
      }
    </style>
  </head>

  <body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <!--begin::App Wrapper-->
    <div class="app-wrapper">
      <!--begin::Header-->
      @include('layouts.partials.nav')
      <!--end::Header-->
      <!--begin::Sidebar-->
      @include('layouts.partials.side')
      <!--end::Sidebar-->
      <!--begin::App Main-->
      @yield('content')
      <!--end::App Main-->
      <!--begin::Footer-->
      @include('layouts.partials.footer')
      <!--end::Footer-->
    </div>
    <!--end::App Wrapper-->
    <!--begin::Script-->
    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <script
      src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/browser/overlayscrollbars.browser.es6.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Third Party Plugin(OverlayScrollbars)--><!--begin::Required Plugin(popperjs for Bootstrap 5)-->
    <script
      src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Required Plugin(popperjs for Bootstrap 5)--><!--begin::Required Plugin(Bootstrap 5)-->
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Required Plugin(Bootstrap 5)--><!--begin::Required Plugin(AdminLTE)-->
    <script src="{{asset('assets/js/adminlte.js')}}"></script>
    <!--end::Required Plugin(AdminLTE)--><!--begin::OverlayScrollbars Configure-->
    <script>
      const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';
      const Default = {
        scrollbarTheme: 'os-theme-light',
        scrollbarAutoHide: 'leave',
        scrollbarClickScroll: true,
      };
      document.addEventListener('DOMContentLoaded', function () {
        const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);

        // Disable OverlayScrollbars on mobile devices to prevent touch interference
        const isMobile = window.innerWidth <= 992;

        if (
          sidebarWrapper &&
          OverlayScrollbarsGlobal?.OverlayScrollbars !== undefined &&
          !isMobile
        ) {
          OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
            scrollbars: {
              theme: Default.scrollbarTheme,
              autoHide: Default.scrollbarAutoHide,
              clickScroll: Default.scrollbarClickScroll,
            },
          });
        }
      });
    </script>
    <!--end::OverlayScrollbars Configure-->

    <!-- OPTIONAL SCRIPTS -->

    <!-- apexcharts -->
    <script
      src="https://cdn.jsdelivr.net/npm/apexcharts@3.37.1/dist/apexcharts.min.js"
      integrity="sha256-+vh8GkaU7C9/wbSLIcwq82tQ2wTf44aOHA8HlBMwRI8="
      crossorigin="anonymous"
    ></script>

    <script>
      // NOTICE!! DO NOT USE ANY OF THIS JAVASCRIPT
      // IT'S ALL JUST JUNK FOR DEMO
      // ++++++++++++++++++++++++++++++++++++++++++

      /* apexcharts
       * -------
       * Here we will create a few charts using apexcharts
       */

      //-----------------------
      // - MONTHLY SALES CHART -
      //-----------------------

      const sales_chart_options = {
        series: [
          {
            name: 'Digital Goods',
            data: [28, 48, 40, 19, 86, 27, 90],
          },
          {
            name: 'Electronics',
            data: [65, 59, 80, 81, 56, 55, 40],
          },
        ],
        chart: {
          height: 180,
          type: 'area',
          toolbar: {
            show: false,
          },
        },
        legend: {
          show: false,
        },
        colors: ['#0d6efd', '#20c997'],
        dataLabels: {
          enabled: false,
        },
        stroke: {
          curve: 'smooth',
        },
        xaxis: {
          type: 'datetime',
          categories: [
            '2023-01-01',
            '2023-02-01',
            '2023-03-01',
            '2023-04-01',
            '2023-05-01',
            '2023-06-01',
            '2023-07-01',
          ],
        },
        tooltip: {
          x: {
            format: 'MMMM yyyy',
          },
        },
      };

      const sales_chart = new ApexCharts(
        document.querySelector('#sales-chart'),
        sales_chart_options,
      );
      sales_chart.render();

      //---------------------------
      // - END MONTHLY SALES CHART -
      //---------------------------

      function createSparklineChart(selector, data) {
        const options = {
          series: [{ data }],
          chart: {
            type: 'line',
            width: 150,
            height: 30,
            sparkline: {
              enabled: true,
            },
          },
          colors: ['var(--bs-primary)'],
          stroke: {
            width: 2,
          },
          tooltip: {
            fixed: {
              enabled: false,
            },
            x: {
              show: false,
            },
            y: {
              title: {
                formatter() {
                  return '';
                },
              },
            },
            marker: {
              show: false,
            },
          },
        };

        const chart = new ApexCharts(document.querySelector(selector), options);
        chart.render();
      }

      const table_sparkline_1_data = [25, 66, 41, 89, 63, 25, 44, 12, 36, 9, 54];
      const table_sparkline_2_data = [12, 56, 21, 39, 73, 45, 64, 52, 36, 59, 44];
      const table_sparkline_3_data = [15, 46, 21, 59, 33, 15, 34, 42, 56, 19, 64];
      const table_sparkline_4_data = [30, 56, 31, 69, 43, 35, 24, 32, 46, 29, 64];
      const table_sparkline_5_data = [20, 76, 51, 79, 53, 35, 54, 22, 36, 49, 64];
      const table_sparkline_6_data = [5, 36, 11, 69, 23, 15, 14, 42, 26, 19, 44];
      const table_sparkline_7_data = [12, 56, 21, 39, 73, 45, 64, 52, 36, 59, 74];

      createSparklineChart('#table-sparkline-1', table_sparkline_1_data);
      createSparklineChart('#table-sparkline-2', table_sparkline_2_data);
      createSparklineChart('#table-sparkline-3', table_sparkline_3_data);
      createSparklineChart('#table-sparkline-4', table_sparkline_4_data);
      createSparklineChart('#table-sparkline-5', table_sparkline_5_data);
      createSparklineChart('#table-sparkline-6', table_sparkline_6_data);
      createSparklineChart('#table-sparkline-7', table_sparkline_7_data);

      //-------------
      // - PIE CHART -
      //-------------

      const pie_chart_options = {
        series: [700, 500, 400, 600, 300, 100],
        chart: {
          type: 'donut',
        },
        labels: ['Chrome', 'Edge', 'FireFox', 'Safari', 'Opera', 'IE'],
        dataLabels: {
          enabled: false,
        },
        colors: ['#0d6efd', '#20c997', '#ffc107', '#d63384', '#6f42c1', '#adb5bd'],
      };

      const pie_chart = new ApexCharts(document.querySelector('#pie-chart'), pie_chart_options);
      pie_chart.render();

      //-----------------
      // - END PIE CHART -
      //-----------------
    </script>
    <!--end::Script-->
  </body>
  <!--end::Body-->
</html>
