<?php
session_start();
//memanggil function.php
require 'function.php';
// require 'cek.php';

$idbarang = $_GET['id'];

///mengambil data barang berdasarkan id
$get = mysqli_query($conn, "SELECT * FROM stock WHERE idbarang = '$idbarang'");
$fetch = mysqli_fetch_assoc($get);
//set variable
$namabarang = $fetch['namabarang'];
$ukuran = $fetch['ukuran'];
$deskripsi = $fetch['deskripsi'];
$stock = $fetch['stock'];

//cek ada gambar atau tidak
$gambar = $fetch['image']; //ambil gambar
if ($gambar == null) {
  //jika tidak ada gambar
  $img = 'No Photo';
} else {
  //jika ada gambar
  $img = '<img src="images/' . $gambar . '" class="zoomable">';
}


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
  <style>
    /* .zoomable {
      width: 50px;
      height: 50px;
      transition: transform 0.3s ease;
    }

    .zoomable:hover {
      transform: scale(1.50);

    } */
  </style>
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
        <a class="nav-link  collapsed" href="index.php">
          <i class="bi bi-grid fs-5"></i>
          <span>Dashboard</span>
        </a>
      </li><!-- End Dashboard Nav -->
      <li class="nav-item">
        <a class="nav-link  collapsed" href="stock.php">
          <i class="bi-box-seam fs-5"></i>
          <span>Stock Barang</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link  collapsed" href="masuk.php">
          <i class="bi bi-cloud-arrow-down-fill fs-5"></i>
          <span>Barang Masuk</span>
        </a>
      </li>
      <li class="nav-item ">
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
      <li class="nav-heading">Kontrol Akses 🛡️<i class=""></i></li>
      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#components-nav" data-bs-toggle="collapse" href="#">
          <i class="bi bi-menu-button-wide"></i><span>Autentikasi</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="components-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
          <li>
            <a href="admin.php">
              <i class="bi bi-person fs-6"></i><span>Kelola Admin</span>
            </a>
          </li>
          <li>
            <a href="logout.php">
              <i class="bi bi-box-arrow-right fs-6 "></i><span>Keluar</span>
            </a>
          </li>
        </ul>
      </li>
    </ul>

  </aside><!-- End Sidebar-->

  <main id="main" class="main">

    <div class="pagetitle">
      <h1>Detail Barang</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.html">Home</a></li>
          <li class="breadcrumb-item active">Detail Barang</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->
    <div class="container ">
      <div class="row justify-content-center">
        <div class="col-lg-12">
          <div class="card shadow-lg border-0 rounded-4">
            <div class="card-header bg-gradient-primary text-white py-3">
              <div class="d-flex align-items-center">
                <!-- Gambar Barang -->
                <div class="me-3">
                  <?= $img ? '<img src="images/' . $gambar . '" class="img-thumbnail rounded shadow" style="max-width: 150px;">'
                    : '<img src="images/no-photo.png" class="img-thumbnail rounded shadow" style="max-width: 150px;">'; ?>
                </div>
                <!-- Nama Barang dan Detail -->
                <div>
                  <div>
                    <h4 class="text-dark" style="font-size: 1.1rem;"><?= $namabarang; ?></h4>
                    <p class="text-muted" style="font-size: 0.95rem; margin: 0;">Stok: <?= $stock; ?> pcs</p>
                    <p class="text-muted" style="font-size: 0.95rem; margin: 0;">Ukuran: <?= $ukuran; ?></p>
                  </div>

                </div>
              </div>
            </div>
            <div class="card-body p-4">
              <!-- Deskripsi Barang -->
              <div class="mb-3">
                <h5 class="fw-semibold"><i class="bi bi-file-text"></i> Deskripsi</h5>
                <p class="text-muted"><?= $deskripsi; ?></p>
              </div>

              <hr>

              <!-- Barang Masuk -->
              <h3 class="text-success mt-3"><i class="bi bi-arrow-down-circle"></i> Riwayat Barang Masuk</h3>
              <div class="table-responsive">
                <table class="table table-bordered table-hover">
                  <thead class="table-success">
                    <tr>
                      <th>No</th>
                      <th>Tanggal</th>
                      <th>Keterangan</th>
                      <th>Quantity</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $cekmasuk = mysqli_query($conn, "SELECT * FROM masuk WHERE idbarang='$idbarang'");
                    $i = 1;
                    while ($data = mysqli_fetch_array($cekmasuk)) :
                    ?>
                      <tr>
                        <td><?= $i++; ?></td>
                        <td><?= $data['tanggal']; ?></td>
                        <td><?= $data['keterangan']; ?></td>
                        <td><span class="badge bg-success"><?= $data['qty']; ?></span></td>
                      </tr>
                    <?php endwhile; ?>
                  </tbody>
                </table>
              </div>

              <hr>

              <!-- Barang Keluar -->
              <h3 class="text-danger mt-3"><i class="bi bi-arrow-up-circle"></i> Riwayat Barang Keluar</h3>
              <div class="table-responsive">
                <table class="table table-bordered table-hover">
                  <thead class="table-danger">
                    <tr>
                      <th>No</th>
                      <th>Tanggal</th>
                      <th>Penerima</th>
                      <th>Quantity</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $cekkeluar = mysqli_query($conn, "SELECT * FROM keluar WHERE idbarang='$idbarang'");
                    $i = 1;
                    while ($data = mysqli_fetch_array($cekkeluar)) :
                    ?>
                      <tr>
                        <td><?= $i++; ?></td>
                        <td><?= $data['tanggal']; ?></td>
                        <td><?= $data['penerima']; ?></td>
                        <td><span class="badge bg-danger"><?= $data['qty']; ?></span></td>
                      </tr>
                    <?php endwhile; ?>
                  </tbody>
                </table>
              </div>
            </div>
            <!-- Footer Card -->
            <div class="card-footer text-center py-3 bg-light">
              <a href="stock.php" class="btn btn-outline-primary"><i class="bi bi-arrow-left"></i> Kembali</a>
            </div>
          </div>
        </div>
      </div>
    </div>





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