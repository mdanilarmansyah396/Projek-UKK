<?php
session_start();
//memanggil function
require 'function.php';
require 'cek.php';

//menghitung jumlah data
$get = mysqli_query($conn, "SELECT * FROM stock");
$hitung = mysqli_num_rows($get);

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

    a {
      text-decoration: none;
      color: black;
    }

    .detail-image {
      width: 200px;
      height: 200px;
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
        <a class="nav-link" href="stock.php">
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
      <h1>Stock Barang</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.html">Home</a></li>
          <li class="breadcrumb-item active">Stock Barang</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <div class="card">
      <div class="card-header d-flex align-items-center">
        <!-- Button trigger modal -->
        <button type="button" class="btn btn-primary m-1" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
          Tambah Barang
        </button>
        <div class="card text-bg-success mb-2 m-2 flex-grow-1 d-flex justify-content-center align-items-center text-center w-100" style="max-width: 150px; min-height: 39px;">
          Total Barang : <?= $hitung; ?>
        </div>

      </div>
      <div class="card-body mt-4 table-responsive ">
        <?php
        $cekstock = mysqli_query($conn, "SELECT * FROM stock WHERE stock < 1");
        while ($data = mysqli_fetch_array($cekstock)) {
          $namabarang = $data['namabarang'];

        ?>
          <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill text-danger"></i> Perhatian! Stock <b><?= $namabarang; ?></b> Telah Habis
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>

        <?php
        }
        ?>
        <table class="table  table-bordered table-hover table-striped  mt-2">
          <thead>
            <tr>
              <th>No</th>
              <th>Gambar</th>
              <th>Nama Barang</th>
              <th>Ukuran</th>
              <!-- <th>Deskripsi</th> -->
              <th>Stock</th>
              <!-- <th>Harga</th> -->
              <th class="text-center">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $ambildata = mysqli_query($conn, "SELECT * FROM stock");
            $i = 1;
            while ($data = mysqli_fetch_array($ambildata)) {
              $idb = $data['idbarang'];
              $namabarang = $data['namabarang'];
              $ukuran = $data['ukuran'];
              // $deskripsi = $data['deskripsi'];
              $stock = $data['stock'];
              // $harga = $data['harga'];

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
                <td><?= $i++; ?></td>
                <td><?= $img; ?></td>
                <!-- <td><strong><a href="detail.php?id=<?= $idb; ?>"><?= $namabarang; ?></a></strong></td> -->
                <td><?= $namabarang; ?></td>
                <td><?= $ukuran; ?></td>
                <!-- <td><?= $deskripsi; ?></td> -->
                <td><?= $stock; ?></td>
                <!-- <td><?= $harga; ?></td> -->

                <td class="text-center">

                  <button type="button" class="btn btn-warning mb-2" data-bs-toggle="modal" data-bs-target="#exampleUpdate<?= $idb; ?>">
                    <i class="bi bi-pencil-square"></i>
                  </button>
                  <input type="hidden" name="idbrnghapus" value="<?= $idb; ?>">
                  <button type="button" class="btn btn-danger mb-2 " data-bs-toggle="modal" data-bs-target="#exampleDelete<?= $idb; ?>">
                    <i class="bi bi-trash"></i>
                  </button>
                  <a href="detail.php?id=<?= $idb; ?>" class="btn btn-primary mb-2 rounded-circle">
                    <i class="bi bi-info-circle"></i>
                  </a>

                </td>

              </tr>
              <!-- Modal Update -->
              <div class="modal fade" id="exampleUpdate<?= $idb; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h1 class="modal-title fs-5" id="exampleModalLabel">Edit Barang</h1>
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form method="post" enctype="multipart/form-data" autocomplete="off">
                      <div class="modal-body">
                        <input type="hidden" name="idb" value="<?= $idb; ?>">
                        <input type="text" name="namabarang" value="<?= $namabarang; ?>" class="form-control" required>
                        <br>
                        <input type="text" name="ukuran" value="<?= $ukuran; ?>" class="form-control">
                        <br>
                        <input type="text" name="deskripsi" value="<?= $deskripsi; ?>" class="form-control" required>
                        <br>
                        <input type="text" name="stock" value="<?= $stock ?>" class="form-control">
                        <br>
                        <input type="file" name="file" class="form-control">
                        <br>
                      </div>
                      <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-warning" name="updatebarang">Edit Barang</button>
                      </div>
                    </form>
                  </div>
                </div>
              </div>

              <!-- Modal Delete -->
              <div class="modal fade" id="exampleDelete<?= $idb; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h1 class="modal-title fs-5" id="exampleModalLabel">Hapus Barang?</h1>
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form method="post">
                      <div class="modal-body">
                        <input type="hidden" name="idb" value="<?= $idb; ?>">
                        Apakah anda yakin ingin menghapus <b class="text-danger"><?= $namabarang; ?></b>

                      </div>
                      <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-danger" name="hapusbarang">Hapus Barang</button>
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
  <img src="" alt="">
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

  <!-- Modal tambah barang -->
  <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h1 class="modal-title fs-5" id="staticBackdrop">Tambah Stock</h1>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form method="post" enctype="multipart/form-data" autocomplete="off">
          <div class="modal-body">
            <input type="text" name="namabarang" placeholder="Nama Barang" class="form-control" required>
            <br>
            <input type="text" name="ukuran" placeholder="Ukuran" class="form-control" required>
            <br>
            <textarea name="deskripsi" placeholder="Deskripsi" class="form-control"></textarea>
            <br>
            <input type="number" name="stock" placeholder="Stock" class="form-control">
            <br>
            <div class="input-group">
              <span class="input-group-text">Rp.</span>
              <input type="number" name="harga" placeholder="Harga" class="form-control">
            </div>
            <br>
            <input type="file" name="file" class="form-control">
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-primary" name="addnewbarang">Tambah Barang</button>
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

  <!-- Template Main JS File -->
  <script src="assets/js/main.js"></script>

</body>

</html>