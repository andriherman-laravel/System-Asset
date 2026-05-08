<?php
session_start();
include '../../config/koneksi.php';

if($_SESSION['role'] != 'admin'){
    header('Location: ../../auth/login.php');
    exit;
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

$data_total = mysqli_query($conn,
"SELECT * FROM aset");

$total_data =
mysqli_num_rows($data_total);

$total_halaman =
ceil($total_data / $batas);

$data = mysqli_query($conn,
"SELECT * FROM aset
ORDER BY id_aset DESC
LIMIT $halaman_awal, $batas");

?>

<!DOCTYPE html>
<html>
<head>

<title>Data Aset</title>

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

.sidebar h3{
    color:white;
    text-align:center;
    margin-bottom:40px;
    font-weight:bold;
}

.sidebar a{
    display:block;
    color:#cbd5e1;
    padding:14px 18px;
    margin-bottom:10px;
    border-radius:12px;
    text-decoration:none;
    transition:0.3s;
}

.sidebar a:hover{
    background:#1e293b;
    color:white;
    padding-left:24px;
}

.sidebar a.active{
    background:#2563eb;
    color:white;
}

/* MAIN */

.main-content{
    margin-left:260px;
    padding:30px;
}

.topbar{
    background:white;
    padding:25px;
    border-radius:20px;
    margin-bottom:25px;
    box-shadow:0 5px 15px rgba(0,0,0,0.05);
}

.card-custom{
    background:white;
    border-radius:20px;
    padding:25px;
    box-shadow:0 5px 15px rgba(0,0,0,0.05);
}

.table{
    vertical-align:middle;
}

.table thead{
    background:#0f172a;
    color:white;
}

.btn-custom{
    border-radius:12px;
    padding:10px 18px;
}

.badge-kondisi{
    padding:8px 14px;
    border-radius:20px;
    font-size:12px;
}

.search-box{
    width:300px;
    border-radius:12px;
}

/* PAGINATION */

.pagination .page-link{
    border:none;
    margin:0 4px;
    border-radius:10px !important;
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

    <h3>
        ASSET APP
    </h3>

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
        Ruangan
    </a>

    <a href="../perbaikan/index.php">
        <i class="fa fa-tools"></i>
        Perbaikan
    </a>

    <a href="../permintaan/index.php">
        <i class="fa fa-file-signature"></i>
        Permintaan
    </a>

    <a href="../../auth/logout.php">
        <i class="fa fa-sign-out-alt"></i>
        Logout
    </a>

</div>

<!-- MAIN CONTENT -->

<div class="main-content">

    <!-- TOPBAR -->

    <div class="topbar d-flex justify-content-between align-items-center">

        <div>

            <h4 class="mb-1">
                Data Aset
            </h4>

            <small class="text-muted">
                Kelola seluruh data aset perusahaan
            </small>

        </div>

        <a href="tambah.php"
        class="btn btn-primary btn-custom">

            <i class="fa fa-plus"></i>
            Tambah Aset

        </a>

    </div>

    <!-- CARD -->

    <div class="card-custom">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <h5 class="mb-0">
                List Aset
            </h5>

            <input type="text"
            id="searchInput"
            class="form-control search-box"
            placeholder="Cari aset...">

        </div>

        <!-- TABLE -->

        <div class="table-responsive">

            <table class="table table-hover"
            id="tableAset">

                <thead>

                    <tr>

                        <th>No</th>
                        <th>Kode Aset</th>
                        <th>Nama Aset</th>
                        <th>Kondisi</th>
                        <th width="180">
                            Aksi
                        </th>

                    </tr>

                </thead>

                <tbody>

                <?php
                $no = $halaman_awal + 1;

                while($row = mysqli_fetch_assoc($data)){
                ?>

                <tr>

                    <td>
                        <?= $no++ ?>
                    </td>

                    <td>
                        <?= $row['kode_aset'] ?>
                    </td>

                    <td>
                        <?= $row['nama_aset'] ?>
                    </td>

                    <td>

                    <?php
                    if($row['kondisi'] == 'Baik'){
                        echo "
                        <span class='badge bg-success badge-kondisi'>
                            Baik
                        </span>
                        ";
                    }else{
                        echo "
                        <span class='badge bg-danger badge-kondisi'>
                            Rusak
                        </span>
                        ";
                    }
                    ?>

                    </td>

                    <td>

                        <a href="edit.php?id=<?= $row['id_aset'] ?>"
                        class="btn btn-warning btn-sm">

                            <i class="fa fa-edit"></i>

                        </a>

                        <a href="hapus.php?id=<?= $row['id_aset'] ?>"
                        class="btn btn-danger btn-sm"
                        onclick="return confirm('Yakin hapus data?')">

                            <i class="fa fa-trash"></i>

                        </a>

                    </td>

                </tr>

                <?php } ?>

                </tbody>

            </table>

        </div>

        <!-- PAGINATION -->

        <div class="d-flex justify-content-between align-items-center mt-4">

            <small class="text-muted">
                Total Data :
                <?= $total_data ?>
            </small>

            <nav>

                <ul class="pagination mb-0">

                    <?php if($halaman > 1){ ?>

                    <li class="page-item">

                        <a class="page-link"
                        href="?halaman=<?= $halaman - 1 ?>">

                            <i class="fa fa-angle-left"></i>

                        </a>

                    </li>

                    <?php } ?>

                    <?php
                    for($x=1; $x<=$total_halaman; $x++){
                    ?>

                    <li class="page-item <?= ($x == $halaman) ? 'active' : '' ?>">

                        <a class="page-link"
                        href="?halaman=<?= $x ?>">

                            <?= $x ?>

                        </a>

                    </li>

                    <?php } ?>

                    <?php if($halaman < $total_halaman){ ?>

                    <li class="page-item">

                        <a class="page-link"
                        href="?halaman=<?= $halaman + 1 ?>">

                            <i class="fa fa-angle-right"></i>

                        </a>

                    </li>

                    <?php } ?>

                </ul>

            </nav>

        </div>

    </div>

</div>

<!-- SEARCH -->

<script>

const searchInput =
document.getElementById('searchInput');

searchInput.addEventListener('keyup', function(){

    let filter =
    searchInput.value.toLowerCase();

    let rows =
    document.querySelectorAll('#tableAset tbody tr');

    rows.forEach(row => {

        let text =
        row.innerText.toLowerCase();

        row.style.display =
        text.includes(filter)
        ? ''
        : 'none';

    });

});

</script>

</body>
</html>