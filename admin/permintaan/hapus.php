<?php
session_start();
include '../../config/koneksi.php';

if($_SESSION['role'] != 'admin'){
    header('Location: ../../auth/login.php');
    exit;
}

$id = $_GET['id'];

mysqli_query($conn,"
DELETE FROM permintaan_aset
WHERE id_permintaan='$id'
");

echo "
<script>
    alert('Data berhasil dihapus');
    window.location='index.php';
</script>
";
?>