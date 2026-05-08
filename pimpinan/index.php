<?php
session_start();

include '../config/koneksi.php';

if($_SESSION['role'] != 'pimpinan'){
    header("Location: ../auth/login.php");
    exit;
}

/* SEARCH */
$search = isset($_GET['search'])
? $_GET['search']
: '';

/* PAGINATION */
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
SELECT p.*, a.nama_aset, u.nama
FROM perbaikan_aset p
LEFT JOIN aset a ON p.id_aset = a.id_aset
LEFT JOIN users u ON p.id_user = u.id_user

WHERE
a.nama_aset LIKE '%$search%'
OR u.nama LIKE '%$search%'
OR p.deskripsi_kerusakan LIKE '%$search%'
");

$total_data = mysqli_num_rows($total_query);

$total_halaman =
ceil($total_data / $batas);

/* QUERY DATA */
$data = mysqli_query($conn,"
SELECT p.*, a.nama_aset, u.nama
FROM perbaikan_aset p
LEFT JOIN aset a ON p.id_aset = a.id_aset
LEFT JOIN users u ON p.id_user = u.id_user

WHERE
a.nama_aset LIKE '%$search%'
OR u.nama LIKE '%$search%'
OR p.deskripsi_kerusakan LIKE '%$search%'

ORDER BY p.id_perbaikan DESC

LIMIT $halaman_awal, $batas
");
?>

<!DOCTYPE html>
<html>
<head>

<title>Dashboard Pimpinan</title>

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
    font-size:22px;
    font-weight:bold;
    margin-bottom:40px;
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
}

.card-box{
    background:white;
    border-radius:20px;
    padding:25px;
    margin-top:25px;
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
    padding:7px 14px;
    border-radius:20px;
    font-size:12px;
}

.btn-approve{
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
        <i class="fa fa-user-tie"></i>
        Pimpinan
    </div>

    <a href="index.php" class="active">
        <i class="fa fa-tools"></i>
        Perbaikan Aset
    </a>

    <a href="permintaan/index.php">
        <i class="fa fa-file-signature"></i>
        Permintaan
    </a>

    <a href="../auth/logout.php"
    onclick="return confirm('Yakin ingin logout?')">

        <i class="fa fa-sign-out-alt"></i>
        Logout

    </a>

</div>

<!-- CONTENT -->
<div class="main-content">

    <!-- HEADER -->
    <div class="header-box">

        <h3 class="mb-1">
            <i class="fa fa-tools"></i>
            Dashboard Pimpinan
        </h3>

        <small>
            Monitoring & Approval Perbaikan Aset
        </small>

    </div>

    <!-- TABLE -->
    <div class="card-box">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <h5>
                List Perbaikan
            </h5>

            <form method="GET" class="d-flex">

                <input type="text"
                name="search"
                class="form-control search-box"
                placeholder="Cari data..."
                value="<?= $search ?>">

                <button type="submit"
                class="btn btn-primary ms-2">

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
                    <th>Status</th>
                    <th>Aksi</th>

                </tr>

                </thead>

                <tbody>

                <?php
                $no = $halaman_awal + 1;

                while($r = mysqli_fetch_assoc($data)){
                ?>

                <tr>

                    <td><?= $no++ ?></td>

                    <td>

                        <i class="fa fa-user text-secondary"></i>

                        <?= $r['nama'] ?>

                    </td>

                    <td>

                        <i class="fa fa-box text-primary"></i>

                        <?= $r['nama_aset'] ?>

                    </td>

                    <td>

                        <?= $r['deskripsi_kerusakan'] ?>

                    </td>

                    <td>

                    <?php
                    if($r['status'] == 'pending'){
                    ?>

                        <span class="badge bg-warning badge-status">
                            Pending
                        </span>

                    <?php
                    }
                    elseif($r['status'] == 'diproses'){
                    ?>

                        <span class="badge bg-primary badge-status">
                            Diproses
                        </span>

                    <?php
                    }
                    else{
                    ?>

                        <span class="badge bg-success badge-status">
                            Selesai
                        </span>

                    <?php } ?>

                    </td>

                    <td>

                    <?php if($r['status'] == 'pending'){ ?>

                        <a href="approve.php?id=<?= $r['id_perbaikan'] ?>"
                        class="btn btn-success btn-sm btn-approve"
                        onclick="return confirm('Approve laporan ini?')">

                            <i class="fa fa-check"></i>
                            Approve

                        </a>

                    <?php }else{ ?>

                        <span class="text-success">

                            <i class="fa fa-check-circle"></i>

                            Sudah Approve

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