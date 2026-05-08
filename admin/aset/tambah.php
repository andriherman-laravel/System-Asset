<?php
include '../../config/koneksi.php';

$kategori = mysqli_query($conn,
"SELECT * FROM kategori ORDER BY nama_kategori ASC");

$ruangan = mysqli_query($conn,
"SELECT * FROM ruangan ORDER BY nama_ruangan ASC");

if(isset($_POST['simpan'])){

    $kode = $_POST['kode_aset'];
    $nama = $_POST['nama_aset'];
    $id_kategori = $_POST['id_kategori'];
    $id_ruangan = $_POST['id_ruangan'];
    $kondisi = $_POST['kondisi'];

    $query = mysqli_query($conn,

    "INSERT INTO aset(
        kode_aset,
        nama_aset,
        id_kategori,
        id_ruangan,
        kondisi,
        tanggal_input
    )

    VALUES(
        '$kode',
        '$nama',
        '$id_kategori',
        '$id_ruangan',
        '$kondisi',
        NOW()
    )"

    );

    if($query){

        echo "
        <script>

        alert('Aset berhasil ditambahkan');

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

<title>Tambah Aset</title>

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
    height:50px;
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

<i class="fa fa-box"></i>

Tambah Aset

</h3>

<form method="POST">

<div class="mb-3">

<label class="mb-2">
Kode Aset
</label>

<input type="text"
name="kode_aset"
class="form-control"
placeholder="Masukkan kode aset..."
required>

</div>

<div class="mb-3">

<label class="mb-2">
Nama Aset
</label>

<input type="text"
name="nama_aset"
class="form-control"
placeholder="Masukkan nama aset..."
required>

</div>

<div class="mb-3">

<label class="mb-2">
Kategori
</label>

<select name="id_kategori"
class="form-select"
required>

<option value="">
-- Pilih Kategori --
</option>

<?php
while($k = mysqli_fetch_assoc($kategori)){
?>

<option value="<?= $k['id_kategori'] ?>">

<?= $k['nama_kategori'] ?>

</option>

<?php } ?>

</select>

</div>

<div class="mb-3">

<label class="mb-2">
Ruangan
</label>

<select name="id_ruangan"
class="form-select"
required>

<option value="">
-- Pilih Ruangan --
</option>

<?php
while($r = mysqli_fetch_assoc($ruangan)){
?>

<option value="<?= $r['id_ruangan'] ?>">

<?= $r['nama_ruangan'] ?>

</option>

<?php } ?>

</select>

</div>

<div class="mb-4">

<label class="mb-2">
Kondisi
</label>

<select name="kondisi"
class="form-select">

<option value="Baik">
Baik
</option>

<option value="Rusak">
Rusak
</option>

</select>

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