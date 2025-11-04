<?php
//membuat koneksi ke database
$conn = mysqli_connect("localhost", "root", "", "stockbarang");


//menambahkan barang stock
if (isset($_POST['addnewbarang'])) {
    $namabarang = $_POST['namabarang'];
    $size = $_POST['ukuran'];
    $deskripsi = $_POST['deskripsi'];
    $stockbarang = $_POST['stock'];
    $harga = $_POST['harga'];

    // Mengecek namabarang di database
    $cek = mysqli_query($conn, "SELECT * FROM stock WHERE ukuran = '$size' AND namabarang = '$namabarang'");
    $hitung = mysqli_num_rows($cek);
    if ($hitung < 1) {
        // Jika belum ada
        if (isset($_FILES['file']) && $_FILES['file']['error'] != UPLOAD_ERR_NO_FILE) {
            // Jika file gambar diunggah
            $allowed_ext = array('png', 'jpg', 'webp'); // Format gambar yang diizinkan
            $nama = $_FILES['file']['name']; // Mengambil nama gambar
            $dot = explode('.', $nama); // Memecah nama gambar untuk mengambil ekstensi gambar
            $ekstensi = strtolower(end($dot)); // Mengambil ekstensi gambar
            $ukuran = $_FILES['file']['size']; // Mengambil ukuran gambar
            $file_tmp = $_FILES['file']['tmp_name']; // Lokasi file sebelum di-upload

            // Penamaan file -> enkripsi (agar tidak ada nama file yang sama)
            $image = md5(uniqid($nama, true) . time()) . '.' . $ekstensi; // Menggabungkan nama file yang dienkripsi dengan ekstensi

            // Proses upload gambar
            if (in_array($ekstensi, $allowed_ext) === true) { // Validasi ekstensi gambar
                // Validasi ukuran gambar/file
                if ($ukuran < 15000000) {
                    move_uploaded_file($file_tmp, 'images/' . $image);

                    $addtotable = mysqli_query($conn, "INSERT INTO stock (namabarang, ukuran, deskripsi, stock, harga, image) VALUES ('$namabarang', '$size', '$deskripsi', '$stockbarang', '$harga', '$image')");
                    if ($addtotable) {
                        echo "Berhasil Menambahkan Barang";
                        header("location: stock.php");
                    } else {
                        echo "Gagal";
                    }
                } else {
                    // Jika file lebih dari 15MB
                    echo
                    '<script>
                    alert("Ukuran file terlalu besar");
                    window.location.stock="index.php";
                </script>';
                }
            } else {
                // Jika file bukan png atau jpg
                echo
                '<script>
                    alert("File harus png/jpg");
                    window.location.href="stock.php";
                </script>';
            }
        } else {
            // Jika tidak ada file gambar yang diunggah
            $addtotable = mysqli_query($conn, "INSERT INTO stock (namabarang, ukuran, deskripsi, stock, harga) VALUES ('$namabarang', '$size', '$deskripsi', '$stockbarang', '$harga')");
            if ($addtotable) {
                echo "Berhasil Menambahkan Barang";
                header("location: stock.php");
            } else {
                echo "Gagal";
            }
        }
    } else {
        // Jika sudah ada
        echo
        '<script>
            alert("Nama Barang Sudah Terdaftar");
            window.location.href="stock.php";
        </script>';
    }
}

//Edit barang stock
if (isset($_POST['updatebarang'])) {
    $idbarang = $_POST['idb'];
    $namabarang = $_POST['namabarang'];
    $ukuranprdk = $_POST['ukuran'];
    $deskripsi = $_POST['deskripsi'];
    $stock = $_POST['stock'];

    //menambahkakn gambar
    $allowed_ext = array('png', 'jpg'); //format gambar yang diizinkan
    $nama = $_FILES['file']['name']; // ngambil nama gambar
    $dot = explode('.', $nama); //memecah nama gambar < mengambil ekstensi gambar
    $ekstensi = strtolower(end($dot)); //mengambil ekstensi gambar
    $ukuran = $_FILES['file']['size']; //mengambil ukuran gambar
    $file_tmp = $_FILES['file']['tmp_name']; //lokasi file sebelum di upload

    //penamaan file -> enkripsi(agar tidak ada nama file yang sama)
    $image = md5(uniqid($nama, true) . time()) . '.' . $ekstensi; // menggabungkan nama file yang di enkripsi dgn ektensinya

    if ($ukuran == 0) {
        //jika tidak ingin mengubah gambar
        $update_barang = mysqli_query($conn, "UPDATE stock SET namabarang='$namabarang', ukuran='$ukuranprdk', deskripsi='$deskripsi', stock='$stock' WHERE idbarang='$idbarang'");

        if ($update_barang) {
            header('location: stock.php');
        } else {
            echo "Gagal Edit";
        }
    } else {
        //jika ingin mengubah gambar
        $update_barang = mysqli_query($conn, "UPDATE stock SET namabarang='$namabarang', ukuran='$ukuranprdk',deskripsi='$deskripsi', stock='$stock',image='$image' WHERE idbarang='$idbarang'");
        move_uploaded_file($file_tmp, 'images/' . $image);

        if ($update_barang) {
            header('location: stock.php');
        } else {
            echo "Gagal Edit";
        }
    }
}

