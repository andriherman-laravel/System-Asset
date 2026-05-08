<?php
session_start();
include '../../config/koneksi.php';

if($_SESSION['role'] != 'admin'){
    header('Location: ../../auth/login.php');
    exit;
}

$id = $_GET['id'];

$data = mysqli_query($conn,"
SELECT * FROM permintaan_aset
WHERE id_permintaan='$id'
");

$row = mysqli_fetch_assoc($data);

if(isset($_POST['update'])){

    $nama_barang = $_POST['nama_barang'];
    $jumlah      = $_POST['jumlah'];
    $alasan      = $_POST['alasan'];
    $tanggal     = $_POST['tanggal'];

    mysqli_query($conn,"
    UPDATE permintaan_aset SET
        nama_barang='$nama_barang',
        jumlah='$jumlah',
        alasan='$alasan',
        tanggal='$tanggal'
    WHERE id_permintaan='$id'
    ");

    echo "
    <script>
        alert('Data berhasil diupdate');
        window.location='index.php';
    </script>
    ";
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Permintaan</title>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>

body{
    background:#f1f5f9;
    font-family:Arial, Helvetica, sans-serif;
}

.card-custom{
    background:white;
    border-radius:20px;
    padding:30px;
    box-shadow:0 5px 15px rgba(0,0,0,0.05);
}

.btn-custom{
    border-radius:12px;
}

.badge-status{
    padding:8px 15px;
    border-radius:20px;
    font-size:12px;
}

</style>

</head>

<body>

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-8">

<div class="card-custom">

<h3 class="mb-4">
    <i class="fa fa-edit"></i>
    Edit Permintaan
</h3>

<form method="POST">

<div class="mb-3">

<label>Nama Barang</label>

<input type="text"
name="nama_barang"
class="form-control"
value="<?= $row['nama_barang'] ?>"
required>

</div>

<div class="mb-3">

<label>Jumlah</label>

<input type="number"
name="jumlah"
class="form-control"
value="<?= $row['jumlah'] ?>"
required>

</div>

<div class="mb-3">

<label>Alasan</label>

<textarea name="alasan"
class="form-control"
rows="4"
required><?= $row['alasan'] ?></textarea>

</div>

<div class="mb-3">

<label>Tanggal</label>

<input type="date"
name="tanggal"
class="form-control"
value="<?= $row['tanggal'] ?>"
required>

</div>

<!-- STATUS READONLY -->
<div class="mb-4">

<label>Status</label>

<?php
$status = $row['status'];

if($status == 'pending'){
    $badge = 'warning';
}
elseif($status == 'disetujui'){
    $badge = 'success';
}
else{
    $badge = 'danger';
}
?>

<div class="mt-2">

<span class="badge bg-<?= $badge ?> badge-status">
    <?= ucfirst($status) ?>
</span>

</div>

<small class="text-muted">
Status hanya bisa diubah oleh pimpinan melalui approve / tolak.
</small>

</div>

<button type="submit"
name="update"
class="btn btn-primary btn-custom">

    <i class="fa fa-save"></i>
    Update

</button>

<a href="index.php"
class="btn btn-secondary btn-custom">

    Kembali

</a>

</form>

</div>

</div>

</div>

</div>

</body>
</html>