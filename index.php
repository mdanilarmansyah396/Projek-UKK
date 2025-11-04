<?php
session_start();
require 'function.php';
require 'cek.php';

//menghitung jumlah data
$get = mysqli_query($conn, "SELECT * FROM stock");
$hitung = mysqli_num_rows($get);

$get = mysqli_query($conn, "SELECT * FROM masuk");
$hitung2 = mysqli_num_rows($get);

$get = mysqli_query($conn, "SELECT * FROM keluar");
$hitung3 = mysqli_num_rows($get);

$get = mysqli_query($conn, "SELECT * FROM peminjaman WHERE status='Dipinjam'");
$hitung4 = mysqli_num_rows($get);

$get = mysqli_query($conn, "SELECT * FROM autentikasi");
$hitung5 = mysqli_num_rows($get);

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>GudangKu</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="assets/img/icon_box.png" rel="icon">
  <link href="assets/img/icon_box.png" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="assets/vendor/quill/quill.snow.css" rel="stylesheet">
  <link href="assets/vendor/quill/quill.bubble.css" rel="stylesheet">
  <link href="assets/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link href="assets/vendor/simple-datatables/style.css" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="assets/css/style.css" rel="stylesheet">

  <!-- =======================================================
  * Template Name: NiceAdmin
  * Template URL: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/
  * Updated: Apr 20 2024 with Bootstrap v5.3.3
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body>

  <!-- ======= Header ======= -->
  <header id="header" class="header fixed-top d-flex align-items-center">
    <div class="d-flex align-items-center justify-content-between">
      <a href="index.html" class="logo d-flex align-items-center">
        <img src="assets/img/icon_box.png" alt="" width="30px" height="100px">
        <span class="d-none d-lg-block">GudangKu</span>
      </a>
      <i class="bi bi-list toggle-sidebar-btn"></i>
    </div><!-- End Logo -->
    <nav class="header-nav ms-auto">
      <ul class="d-flex align-items-center">
        <li class="nav-item dropdown pe-3">

          <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">

            <img src="assets/img/profile.jpeg" alt="Profile" class="rounded-circle">
            <span class="d-none d-md-block dropdown-toggle ps-2"><?= $_SESSION['username']; ?></span>
          </a><!-- End Profile Iamge Icon -->

          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
            <li class="dropdown-header">
              <h6><?= $_SESSION['username']; ?></h6>

            </li>
            <li>
              <hr class="dropdown-divider">
            </li>
            <li>
              <a class="dropdown-item d-flex align-items-center" href="logout.php">
                <i class="bi bi-box-arrow-right fs-6 "></i><span>Keluar</span>
              </a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

            <li>
              <hr class="dropdown-divider">
            </li>
          </ul><!-- End Profile Dropdown Items -->
        </li><!-- End Profile Nav -->
      </ul>
    </nav><!-- End Icons Navigation -->

  </header><!-- End Header -->

  <!-- ======= Sidebar ======= -->
  <aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

      <li class="nav-item">
        <a class="nav-link" href="index.php">
          <i class="bi bi-grid fs-5"></i>
          <span>Dashboard</span>
        </a>
      </li><!-- End Dashboard Nav -->
      <li class="nav-item">
        <a class="nav-link collapsed" href="stock.php">
          <i class="bi-box-seam fs-5"></i>
          <span>Stock Barang</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link collapsed" href="masuk.php">
          <i class="bi bi-cloud-arrow-down-fill fs-5"></i>
          <span>Barang Masuk</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link collapsed" href="keluar.php">
          <i class="bi bi-cloud-arrow-up-fill fs-5"></i>
          <span>Barang Keluar</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link collapsed" href="pinjam.php">
          <i class="bi-clipboard-check fs-5"></i>
          <span>Peminjaman Barang</span>
        </a>
      </li>

      <li class="nav-heading">Laporan Barang <i class="bi bi-journal-text"></i></li>
      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#components-nav" data-bs-toggle="collapse" href="#">
          <i class="bi bi-menu-button-wide"></i><span>Rekap Data</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="components-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
          <li>
            <a href="export.php">
              <i class="bi bi-file-earmark-bar-graph fs-6"></i><span>Laporan Stok</span>
            </a>
          </li>
          <li>
            <a href="exportmasuk.php">
              <i class="bi bi-box-arrow-in-down fs-6"></i><span>Laporan Barang Masuk</span>
            </a>
          </li>
          <li>
            <a href="exportkeluar.php">
              <i class="bi bi-box-arrow-up fs-6"></i><span>Laporan Barang Keluar</span>
            </a>
          </li>
          <li>
            <a href="exportpinjam.php">
              <i class="bi bi-journal-arrow-down fs-6"></i><span>Laporan Peminjaman Barang</span>
            </a>
          </li>

        </ul>
      </li>

    </ul>

  </aside><!-- End Sidebar-->

  <main id="main" class="main">
    <div class="pagetitle">
      <h1>Dashboard</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item active">Dashboard</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->
    <section class="section dashboard">
      <div class="row">
        <!-- Left side columns -->
        <div class="col-lg-12">
          <div class="row">
        <!-- Sales Card -->
        <div class="col-xxl-6 col-md-6">
          <div class="card info-card sales-card">
            <div class="card-body">
          <h5 class="card-title">Stock Barang</h5>
          <div class="d-flex align-items-center">
            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
              <i class="bi-box-seam"></i>
            </div>
            <div class="ps-3">
              <h6><?= $hitung; ?></h6>
              <span class="text-muted small pt-2 ps-1">Produk</span>
            </div>
          </div>
            </div>
          </div>
        </div><!-- End Sales Card -->

        <!-- Sales Card -->
        <div class="col-xxl-6 col-md-6">
          <div class="card info-card sales-card">
            <div class="card-body">
          <h5 class="card-title">Barang Masuk</h5>
          <div class="d-flex align-items-center">
            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
              <i class="bi bi-cloud-arrow-down-fill" style="color: #28a745;"></i>
            </div>
            <div class="ps-3">
              <h6><?= $hitung2; ?></h6>
              <span class="text-muted small pt-2 ps-1">Produk</span>
            </div>
          </div>
            </div>
          </div>
        </div><!-- End Sales Card -->

        <div class="col-xxl-6 col-md-6">
          <div class="card info-card sales-card">
            <div class="card-body">
          <h5 class="card-title">Barang Keluar</span></h5>
          <div class="d-flex align-items-center">
            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
              <i class="bi bi-cloud-arrow-up-fill" style="color: red;"></i>
            </div>
            <div class="ps-3">
              <h6><?= $hitung3; ?></h6>
              <span class="text-muted small pt-2 ps-1">Produk</span>
            </div>
          </div>
            </div>
          </div>
        </div><!-- End Sales Card -->

        <div class="col-xxl-6 col-md-6">
          <div class="card info-card sales-card">
            <div class="card-body">
          <h5 class="card-title">Peminjaman</span></h5>
          <div class="d-flex align-items-center">
            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
              <i class="bi bi-arrow-left-right" style="color:rgb(255, 193, 7);"></i>
            </div>
            <div class="ps-3">
              <h6><?= $hitung4; ?></h6>
              <span class="text-muted small pt-2 ps-1">Produk</span>
            </div>
          </div>
            </div>
          </div>
        </div><!-- End Sales Card -->
          </div>
        </div><!-- End Revenue Card -->
      </div>
      </div>
    </section>
  </main><!-- End #main -->

  <!-- ======= Footer ======= -->
  <footer id="footer" class="footer">
    <div class="copyright">
      &copy; Copyright <strong><span>GudangKu</span></strong>. All Rights Reserved
    </div>
    <div class="credits">
      <!-- All the links in the footer should remain intact. -->
      <!-- You can delete the links only if you purchased the pro version. -->
      <!-- Licensing information: https://bootstrapmade.com/license/ -->
      <!-- Purchase the pro version with working PHP/AJAX contact form: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/ -->
    </div>
  </footer><!-- End Footer -->

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/apexcharts/apexcharts.min.js"></script>
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/chart.js/chart.umd.js"></script>
  <script src="assets/vendor/echarts/echarts.min.js"></script>
  <script src="assets/vendor/quill/quill.js"></script>
  <script src="assets/vendor/simple-datatables/simple-datatables.js"></script>
  <script src="assets/vendor/tinymce/tinymce.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>

  <!-- Template Main JS File -->
  <script src="assets/js/main.js"></script>

</body>

</html>