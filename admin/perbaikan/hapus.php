<?php
session_start();
include '../../config/koneksi.php';

/* CEK LOGIN */
if(!isset($_SESSION['role'])){
    header('Location: ../../auth/login.php');
    exit;
}

/* KHUSUS ADMIN */
if($_SESSION['role'] != 'admin'){
    header('Location: ../../auth/login.php');
    exit;
}

/* AMBIL ID */
$id = $_GET['id'];

/* CEK DATA ADA / TIDAK */
$cek = mysqli_query($conn,"
SELECT * FROM perbaikan_aset
WHERE id_perbaikan='$id'
");

if(mysqli_num_rows($cek) == 0){

    echo "
    <script>

    alert('Data tidak ditemukan');

    window.location='index.php';

    </script>
    ";

    exit;
}

/* HAPUS DATA */
$hapus = mysqli_query($conn,"
DELETE FROM perbaikan_aset
WHERE id_perbaikan='$id'
");

if($hapus){

    echo "
    <script>

    alert('Data perbaikan berhasil dihapus');

    window.location='index.php';

    </script>
    ";

}else{

    echo "
    <script>

    alert('Data gagal dihapus');

    window.location='index.php';

    </script>
    ";

}
?>