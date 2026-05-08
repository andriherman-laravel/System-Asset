<?php
session_start();
include '../../config/koneksi.php';

if($_SESSION['role'] != 'admin'){
    header('Location: ../../auth/login.php');
    exit;
}

$id = $_GET['id'];

$data = mysqli_query($conn,
"SELECT * FROM aset WHERE id_aset='$id'");

$row = mysqli_fetch_assoc($data);

if(!$row){

    echo "
    <script>
        alert('Data tidak ditemukan');
        window.location='index.php';
    </script>
    ";

    exit;
}

/* UPDATE DATA */
if(isset($_POST['update'])){

    $kode_aset = $_POST['kode_aset'];
    $nama_aset = $_POST['nama_aset'];
    $kondisi   = $_POST['kondisi'];

    $update = mysqli_query($conn,"
    UPDATE aset SET

        kode_aset='$kode_aset',
        nama_aset='$nama_aset',
        kondisi='$kondisi'

    WHERE id_aset='$id'
    ");

    if($update){

        echo "
        <script>
            alert('Data aset berhasil diupdate');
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

<title>Edit Aset</title>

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

/* SIDEBAR */
.sidebar{
    width:260px;
    height:100vh;
    background:#0f172a;
    position:fixed;
    left:0;
    top:0;
    padding:25px 20px;
}

.sidebar .logo{
    color:white;
    font-size:24px;
    font-weight:bold;
    margin-bottom:40px;
    text-align:center;
}

.sidebar a{
    display:block;
    color:#cbd5e1;
    text-decoration:none;
    padding:14px 16px;
    border-radius:12px;
    margin-bottom:10px;
    transition:0.3s;
}

.sidebar a:hover{
    background:#1e293b;
    color:white;
    padding-left:20px;
}

.sidebar a.active{
    background:#2563eb;
    color:white;
}

/* MAIN */
.main-content{
    margin-left:280px;
    padding:30px;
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
    padding:12px;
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

<!-- SIDEBAR -->
<div class="sidebar">

    <div class="logo">
        ASSET APP
    </div>

    <a href="../dashboard.php">
        <i class="fa fa-home"></i>
        Dashboard
    </a>

    <a href="index.php" class="active">
        <i class="fa fa-box"></i>
        Data Aset
    </a>

    <a href="../ruangan/index.php">
        <i class="fa fa-building"></i>
        Data Ruangan
    </a>

    <a href="../perbaikan/index.php">
        <i class="fa fa-tools"></i>
        Perbaikan
    </a>

    <a href="../permintaan/index.php">
        <i class="fa fa-file-signature"></i>
        Permintaan
    </a>

    <a href="../../auth/logout.php"
    onclick="return confirm('Yakin ingin logout?')">

        <i class="fa fa-sign-out-alt"></i>
        Logout

    </a>

</div>

<!-- CONTENT -->
<div class="main-content">

<div class="row justify-content-center">

<div class="col-md-8">

<div class="form-card">

<h3 class="page-title">

    <i class="fa fa-edit"></i>

    Edit Data Aset

</h3>

<form method="POST">

<div class="mb-3">

<label class="mb-2">
Kode Aset
</label>

<input type="text"
name="kode_aset"
class="form-control"
value="<?= $row['kode_aset'] ?>"
required>

</div>

<div class="mb-3">

<label class="mb-2">
Nama Aset
</label>

<input type="text"
name="nama_aset"
class="form-control"
value="<?= $row['nama_aset'] ?>"
required>

</div>

<div class="mb-4">

<label class="mb-2">
Kondisi
</label>

<select name="kondisi"
class="form-select"
required>

<option value="Baik"
<?= ($row['kondisi'] == 'Baik') ? 'selected' : '' ?>>

Baik

</option>

<option value="Rusak"
<?= ($row['kondisi'] == 'Rusak') ? 'selected' : '' ?>>

Rusak

</option>

</select>

</div>

<button type="submit"
name="update"
class="btn btn-primary btn-custom">

    <i class="fa fa-save"></i>

    Update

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