<?php
session_start();

include '../../config/koneksi.php';

if($_SESSION['role'] != 'admin'){
    header('Location: ../../auth/login.php');
    exit;
}

$user = mysqli_query($conn,"
SELECT * FROM users
ORDER BY nama ASC
");

if(isset($_POST['simpan'])){

    $id_user = $_POST['id_user'];
    $nama_barang = $_POST['nama_barang'];
    $jumlah = $_POST['jumlah'];
    $alasan = $_POST['alasan'];

    $query = mysqli_query($conn,"
    INSERT INTO permintaan_aset(

        id_user,
        nama_barang,
        jumlah,
        alasan,
        tanggal,
        status

    )

    VALUES(

        '$id_user',
        '$nama_barang',
        '$jumlah',
        '$alasan',
        NOW(),
        'pending'

    )
    ");

    if($query){

        echo "

        <script>

        alert('Permintaan berhasil ditambahkan');

        window.location='index.php';

        </script>

        ";

    }else{

        echo mysqli_error($conn);

    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Tambah Permintaan</title>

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

.form-card{
    background:white;
    padding:35px;
    border-radius:20px;
    box-shadow:0 5px 15px rgba(0,0,0,0.05);
}

.form-control,
.form-select{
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

<i class="fa fa-file-signature"></i>

Tambah Permintaan Aset

</h3>

<form method="POST">

<div class="mb-3">

<label class="mb-2">
Pilih User
</label>

<select name="id_user"
class="form-select"
required>

<option value="">
-- Pilih User --
</option>

<?php
while($u = mysqli_fetch_assoc($user)){
?>

<option value="<?= $u['id_user'] ?>">

<?= $u['nama'] ?>

</option>

<?php } ?>

</select>

</div>

<div class="mb-3">

<label class="mb-2">
Nama Barang
</label>

<input type="text"
name="nama_barang"
class="form-control"
placeholder="Masukkan nama barang..."
required>

</div>

<div class="mb-3">

<label class="mb-2">
Jumlah
</label>

<input type="number"
name="jumlah"
class="form-control"
placeholder="Masukkan jumlah..."
required>

</div>

<div class="mb-4">

<label class="mb-2">
Alasan Permintaan
</label>

<textarea
name="alasan"
class="form-control"
rows="5"
placeholder="Masukkan alasan permintaan..."
required></textarea>

</div>

<button type="submit"
name="simpan"
class="btn btn-primary btn-custom">

<i class="fa fa-save"></i>

Simpan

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