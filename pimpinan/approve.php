<?php
session_start();
include '../config/koneksi.php';

if($_SESSION['role'] != 'pimpinan'){
    header("Location: ../../auth/login.php");
    exit;
}

$id = $_GET['id'];

mysqli_query($conn,"
UPDATE perbaikan_aset 
SET status='diproses'
WHERE id_perbaikan='$id'
");

header("Location: index.php");
exit;
?>