//Hapus Barang stock
if (isset($_POST['hapusbarang'])) {
    $idbarang = $_POST['idb'];

    $gambar = mysqli_query($conn, "SELECT * FROM stock WHERE idbarang = '$idbarang'");
    $get = mysqli_fetch_array($gambar);
    $img = 'images/' . $get['image'];
    unlink($img);

    $hapus_barang = mysqli_query($conn, "DELETE FROM stock WHERE idbarang='$idbarang'");
    if ($hapus_barang) {
        header('location: stock.php');
    } else {
        echo "Gagal Menghapus Barang";
    }
}

//menambahkan barang masuk
if (isset($_POST['barangmasuk'])) {
    $id_barang = $_POST['barangnya'];
    $keterangan = $_POST['keterangan'];
    $qty = $_POST['qty'];


    $cek_stock = mysqli_query($conn, "SELECT * FROM stock WHERE idbarang='$id_barang'");
    $data_stock = mysqli_fetch_array($cek_stock);

    $ukuran = $data_stock['ukuran'];//mengambil ukuran dari tabel stock 
    $stock_sekarang = $data_stock['stock'];//mengambil stock dari tabel stock
    $stock_baru = $stock_sekarang + $qty; // Menambahkan jumlah barang yang masuk ke stok saat ini

    $addtomasuk = mysqli_query($conn, "INSERT INTO masuk (idbarang,ukuran,keterangan,qty) VALUES('$id_barang','$ukuran','$keterangan','$qty')"); // Menambahkan data barang masuk ke tabel masuk

    $update_stock = mysqli_query($conn, "UPDATE stock SET stock = '$stock_baru' WHERE idbarang='$id_barang'"); // Mengupdate stok barang di tabel stock
    if ($addtomasuk && $update_stock) {
        header('location: masuk.php');
    } else {
        echo 'Gagal';
    }
}

//mengubah data barang masuk
if (isset($_POST['editbarangmasuk'])) { 
    $idb = $_POST['idb'];
    $idm = $_POST['idm'];
    $keterangan = $_POST['keterangan'];
    $qty = $_POST['qty'];

    $lihatstock = mysqli_query($conn, "SELECT * FROM stock WHERE idbarang = '$idb'"); //melihat data stock
    $stocknya = mysqli_fetch_array($lihatstock); //mengambil data stock
    $stockskrng = $stocknya['stock']; //mengambil stock saat ini

    $lihatqty = mysqli_query($conn, "SELECT *FROM masuk WHERE idmasuk = '$idm'"); //melihat data qty
    $qtynya = mysqli_fetch_array($lihatqty); //mengambil data qty
    $qtyskrng = $qtynya['qty']; //mengambil qty saat ini

    if ($qty > $qtyskrng) {
        // jumlah barang yang baru diperbarui ($qty) lebih besar daripada jumlah barang sebelumnya
        $selisih = $qty - $qtyskrng;
        $kurangin = $stockskrng + $selisih;
        $kurangistock = mysqli_query($conn, "UPDATE stock SET stock = '$kurangin' WHERE idbarang = '$idb'"); //mengurangi stock
        $updatenya = mysqli_query($conn, "UPDATE masuk SET qty = '$qty', keterangan = '$keterangan' WHERE idmasuk = '$idm'"); //mengupdate data barang masuk

        if ($kurangistock && $updatenya) {
            header('location: masuk.php');
        } else {
            echo "Gagal";
        }
    } else {
        // jika jumlah barang yang baru diinput ($qty) lebih kecil atau sama dengan jumlah barang sebelumnya
        $selisih = $qtyskrng - $qty; //menghitung selisih qty
        $kurangin = $stockskrng - $selisih; //menghitung stock
        $kurangistock = mysqli_query($conn, "UPDATE stock SET stock = '$kurangin' WHERE idbarang = '$idb'"); //mengurangi stock
        $updatenya = mysqli_query($conn, "UPDATE masuk SET qty = '$qty', keterangan = '$keterangan' WHERE idmasuk = '$idm'"); //mengupdate data barang masuk

        if ($kurangistock && $updatenya) {
            header('location: masuk.php');
        } else {
            echo "Gagal";
        }
    }
}


