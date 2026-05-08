<?php
session_start();

include '../../config/koneksi.php';

if($_SESSION['role'] != 'pimpinan'){
    header("Location: ../../auth/login.php");
    exit;
}

/* PAGINATION */
$batas = 5;

$halaman = isset($_GET['halaman'])
? (int)$_GET['halaman']
: 1;

$halaman_awal =
($halaman > 1)
? ($halaman * $batas) - $batas
: 0;

/* SEARCH */
$cari = isset($_GET['cari'])
? $_GET['cari']
: '';

/* TOTAL DATA */
$query_total = mysqli_query($conn,"
SELECT
permintaan_aset.*,
users.nama

FROM permintaan_aset

LEFT JOIN users
ON permintaan_aset.id_user = users.id_user

WHERE
users.nama LIKE '%$cari%'
OR nama_barang LIKE '%$cari%'
OR alasan LIKE '%$cari%'
OR status LIKE '%$cari%'
");

$total_data =
mysqli_num_rows($query_total);

$total_halaman =
ceil($total_data / $batas);

/* QUERY DATA */
$data = mysqli_query($conn,"

SELECT
permintaan_aset.*,
users.nama

FROM permintaan_aset

LEFT JOIN users
ON permintaan_aset.id_user = users.id_user

WHERE
users.nama LIKE '%$cari%'
OR nama_barang LIKE '%$cari%'
OR alasan LIKE '%$cari%'
OR status LIKE '%$cari%'

ORDER BY id_permintaan DESC

LIMIT $halaman_awal, $batas

");

if(!$data){
    die(mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Approval Permintaan Aset</title>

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
    color:white;
}

.sidebar .logo{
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

/* CONTENT */
.main-content{
    margin-left:280px;
    padding:30px;
}

.header-box{
    background:linear-gradient(135deg,#0f172a,#1e293b);
    color:white;
    padding:25px;
    border-radius:20px;
    margin-bottom:25px;
}

.card-box{
    background:white;
    border-radius:20px;
    padding:25px;
    box-shadow:0 5px 15px rgba(0,0,0,0.05);
}

.table{
    vertical-align:middle;
}

.table th{
    background:#0f172a !important;
    color:white;
}

.badge-status{
    padding:8px 14px;
    border-radius:20px;
    font-size:12px;
}

.btn-action{
    border-radius:10px;
}

.search-box{
    width:300px;
}

/* PAGINATION */
.pagination .page-link{
    border:none;
    margin:0 4px;
    border-radius:10px;
    color:#0f172a;
}

.pagination .active .page-link{
    background:#2563eb;
    color:white;
}

</style>

</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">

    <div class="logo">
        ASSET APP
    </div>

    <a href="../index.php">
        <i class="fa fa-tools"></i>
        Perbaikan Aset
    </a>

    <a href="index.php" class="active">
        <i class="fa fa-file-signature"></i>
        Permintaan Aset
    </a>

    <a href="../../auth/logout.php"
    onclick="return confirm('Yakin ingin logout?')">

        <i class="fa fa-sign-out-alt"></i>
        Logout

    </a>

</div>

<!-- MAIN CONTENT -->
<div class="main-content">

<!-- HEADER -->
<div class="header-box">

    <h3 class="mb-1">

        <i class="fa fa-file-signature"></i>

        Approval Permintaan Aset

    </h3>

    <small>
        Monitoring dan approval permintaan aset
    </small>

</div>

<!-- CARD -->
<div class="card-box">

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">

    <h5 class="mb-0">
        Data Permintaan
    </h5>

    <form method="GET" class="d-flex">

        <input type="text"
        name="cari"
        class="form-control search-box"
        placeholder="Cari data..."
        value="<?= $cari ?>">

        <button type="submit"
        class="btn btn-primary ms-2">

            <i class="fa fa-search"></i>

        </button>

    </form>

</div>

<div class="table-responsive">

<table class="table table-hover"
id="tablePermintaan">

<thead>

<tr>

    <th>No</th>
    <th>User</th>
    <th>Nama Barang</th>
    <th>Jumlah</th>
    <th>Alasan</th>
    <th>Tanggal</th>
    <th>Status</th>
    <th width="220">Aksi</th>

</tr>

</thead>

<tbody>

<?php
$no = $halaman_awal + 1;

while($row = mysqli_fetch_assoc($data)){
?>

<tr>

<td><?= $no++ ?></td>

<td>

    <i class="fa fa-user text-secondary"></i>

    <?= $row['nama'] ?>

</td>

<td><?= $row['nama_barang'] ?></td>

<td><?= $row['jumlah'] ?></td>

<td><?= $row['alasan'] ?></td>

<td><?= $row['tanggal'] ?></td>

<td>

<?php
if($row['status'] == 'pending'){

    echo "
    <span class='badge bg-warning badge-status'>
        Pending
    </span>
    ";

}
elseif($row['status'] == 'disetujui'){

    echo "
    <span class='badge bg-success badge-status'>
        Disetujui
    </span>
    ";

}
else{

    echo "
    <span class='badge bg-danger badge-status'>
        Ditolak
    </span>
    ";

}
?>

</td>

<td>

<?php if($row['status'] == 'pending'){ ?>

<a href="approve.php?id=<?= $row['id_permintaan'] ?>"
class="btn btn-success btn-sm btn-action"
onclick="return confirm('Setujui permintaan ini?')">

    <i class="fa fa-check"></i>
    Approve

</a>

<a href="tolak.php?id=<?= $row['id_permintaan'] ?>"
class="btn btn-danger btn-sm btn-action"
onclick="return confirm('Tolak permintaan ini?')">

    <i class="fa fa-times"></i>
    Tolak

</a>

<?php }else{ ?>

<span class="text-muted">

<i class="fa fa-check-circle"></i>

Sudah diproses

</span>

<?php } ?>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

<!-- PAGINATION -->
<nav class="mt-4">

<ul class="pagination justify-content-center">

<?php if($halaman > 1){ ?>

<li class="page-item">

<a class="page-link"
href="?halaman=<?= $halaman-1 ?>&cari=<?= $cari ?>">

    Previous

</a>

</li>

<?php } ?>

<?php for($x = 1; $x <= $total_halaman; $x++){ ?>

<li class="page-item <?= ($x == $halaman) ? 'active' : '' ?>">

<a class="page-link"
href="?halaman=<?= $x ?>&cari=<?= $cari ?>">

<?= $x ?>

</a>

</li>

<?php } ?>

<?php if($halaman < $total_halaman){ ?>

<li class="page-item">

<a class="page-link"
href="?halaman=<?= $halaman+1 ?>&cari=<?= $cari ?>">

    Next

</a>

</li>

<?php } ?>

</ul>

</nav>

</div>

</div>

</body>
</html>