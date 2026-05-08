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

/* TOTAL DATA */
$total_data = mysqli_num_rows(
mysqli_query($conn,"SELECT * FROM permintaan_aset")
);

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

<title>Data Permintaan Aset</title>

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

.sidebar{
    width:250px;
    height:100vh;
    background:#0f172a;
    position:fixed;
    left:0;
    top:0;
    padding-top:20px;
}

.sidebar h3{
    color:white;
    text-align:center;
    margin-bottom:30px;
}

.sidebar a{
    display:block;
    color:#cbd5e1;
    padding:15px 25px;
    text-decoration:none;
    transition:0.3s;
}

.sidebar a:hover{
    background:#1e293b;
    color:white;
    padding-left:30px;
}

.sidebar a.active{
    background:#2563eb;
    color:white;
}

.main-content{
    margin-left:250px;
    padding:30px;
}

.topbar{
    background:white;
    padding:20px;
    border-radius:20px;
    margin-bottom:30px;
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
}

.badge-status{
    padding:8px 14px;
    border-radius:20px;
    font-size:12px;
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

    <h3>ASSET APP</h3>

    <a href="../dashboard.php">
        <i class="fa fa-home"></i>
        Dashboard
    </a>

    <a href="../aset/index.php">
        <i class="fa fa-box"></i>
        Data Aset
    </a>

    <a href="../perbaikan/index.php">
        <i class="fa fa-tools"></i>
        Perbaikan
    </a>

    <a href="index.php" class="active">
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

    <!-- TOPBAR -->
    <div class="topbar d-flex justify-content-between align-items-center">

        <div>

            <h4 class="mb-0">
                Data Permintaan Aset
            </h4>

            <small>
                Kelola permintaan barang/aset
            </small>

        </div>

        <div>

            <a href="tambah.php"
            class="btn btn-primary btn-custom">

                <i class="fa fa-plus"></i>
                Tambah Permintaan

            </a>

        </div>

    </div>

    <!-- CARD -->
    <div class="card-custom">

        <div class="d-flex justify-content-between mb-4">

            <h5>
                List Permintaan
            </h5>

            <input type="text"
            id="searchInput"
            class="form-control search-box"
            placeholder="Cari data...">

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
                        <th width="150">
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

                    <td><?= $no++ ?></td>

                    <td>
                        <i class="fa fa-user text-secondary"></i>
                        <?= $row['nama'] ?>
                    </td>

                    <td><?= $row['nama_barang'] ?></td>

                    <td><?= $row['jumlah'] ?></td>

                    <td><?= $row['alasan'] ?></td>

                    <td><?= date('d-m-Y', strtotime($row['tanggal'])) ?></td>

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

                        <a href="edit.php?id=<?= $row['id_permintaan'] ?>"
                        class="btn btn-warning btn-sm">

                            <i class="fa fa-edit"></i>

                        </a>

                        <a href="hapus.php?id=<?= $row['id_permintaan'] ?>"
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
        <nav class="mt-4">

            <ul class="pagination justify-content-center">

            <?php for($x = 1; $x <= $total_halaman; $x++){ ?>

                <li class="page-item <?= ($x == $halaman) ? 'active' : '' ?>">

                    <a class="page-link"
                    href="?halaman=<?= $x ?>">

                        <?= $x ?>

                    </a>

                </li>

            <?php } ?>

            </ul>

        </nav>

    </div>

</div>

<script>

const searchInput =
document.getElementById('searchInput');

searchInput.addEventListener('keyup', function(){

    let filter =
    searchInput.value.toLowerCase();

    let rows =
    document.querySelectorAll('#tablePermintaan tbody tr');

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