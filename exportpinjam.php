<?php
require 'function.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barang Dipinjam - GudangKu</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- DataTables CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.6.5/css/buttons.dataTables.min.css">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
            color: #333;
            padding-top: 20px;
            padding-bottom: 40px;
        }
        
        .container {
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            padding: 30px;
            margin-top: 20px;
        }
        
        .page-header {
            background: linear-gradient(135deg, #8e24aa, #5e35b1);
            color: white;
            padding: 20px 30px;
            border-radius: 8px;
            margin-bottom: 30px;
            position: relative;
            overflow: hidden;
        }
        
        .page-header::after {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 150px;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1));
            clip-path: polygon(100% 0, 0% 100%, 100% 100%);
        }
        
        .page-header h1 {
            margin: 0;
            font-weight: 600;
            font-size: 28px;
        }
        
        .page-header p {
            margin: 5px 0 0;
            opacity: 0.9;
            font-size: 16px;
        }
        
        .date-filter-container {
            background-color: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }
        
        .date-filter-container label {
            font-weight: 500;
            color: #495057;
            margin-bottom: 5px;
        }
        .filter-buttons {
            display: flex;
            align-items: flex-end;
            gap: 10px;
        }
        
        .filter-buttons .btn {
            padding: 8px 20px;
            border-radius: 5px;
            font-weight: 500;
        }
        
        #filter-button {
            background-color: #1e88e5;
            border-color: #1e88e5;
            color: white;
        }
        
        #filter-button:hover {
            background-color: #1565c0;
            border-color: #1565c0;
        }
        
        #reset-button {
            background-color: #6c757d;
            border-color: #6c757d;
            color: white;
        }
        
        #reset-button:hover {
            background-color: #5a6268;
            border-color: #5a6268;
        }
        
        .filter-buttons {
            display: flex;
            align-items: flex-end;
            gap: 10px;
        }
        
        .filter-buttons .btn {
            padding: 8px 20px;
            border-radius: 5px;
            font-weight: 500;
        }
        
        table.dataTable {
            border-collapse: collapse !important;
            width: 100% !important;
        }
        
        .table-bordered th,
        .table-bordered td {
            border: 1px solid #dee2e6;
            padding: 12px 15px;
            vertical-align: middle;
        }
        
        .table thead th {
            background-color: #5e35b1;
            color: white;
            font-weight: 500;
            text-transform: uppercase;
            font-size: 13px;
            letter-spacing: 0.5px;
            border: none;
        }
        
        .table tbody tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        
        .table tbody tr:hover {
            background-color: #f3e5f5;
        }
        
        .dataTables_wrapper .dataTables_length, 
        .dataTables_wrapper .dataTables_filter {
            margin-bottom: 20px;
        }
        
        .dataTables_wrapper .dataTables_info, 
        .dataTables_wrapper .dataTables_paginate {
            margin-top: 20px;
        }
        
        .dt-buttons {
            margin-bottom: 20px;
        }
        
        .dt-button {
            padding: 8px 16px !important;
            margin-right: 8px !important;
            border-radius: 5px !important;
            font-weight: 500 !important;
            border: none !important;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1) !important;
        }
        
        .dt-button.btn-primary {
            background-color: #1e88e5 !important;
            color: white !important;
        }
        
        .dt-button.btn-success {
            background-color: #28a745 !important;
            color: white !important;
        }
        
        .dt-button.btn-info {
            background-color: #17a2b8 !important;
            color: white !important;
        }
        
        .dt-button.btn-warning {
            background-color: #ffc107 !important;
            color: #212529 !important;
        }
        
        .dt-button.btn-danger {
            background-color: #dc3545 !important;
            color: white !important;
        }
        
        .dt-button:hover {
            opacity: 0.9 !important;
            transform: translateY(-1px) !important;
        }
        
        .back-button {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background-color: #28a745;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.3s ease;
            margin-top: 20px;
        }
        
        .back-button:hover {
            background-color: #218838;
            transform: translateY(-2px);
            color: white;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        
        .status-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 4px;
            font-weight: 500;
            font-size: 12px;
            text-transform: uppercase;
        }
        
        .status-dipinjam {
            background-color: #ffecb3;
            color: #ff8f00;
        }
        
        .status-dikembalikan {
            background-color: #c8e6c9;
            color: #2e7d32;
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .filter-buttons {
                margin-top: 15px;
            }
            
            .page-header {
                padding: 15px;
            }
            
            .page-header h1 {
                font-size: 24px;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="page-header">
            <h1><i class="fas fa-people-carry me-2"></i>Barang Dipinjam</h1>
            <p>Sistem Informasi Inventaris GudangKu</p>
        </div>

        <!-- Filter tanggal -->
        <div class="date-filter-container">
            <div class="row">
                <div class="col-md-5">
                    <div class="form-group mb-3">
                        <label for="min-date"><i class="far fa-calendar-alt me-1"></i> Tanggal Mulai:</label>
                        <input type="date" id="min-date" class="form-control">
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="form-group mb-3">
                        <label for="max-date"><i class="far fa-calendar-alt me-1"></i> Tanggal Akhir:</label>
                        <input type="date" id="max-date" class="form-control">
                    </div>
                </div>
                <div class="col-md-2 filter-buttons">
                    <button id="filter-button" class="btn w-100"><i class="fas fa-filter me-1"></i> Filter</button>
                    <button id="reset-button" class="btn w-100"><i class="fas fa-undo me-1"></i> Reset</button>
                </div>
            </div>
        </div>
        
        <!-- Tabel data -->
        <div class="data-tables table-responsive">
            <table class="table table-bordered table-striped table-hover" id="mauexport">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="25%">Tanggal</th>
                        <th width="20%">Nama Barang</th>
                        <th width="10%">Ukuran</th>
                        <th width="10%">Jumlah</th>
                        <th width="25%">Keterangan</th>
                        <th width="10%">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $ambildata = mysqli_query($conn, "SELECT * FROM peminjaman p, stock s WHERE s.idbarang = p.idbarang");
                    $i = 1;
                    while ($data = mysqli_fetch_array($ambildata)) {
                        $idb = $data['idbarang'];
                        $idp = $data['idpeminjaman'];
                        $tanggal = $data['tanggalpinjam'];
                        $barang = $data['namabarang'];
                        $ukuran = $data['ukuran'];
                        $jumlah = $data['qty'];
                        $keterangan = $data['peminjam'];
                        $status = $data['status'];
                        
                        $statusClass = ($status == 'Dipinjam') ? 'status-dipinjam' : 'status-dikembalikan';
                    ?>
                        <tr>
                            <td><?php echo $i++; ?></td>
                            <td><?php echo $tanggal; ?></td>
                            <td><?php echo $barang; ?></td>
                            <td><?php echo $ukuran; ?></td>
                            <td><?php echo $jumlah; ?></td>
                            <td><?php echo $keterangan; ?></td>
                            <td><span class="status-badge <?php echo $statusClass; ?>"><?php echo $status; ?></span></td>
                        </tr>
                    <?php
                    };
                    ?>
                </tbody>
            </table>
            
            <a href="pinjam.php" class="back-button">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.6.5/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.6.5/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.6.5/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.6.5/js/buttons.print.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        $(document).ready(function() {
            // Format tanggal untuk perbandingan (yyyy-mm-dd)
            $.fn.dataTable.ext.search.push(
                function(settings, data, dataIndex) {
                    var minDate = $('#min-date').val();
                    var maxDate = $('#max-date').val();
                    var dateColumn = data[1]; // Kolom kedua (indeks 1) berisi tanggal
                    
                    // Mengonversi format tanggal ke yyyy-mm-dd jika dalam format lain
                    var dateFormat = dateColumn;
                    
                    if (minDate === "" && maxDate === "") {
                        return true; // Tidak ada filter
                    }
                    if (minDate === "" && dateFormat <= maxDate) {
                        return true;
                    }
                    if (maxDate === "" && dateFormat >= minDate) {
                        return true;
                    }
                    if (dateFormat >= minDate && dateFormat <= maxDate) {
                        return true;
                    }
                    return false;
                }
            );
            
            // Inisialisasi DataTable dengan tombol ekspor
            var table = $('#mauexport').DataTable({
                dom: '<"d-flex justify-content-between align-items-center mb-3"Bf>rtip',
                buttons: [
                    {
                        extend: 'copy',
                        text: '<i class="fas fa-copy me-1"></i> Copy',
                        className: 'btn btn-primary'
                    },
                    {
                        extend: 'csv',
                        text: '<i class="fas fa-file-csv me-1"></i> CSV',
                        className: 'btn btn-info'
                    },
                    {
                        extend: 'excel',
                        text: '<i class="fas fa-file-excel me-1"></i> Excel',
                        className: 'btn btn-success'
                    },
                    {
                        extend: 'pdf',
                        text: '<i class="fas fa-file-pdf me-1"></i> PDF',
                        className: 'btn btn-danger'
                    },
                    {
                        extend: 'print',
                        text: '<i class="fas fa-print me-1"></i> Print',
                        className: 'btn btn-warning'
                    }
                ],
                // "order": [[1, "desc"]], // Urutkan berdasarkan kolom tanggal (indeks 1) secara descending
                "language": {
                    "lengthMenu": "Tampilkan _MENU_ data per halaman",
                    "zeroRecords": "Data tidak ditemukan",
                    "info": "Menampilkan halaman _PAGE_ dari _PAGES_",
                    "infoEmpty": "Tidak ada data tersedia",
                    "infoFiltered": "(difilter dari _MAX_ total data)",
                    "search": "Cari:",
                    "paginate": {
                        "first": "Pertama",
                        "last": "Terakhir",
                        "next": "Selanjutnya",
                        "previous": "Sebelumnya"
                    }
                },
                "responsive": true
            });
            
            // Event listener untuk tombol filter
            $('#filter-button').click(function() {
                table.draw();
            });

            // Event listener untuk tombol reset
            $('#reset-button').click(function() {
                $('#min-date').val('');
                $('#max-date').val('');
                table.draw();
            });
            
            // Menambahkan animasi hover pada tombol
            $('.dt-button').hover(
                function() { $(this).css('transform', 'translateY(-2px)'); },
                function() { $(this).css('transform', 'translateY(0)'); }
            );
        });
    </script>
</body>
</html>