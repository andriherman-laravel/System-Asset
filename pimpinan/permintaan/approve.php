<?php
session_start();

include '../../config/koneksi.php';

if($_SESSION['role'] != 'pimpinan'){
    header("Location: ../../auth/login.php");
    exit;
}

$id = $_GET['id'];

$query = mysqli_query($conn,"
UPDATE permintaan_aset
SET status='disetujui'
WHERE id_permintaan='$id'
");

if($query){

    echo "

    <script>

    alert('Permintaan berhasil disetujui');

    window.location='index.php';

    </script>

    ";

}else{

    echo mysqli_error($conn);

}
?>