//Menghapus Barang Masuk
if (isset($_POST['hapusbarangmasuk'])) {
    $idb = $_POST['idb'];
    $idm = $_POST['idm'];
    $qty = $_POST['qty'];

    $getdatastock = mysqli_query($conn, "SELECT * FROM stock WHERE idbarang = '$idb'");
    $data = mysqli_fetch_array($getdatastock);
    $stock = $data['stock'];
    

    $selisih = $stock - $qty;

    $update = mysqli_query($conn, "UPDATE stock SET stock = '$selisih' WHERE idbarang = '$idb'");
    $hapusdata = mysqli_query($conn, "DELETE FROM masuk WHERE idmasuk = '$idm'");

    if ($update && $hapusdata) {
        header('location: masuk.php');
    } else {
        echo "Data gagal dihapus";
    }
}



//menambahkan barang keluar
if (isset($_POST['addbarangkeluar'])) {
    $id_barang = $_POST['barangkeluar'];
    $qty = $_POST['qty'];
    $penerima = $_POST['penerima'];

    $cek_stock = mysqli_query($conn, "SELECT * FROM stock WHERE idbarang='$id_barang'");
    $data_stock = mysqli_fetch_array($cek_stock);
    
    $ukuranprdk = $data_stock['ukuran'];
    $stock_sekarang = $data_stock['stock'];

    if ($stock_sekarang >= $qty) {
        //kalau barang cukup
        $stock_baru = $stock_sekarang - $qty;

        $addtokeluar = mysqli_query($conn, " INSERT INTO keluar (idbarang,ukuran,penerima,qty) VALUES('$id_barang','$ukuranprdk','$penerima','$qty')");
        $update_stock = mysqli_query($conn, "UPDATE stock SET stock = '$stock_baru' WHERE idbarang='$id_barang'");

        if ($addtokeluar && $update_stock) {
            header('location: keluar.php');
        } else {
            echo 'Gagal';
        }
        //kalau barang tidak cukup
    } else {
        echo
        '<script>
        alert("Stock Barang Tidak Cukup");
        window.location.href="keluar.php";
        </script>';
    }
}





//Mengubah data barang keluar
if (isset($_POST['editbarangkeluar'])) {
    $idk = $_POST['idk'];
    $idb = $_POST['idb'];
    $penerima = $_POST['penerima'];
    $qty = $_POST['qty'];//qty baru inputan user

    //Mengambil stock saat ini
    $lihatstock = mysqli_query($conn, "SELECT * FROM stock WHERE idbarang = '$idb'");
    $data = mysqli_fetch_array($lihatstock);
    $stock = $data['stock'];

    //Qty barang keluar saat ini
    $lihatqty = mysqli_query($conn, "SELECT * FROM keluar WHERE idkeluar = '$idk'");
    $dataqty = mysqli_fetch_array($lihatqty);
    $qtyskrng = $dataqty['qty'];

    if ($qty > $qtyskrng) {
        $selisih = $qty - $qtyskrng;
        $kurangin = $stock - $selisih;

        if($selisih<=$stock){
            $kurangistock = mysqli_query($conn, "UPDATE stock SET stock = '$kurangin' WHERE idbarang = '$idb'");
        $updatenya = mysqli_query($conn, "UPDATE keluar SET qty = '$qty', penerima = '$penerima' WHERE idkeluar = '$idk'");

        if ($kurangistock && $updatenya) {
            header('location: keluar.php');
        } else {
            echo "Gagal Mengubah Data Barang Keluar";
        }
        }else{
            echo
            '<script>
                alert("Stock Barang Tidak Cukup!");
                window.location.href="keluar.php";
            </script>';
        }
        
    } else {
        $selisih = $qtyskrng - $qty;
        $kurangin = $stock + $selisih;
        $kurangistock = mysqli_query($conn, "UPDATE stock SET stock = '$kurangin' WHERE idbarang = '$idb'");
        $update = mysqli_query($conn, "UPDATE keluar SET qty = '$qty', penerima = '$penerima' WHERE idkeluar = '$idk'");

        if ($kurangistock && $update) {
            header('location: keluar.php');
        } else {
            echo "Gagal Mengubah Data Barang Keluar";
        }
    }
}

