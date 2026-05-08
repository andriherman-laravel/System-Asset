<?php
session_start();
include '../../config/koneksi.php';

if(!isset($_SESSION['role'])){
    header('Location: ../../auth/login.php');
    exit;
}

if($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'pimpinan'){
    header('Location: ../../auth/login.php');
    exit;
}

/* =========================
   SEARCH
========================= */
$search = isset($_GET['search'])
? mysqli_real_escape_string($conn, $_GET['search'])
: '';

$where = "";

if($search != ''){
    $where = "WHERE
    users.nama LIKE '%$search%'
    OR aset.nama_aset LIKE '%$search%'
    OR perbaikan_aset.deskripsi_kerusakan LIKE '%$search%'
    OR perbaikan_aset.status LIKE '%$search%'";
}

/* =========================
   PAGINATION
========================= */
$batas = 5;

$halaman = isset($_GET['halaman'])
? (int)$_GET['halaman']
: 1;

$halaman_awal =
($halaman > 1)
? ($halaman * $batas) - $batas
: 0;

/* TOTAL DATA */
$total_query = mysqli_query($conn,"
SELECT perbaikan_aset.*
FROM perbaikan_aset

LEFT JOIN aset
ON perbaikan_aset.id_aset = aset.id_aset

LEFT JOIN users
ON perbaikan_aset.id_user = users.id_user

$where
");

$total_data = mysqli_num_rows($total_query);

$total_halaman =
ceil($total_data / $batas);

/* QUERY DATA */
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

$where

ORDER BY id_perbaikan DESC

LIMIT $halaman_awal, $batas
");
?>

<!DOCTYPE html>
<html lang="id">
<head>

<title>Data Perbaikan</title>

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
    overflow-y:auto;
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

.header-box{
    background:linear-gradient(135deg,#0f172a,#1e293b);
    color:white;
    padding:25px;
    border-radius:20px;
    margin-bottom:25px;
}

.card-custom{
    background:white;
    border-radius:20px;
    padding:25px;
    box-shadow:0 5px 15px rgba(0,0,0,0.05);
}

.table thead{
    background:#0f172a;
    color:white;
}

.table{
    vertical-align:middle;
}

.badge-status{
    padding:8px 15px;
    border-radius:20px;
    font-size:12px;
}

.btn-custom{
    border-radius:12px;
}

.text-small{
    font-size:13px;
    color:#cbd5e1;
}

.search-box{
    border-radius:12px;
    padding:10px 15px;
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

    <a href="../dashboard.php">
        <i class="fa fa-home"></i>
        Dashboard
    </a>

    <a href="../aset/index.php">
        <i class="fa fa-box"></i>
        Data Aset
    </a>

    <a href="../ruangan/index.php">
        <i class="fa fa-building"></i>
        Data Ruangan
    </a>

    <a href="../kategori/index.php">
        <i class="fa fa-tags"></i>
        Kategori
    </a>

    <a href="../perbaikan/index.php"
    class="active">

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

<!-- MAIN CONTENT -->
<div class="main-content">

<!-- HEADER -->
<div class="header-box d-flex justify-content-between align-items-center">

    <div>

        <h3 class="mb-1">

            <i class="fa fa-tools"></i>

            Data Perbaikan

        </h3>

        <div class="text-small">
            Monitoring Perbaikan Aset
        </div>

    </div>

    <?php if($_SESSION['role'] == 'admin'){ ?>

    <a href="tambah.php"
    class="btn btn-light btn-custom">

        <i class="fa fa-plus"></i>
        Tambah Data

    </a>

    <?php } ?>

</div>

<!-- CARD -->
<div class="card-custom">

<!-- SEARCH -->
<div class="d-flex justify-content-between align-items-center mb-4">

    <h5 class="mb-0">
        List Data Perbaikan
    </h5>

    <form method="GET" class="d-flex">

        <input type="text"
        name="search"
        class="form-control search-box me-2"
        placeholder="Cari data..."
        value="<?= $search ?>">

        <button class="btn btn-primary btn-custom">

            <i class="fa fa-search"></i>

        </button>

    </form>

</div>

<div class="table-responsive">

<table class="table table-hover align-middle">

<thead>

<tr>

    <th>No</th>
    <th>User</th>
    <th>Aset</th>
    <th>Kerusakan</th>
    <th>Tanggal</th>
    <th>Status</th>

    <?php if($_SESSION['role'] == 'admin'){ ?>

    <th width="150">
        Aksi
    </th>

    <?php } ?>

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

<td>

    <i class="fa fa-box text-primary"></i>

    <?= $row['nama_aset'] ?>

</td>

<td>
<?= $row['deskripsi_kerusakan'] ?>
</td>

<td>

<?= date('d-m-Y',
strtotime($row['tanggal_lapor'])) ?>

</td>

<td>

<?php if($row['status'] == 'pending'){ ?>

    <span class="badge bg-warning badge-status">
        Pending
    </span>

<?php }elseif($row['status'] == 'diproses'){ ?>

    <span class="badge bg-primary badge-status">
        Diproses
    </span>

<?php }else{ ?>

    <span class="badge bg-success badge-status">
        Selesai
    </span>

<?php } ?>

</td>

<?php if($_SESSION['role'] == 'admin'){ ?>

<td>

    <a href="edit_status.php?id=<?= $row['id_perbaikan'] ?>"
    class="btn btn-warning btn-sm btn-custom">

        <i class="fa fa-edit"></i>

    </a>

    <a href="hapus.php?id=<?= $row['id_perbaikan'] ?>"
    class="btn btn-danger btn-sm btn-custom"
    onclick="return confirm('Hapus data ini?')">

        <i class="fa fa-trash"></i>

    </a>

</td>

<?php } ?>

</tr>

<?php } ?>

<?php if(mysqli_num_rows($data) == 0){ ?>

<tr>

<td colspan="7" class="text-center text-muted py-4">

    Data tidak ditemukan

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

<!-- PAGINATION -->
<nav class="mt-4">

<ul class="pagination justify-content-center">

<?php for($x = 1; $x <= $total_halaman; $x++){ ?>

<li class="page-item <?= ($x == $halaman) ? 'active' : '' ?>">

<a class="page-link"
href="?halaman=<?= $x ?>&search=<?= $search ?>">

<?= $x ?>

</a>

</li>

<?php } ?>

</ul>

</nav>

</div>

</div>

</body>
</html>