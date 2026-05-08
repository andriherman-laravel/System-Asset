<?php
session_start();
include '../../config/koneksi.php';

if($_SESSION['role'] != 'admin'){
    header('Location: ../../auth/login.php');
    exit;
}

$id = $_GET['id'];

/* CEK DATA */
$cek = mysqli_query($conn,
"SELECT * FROM aset WHERE id_aset='$id'");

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
$hapus = mysqli_query($conn,
"DELETE FROM aset WHERE id_aset='$id'");

if($hapus){

    echo "
    <script>
        alert('Data aset berhasil dihapus');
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