//Menghapus Barang Keluar
if (isset($_POST['hapusbarangkeluar'])) {
    $idb = $_POST['idb'];
    $idk = $_POST['idk'];
    $qty = $_POST['qty'];

    $getdatastock = mysqli_query($conn, "SELECT * FROM stock WHERE idbarang = '$idb'");
    $data = mysqli_fetch_array($getdatastock);
    $stock = $data['stock'];

    $selisih = $stock + $qty;

    $update = mysqli_query($conn, "UPDATE stock SET stock = '$selisih' WHERE idbarang = '$idb'");
    $hapusdata = mysqli_query($conn, "DELETE FROM keluar WHERE idkeluar = '$idk'");

    if ($update && $hapusdata) {
        header('location: keluar.php');
    } else {
        echo "Data gagal dihapus";
    }
}



// Peminjaman Barang
if(isset($_POST['pinjam'])){
    $idbarang = $_POST['barangpinjam']; // Mengambil id barang
    $qty = $_POST['qty'];  // Mengambil jumlah qty
    $peminjam = $_POST['peminjam']; // Mengambil nama penerima

    // Ambil stok saat ini
    $stock_skrg = mysqli_query($conn, "SELECT * FROM stock WHERE idbarang='$idbarang'");
    $stock_nya = mysqli_fetch_array($stock_skrg);
    $stock = $stock_nya['stock']; // Stok saat ini
    $ukuranprdk = $stock_nya['ukuran']; // Mengambil ukuran dari tabel produk

    // Cek apakah stok mencukupi
    if ($qty > $stock) {
        echo '<script>
                alert("Stok barang tidak mencukupi!");
                window.location.href="pinjam.php";
              </script>';
    } else {
        // Kurangi stok
        $stock_baru = $stock - $qty;

        // Tambah data peminjaman
        $tambah = mysqli_query($conn, "INSERT INTO peminjaman (idbarang, ukuran, qty, peminjam) VALUES ('$idbarang', '$ukuranprdk', '$qty', '$peminjam')");

        // Kurangi stok di tabel stock
        $kurangistock = mysqli_query($conn, "UPDATE stock SET stock = '$stock_baru' WHERE idbarang = '$idbarang'");

        if($tambah && $kurangistock){
            echo '<script>
                    alert("Peminjaman berhasil!");
                    window.location.href="pinjam.php";
                  </script>';
        } else {
            echo '<script>
                    alert("Peminjaman gagal, coba lagi!");
                    window.location.href="pinjam.php";
                  </script>';
        }
    }
}


//menyelesaikan pinjaman
if(isset($_POST['selesai'])){
    $idpinjam = $_POST['idp'];
    $idbarang = $_POST['idb'];

    //update status 
    $update_status = mysqli_query($conn, "UPDATE peminjaman SET status='Kembali' WHERE idpeminjaman='$idpinjam'");

     //ambil stock skrg
     $stock_skrg = mysqli_query($conn, "SELECT * FROM stock WHERE idbarang='$idbarang'");
     $stock_nya = mysqli_fetch_array($stock_skrg);
     $stock = $stock_nya['stock']; // ini valuenya

     //ambil qty dari idpeminjaman
     $qty_skrg = mysqli_query($conn, "SELECT * FROM peminjaman WHERE idpeminjaman='$idpinjam'");
     $qty_nya = mysqli_fetch_array($qty_skrg);
     $qty_saat_ini = $qty_nya['qty']; // ini valuenya
 
     //kurangin stock
     $stock_baru =$stock+$qty_saat_ini;

     //kembalikan stocknya
     $new_stock = mysqli_query($conn, "UPDATE stock SET stock='$stock_baru' WHERE idbarang='$idbarang'");
    
     if($update_status&&$new_stock){
        echo
        '<script>
            alert("Barang Sudah dikembalikan");
            window.location.href="pinjam.php";
        </script>';
     }else{
        echo
        '<script>
            alert("Gagal");
            window.location.href="pinjam.php";
        </script>';
     }
}

?>