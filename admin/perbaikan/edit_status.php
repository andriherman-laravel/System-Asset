<?php
session_start();
include '../../config/koneksi.php';

if($_SESSION['role'] != 'admin'){
    header("Location: ../../auth/login.php");
    exit;
}

$id = $_GET['id'];

// ambil data
$data = mysqli_query($conn,"
SELECT 
perbaikan_aset.*,
aset.nama_aset,
users.nama
FROM perbaikan_aset
LEFT JOIN aset 
ON perbaikan_aset.id_aset = aset.id_aset
LEFT JOIN users 
ON perbaikan_aset.id_user = users.id_user
WHERE id_perbaikan='$id'
");

$row = mysqli_fetch_assoc($data);

// 🚨 CEK APPROVE PIMPINAN
if($row['status'] == 'pending'){

    echo "
    <script>
        alert('Data belum diapprove pimpinan!');
        window.location='index.php';
    </script>
    ";

    exit;
}

if(isset($_POST['update'])){

    $status = $_POST['status'];

    mysqli_query($conn,"
        UPDATE perbaikan_aset 
        SET status='$status'
        WHERE id_perbaikan='$id'
    ");

    echo "
    <script>
        alert('Status berhasil diperbarui');
        window.location='index.php';
    </script>
    ";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>

<title>Edit Status</title>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>

body{
    background:#f1f5f9;
    font-family:Arial, Helvetica, sans-serif;
}

.form-card{
    background:white;
    padding:35px;
    border-radius:20px;
    box-shadow:0 5px 15px rgba(0,0,0,0.05);
}

.page-title{
    font-weight:bold;
    margin-bottom:25px;
}

.form-control,
.form-select{
    border-radius:12px;
    height:50px;
}

.btn-custom{
    border-radius:12px;
    padding:10px 20px;
}

.info-box{
    background:#f8fafc;
    padding:15px;
    border-radius:12px;
    margin-bottom:20px;
}

.label{
    font-size:13px;
    color:#64748b;
}

.value{
    font-weight:bold;
    color:#0f172a;
}

</style>

</head>

<body>

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-7">

<div class="form-card">

<h3 class="page-title">
    <i class="fa fa-edit"></i>
    Update Status Perbaikan
</h3>

<!-- INFO -->
<div class="info-box">

<div class="mb-2">
    <div class="label">Nama User</div>
    <div class="value"><?= $row['nama'] ?></div>
</div>

<div class="mb-2">
    <div class="label">Nama Aset</div>
    <div class="value"><?= $row['nama_aset'] ?></div>
</div>

<div>
    <div class="label">Kerusakan</div>
    <div class="value"><?= $row['deskripsi_kerusakan'] ?></div>
</div>

</div>

<form method="POST">

<div class="mb-4">

<label class="mb-2">
    Status Perbaikan
</label>

<select name="status"
class="form-select"
required>

    <option value="diproses"
    <?= $row['status'] == 'diproses' ? 'selected' : '' ?>>
        Diproses
    </option>

    <option value="selesai"
    <?= $row['status'] == 'selesai' ? 'selected' : '' ?>>
        Selesai
    </option>

</select>

</div>

<button type="submit"
name="update"
class="btn btn-primary btn-custom">

    <i class="fa fa-save"></i>
    Update Status

</button>

<a href="index.php"
class="btn btn-secondary btn-custom">

    <i class="fa fa-arrow-left"></i>
    Kembali

</a>

</form>

</div>

</div>

</div>

</div>

</body>
</html>