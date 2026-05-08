<?php
session_start();
include '../../config/koneksi.php';

if($_SESSION['role'] != 'admin'){
    header('Location: ../../auth/login.php');
    exit;
}

$aset = mysqli_query($conn, "SELECT * FROM aset ORDER BY nama_aset ASC");
$user = mysqli_query($conn, "SELECT * FROM users ORDER BY nama ASC");

if(isset($_POST['simpan'])){

    $id_aset = $_POST['id_aset'];
    $id_user = $_POST['id_user'];
    $deskripsi_kerusakan = $_POST['deskripsi_kerusakan'];

    // ❗ STATUS HARUS OTOMATIS
    $status = 'pending';

    $query = mysqli_query($conn,
    "INSERT INTO perbaikan_aset(
        id_aset,
        id_user,
        deskripsi_kerusakan,
        tanggal_lapor,
        status
    )
    VALUES(
        '$id_aset',
        '$id_user',
        '$deskripsi_kerusakan',
        NOW(),
        '$status'
    )");

    if($query){
        echo "<script>
            alert('Data perbaikan berhasil ditambahkan');
            window.location='index.php';
        </script>";
    }else{
        echo mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Tambah Perbaikan</title>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
body{
    background:#f1f5f9;
    font-family:Arial;
}
.form-card{
    background:white;
    padding:35px;
    border-radius:20px;
    box-shadow:0 5px 15px rgba(0,0,0,0.05);
}
.form-control, .form-select{
    border-radius:12px;
}
.btn-custom{
    border-radius:12px;
    padding:12px 20px;
}
.page-title{
    font-weight:bold;
    margin-bottom:25px;
}
</style>

</head>
<body>

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-8">

<div class="form-card">

<h3 class="page-title">
<i class="fa fa-tools"></i> Tambah Perbaikan
</h3>

<form method="POST">

<!-- ASSET -->
<div class="mb-3">
<label class="mb-2">Pilih Aset</label>
<select name="id_aset" class="form-select" required>
    <option value="">-- Pilih Aset --</option>
    <?php while($a = mysqli_fetch_assoc($aset)){ ?>
        <option value="<?= $a['id_aset'] ?>">
            <?= $a['nama_aset'] ?>
        </option>
    <?php } ?>
</select>
</div>

<!-- USER -->
<div class="mb-3">
<label class="mb-2">Pilih User</label>
<select name="id_user" class="form-select" required>
    <option value="">-- Pilih User --</option>
    <?php while($u = mysqli_fetch_assoc($user)){ ?>
        <option value="<?= $u['id_user'] ?>">
            <?= $u['nama'] ?>
        </option>
    <?php } ?>
</select>
</div>

<!-- DESKRIPSI -->
<div class="mb-3">
<label class="mb-2">Deskripsi Kerusakan</label>
<textarea name="deskripsi_kerusakan"
class="form-control"
rows="5"
placeholder="Masukkan deskripsi kerusakan..."
required></textarea>
</div>

<!-- BUTTON -->
<button type="submit"
name="simpan"
class="btn btn-primary btn-custom">

<i class="fa fa-save"></i> Simpan
</button>

<a href="index.php"
class="btn btn-secondary btn-custom">
<i class="fa fa-arrow-left"></i> Kembali
</a>

</form>

</div>

</div>

</div>

</div>

</body>
</html>