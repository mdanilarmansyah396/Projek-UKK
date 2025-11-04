<?php
session_start();
require 'function.php';
require 'cek.php';

//menghitung jumlah data
$get = mysqli_query($conn, "SELECT * FROM peminjaman");
$hitung = mysqli_num_rows($get);

//menghitung jumlah data barang dipinjam
$get = mysqli_query($conn, "SELECT * FROM peminjaman WHERE status='Dipinjam'");
$hitung2 = mysqli_num_rows($get);

//menghitung jumlah data bara selesai
$get = mysqli_query($conn, "SELECT * FROM peminjaman WHERE status='Kembali'");
$hitung3 = mysqli_num_rows($get);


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

  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css">

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/css/bootstrap-select.min.css">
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
    .zoomable {
      width: 50px;
      height: 50px;
      transition: transform 0.3s ease;
    }

    .zoomable:hover {
      transform: scale(1.50);

    }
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
      <li class="nav-item">
        <a class="nav-link  collapsed" href="keluar.php">
          <i class="bi bi-cloud-arrow-up-fill fs-5"></i>
          <span>Barang Keluar</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="pinjam.php">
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
      <h1>Peminjaman Barang</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.html">Home</a></li>
          <li class="breadcrumb-item active">Peminjaman Barang</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section dashboard">
      <div class="row">
        <!-- Left side columns -->
        <div class="col-lg-12">
          <div class="row">
            <!-- Sales Card -->
            <div class="col-xxl-4 col-md-4">
              <div class="card info-card sales-card">
                <div class="card-body">
                  <h5 class="card-title">Jumlah</h5>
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
            <div class="col-xxl-4 col-md-4">
              <div class="card info-card sales-card">
                <div class="card-body">
                  <h5 class="card-title">Peminjaman</h5>
                  <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                      <i class="bi bi-hourglass-split" style="color:rgb(255, 193, 7);"></i>
                    </div>
                    <div class="ps-3">
                      <h6><?= $hitung2; ?></h6>
                      <span class="text-muted small pt-2 ps-1">Produk</span>
                    </div>
                  </div>
                </div>
              </div>
            </div><!-- End Sales Card -->
            <div class="col-xxl-4 col-md-4">
              <div class="card info-card sales-card">
                <div class="card-body">
                  <h5 class="card-title">Selesai</h5>
                  <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                      <i class="bi bi-check-circle-fill text-success"></i>
                    </div>
                    <div class="ps-3">
                      <h6><?= $hitung3; ?></h6>
                      <span class="text-muted small pt-2 ps-1">Produk</span>
                    </div>
                  </div>
                </div>
              </div>
            </div><!-- End Sales Card -->


          </div>
        </div>
      </div>
    </section>
    <div class="card">
      <div class="card-header">

        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
          Tambah Peminjaman
        </button>
      
        <div class="row 4">
          <div class="col">
            <form action="" method="post" class="form-inline d-flex align-items-center">
              <input type="date" name="tgl_mulai" class="form-control mb-2 mr-sm-2 m-2" style="width: 200px;">
              <input type="date" name="tgl_selesai" class="form-control mb-2 mr-sm-2 ml-3 m-2" style="width: 200px;">
              <button type="submit" name="filter_tgl" class="btn btn-info ml-3 mr-2 m-1">Filter</button>
            </form>
          </div>
        </div>
      </div>
      <div class="card-body mt-4 table-responsive">
        <table class="table  table-bordered table-hover table-striped  mt-2">
          <thead>
            <tr>
              <th>Tanggal</th>
              <th>Gambar</th>
              <th>Nama Barang</th>
              <th>Ukuran</th>
              <th>Jumlah</th>
              <th>Kepada</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php
            if (isset($_POST['filter_tgl'])) {
              $mulai = $_POST['tgl_mulai'];
              $akhir = $_POST['tgl_selesai'];

              if ($mulai != null || $akhir != null) {
                $ambildata = mysqli_query($conn, "SELECT * FROM peminjaman p, stock s WHERE s.idbarang = p.idbarang AND tanggalpinjam BETWEEN '$mulai' AND DATE_ADD('$akhir', INTERVAL 1 DAY) ORDER BY idpeminjaman DESC");
              } else {
                $ambildata = mysqli_query($conn, "SELECT * FROM peminjaman p, stock s WHERE s.idbarang = p.idbarang ORDER BY idpeminjaman DESC");
              }
            } else {
              $ambildata = mysqli_query($conn, "SELECT * FROM peminjaman p, stock s WHERE s.idbarang = p.idbarang ORDER BY idpeminjaman DESC");
            }
            while ($data = mysqli_fetch_assoc($ambildata)) {
              $idp = $data['idpeminjaman'];
              $idb = $data['idbarang'];
              $tanggal = $data['tanggalpinjam'];
              $namabarang = $data['namabarang'];
              $ukuranprdk = $data['ukuran'];
              $qty = $data['qty'];
              $penerima = $data['peminjam'];
              $status = $data['status'];

              //cek ada gambar atau tidak
              $gambar = $data['image'];
              if ($gambar == null) {
                //jika tidak ada gambar
                $img = 'No Photo';
              } else {
                //jika ada gambar
                $img = '<img src="images/' . $gambar . '" class="zoomable">';
              }

            ?>
              <tr>
                <td><?= $tanggal; ?></td>
                <td><?= $img; ?></td>
                <td><?= $namabarang; ?></td>
                <td><?= $ukuranprdk; ?></td>
                <td><?= $qty; ?></td>
                <td><?= $penerima; ?></td>
                <td><?= $status; ?></td>
                <td>
                  <?php
                  if ($status == 'Dipinjam') {
                    echo ' <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#exampleUpdate' . $idp . '">
                                                    Selesai
                                                </button>';
                  } else {
                    //jika statusnya kembali
                  }
                  ?>
                </td>
              </tr>
              <!-- Modal Selesai -->
              <div class="modal fade" id="exampleUpdate<?= $idp; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h1 class="modal-title fs-5" id="exampleModalLabel">Selesaikan</h1>
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form method="post">
                      <div class="modal-body">
                        <input type="hidden" name="idb" value="<?= $idb; ?>">
                        <input type="hidden" name="idp" value="<?= $idp; ?>">
                        Apakah <strong><?= $namabarang; ?></strong> Sudah Selesai Dipinjam?
                      </div>
                      <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-success" name="selesai">Sudah</button>
                      </div>
                    </form>
                  </div>
                </div>
              </div>
            <?php
            };
            ?>

          </tbody>
        </table>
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

  <!-- Modal -->
  <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h1 class="modal-title fs-5" id="exampleModalLabel">Tambah Data Peminjaman</h1>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form method="post" autocomplete="off">
          <div class="modal-body">
          <select name="barangpinjam" class="form-select selectpicker form-control" data-live-search="true" aria-label="Default select example">
              <option value="">Pilih nama barang</option>
              <?php
              $ambil_data = mysqli_query($conn, "select * from stock");
              while ($data_keluar = mysqli_fetch_array($ambil_data)) {
                $namabarang = $data_keluar['namabarang'];
                $ukuranprdk = $data_keluar['ukuran'];
                $id_barang = $data_keluar['idbarang'];
              ?>
                <option value="<?= $id_barang; ?>">
                  <?= $namabarang . " (" . $ukuranprdk . ")"; ?>
                </option>
              <?php
              }
              ?>
            </select>
            <br>
            <br>
            <input type="number" name="qty" placeholder="Quantity" class="form-control">
            <br>
            <input type="text" name="peminjam" placeholder="Kepada" class="form-control">

          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-primary" name="pinjam">Tambah Peminjaman</button>
          </div>
        </form>
      </div>
    </div>
  </div>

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

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
  <script>
    $(document).ready(function() {
      $('.table').DataTable({
        "responsive": true,
        "dom": '<"row"<"col-sm-6"l><"col-sm-6"f>>rtip',
        "language": {
          "search": "Cari:",
          "lengthMenu": "Data _MENU_  Per Halaman",
          "zeroRecords": "Tidak ada data yang ditemukan",
          "info": "Menampilkan halaman _PAGE_ dari _PAGES_",
          "infoEmpty": "Tidak ada data tersedia",
          "infoFiltered": "(difilter dari _MAX_ total data)"
        }
      });
    });
  </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/js/bootstrap-select.min.js"></script>
<script>
  $(document).ready(function() {
    $('.selectpicker').selectpicker({
      liveSearch: true,
      size: 10
    });
  });
</script>

  <!-- Template Main JS File -->
  <script src="assets/js/main.js"></script>

</body>

</html>