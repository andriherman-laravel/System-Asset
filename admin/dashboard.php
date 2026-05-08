<?php
session_start();
include '../config/koneksi.php';

if($_SESSION['role'] != 'admin'){
    header('Location: ../auth/login.php');
}

$total_aset = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM aset")
);

$total_perbaikan = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM perbaikan_aset")
);

$total_permintaan = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM permintaan_aset")
);

$total_user = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM users")
);
?>

<!DOCTYPE html>
<html>
<head>

<title>Dashboard Admin</title>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<link rel="stylesheet" href="../assets/css/dashboard.css">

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
    font-weight:bold;
}

.sidebar a{
    display:block;
    color:#cbd5e1;
    padding:15px 25px;
    text-decoration:none;
    transition:0.3s;
    font-size:15px;
}

.sidebar a:hover{
    background:#1e293b;
    color:white;
    padding-left:30px;
}

.main-content{
    margin-left:250px;
    padding:30px;
}

.topbar{
    background:white;
    padding:20px;
    border-radius:15px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 5px 15px rgba(0,0,0,0.05);
}

.topbar h4{
    margin:0;
    font-weight:bold;
}

.dashboard-card{
    border-radius:20px;
    padding:25px;
    color:white;
    position:relative;
    overflow:hidden;
    transition:0.3s;
    box-shadow:0 10px 20px rgba(0,0,0,0.08);
}

.dashboard-card:hover{
    transform:translateY(-5px);
}

.dashboard-card i{
    position:absolute;
    right:20px;
    bottom:20px;
    font-size:50px;
    opacity:0.2;
}

.bg-blue{
    background:linear-gradient(135deg,#3b82f6,#2563eb);
}

.bg-green{
    background:linear-gradient(135deg,#22c55e,#16a34a);
}

.bg-orange{
    background:linear-gradient(135deg,#f59e0b,#d97706);
}

.bg-red{
    background:linear-gradient(135deg,#ef4444,#dc2626);
}

.dashboard-card h2{
    font-size:40px;
    font-weight:bold;
}

.dashboard-card p{
    margin:0;
    font-size:16px;
}

.table-box{
    background:white;
    border-radius:20px;
    padding:25px;
    margin-top:30px;
    box-shadow:0 5px 15px rgba(0,0,0,0.05);
}

</style>

</head>
<body>

<div class="sidebar">

    <h3>
        ASSET APP
    </h3>

    <a href="dashboard.php">
        <i class="fa fa-home"></i>
        Dashboard
    </a>

    <a href="aset/index.php">
        <i class="fa fa-box"></i>
        Data Aset
    </a>

    <a href="kategori/index.php">
        <i class="fa fa-tags"></i>
        Kategori
    </a>

    <a href="ruangan/index.php">
        <i class="fa fa-building"></i>
        Ruangan
    </a>

    <a href="perbaikan/index.php">
        <i class="fa fa-tools"></i>
        Perbaikan
    </a>

    <a href="permintaan/index.php">
        <i class="fa fa-file"></i>
        Permintaan
    </a>

    <a href="users/index.php">
        <i class="fa fa-users"></i>
        Users
    </a>

    <a href="../auth/logout.php">
        <i class="fa fa-sign-out-alt"></i>
        Logout
    </a>

</div>

<div class="main-content">

    <div class="topbar">

        <div>
            <h4>Dashboard Admin</h4>
            <small>
                Selamat datang,
                <?= $_SESSION['nama']; ?>
            </small>
        </div>

        <div>
            <span class="badge bg-primary p-2">
                Administrator
            </span>
        </div>

    </div>

    <div class="row mt-4">

        <div class="col-md-3 mb-4">

            <div class="dashboard-card bg-blue">

                <p>Total Aset</p>

                <h2>
                    <?= $total_aset ?>
                </h2>

                <i class="fa fa-box"></i>

            </div>

        </div>

        <div class="col-md-3 mb-4">

            <div class="dashboard-card bg-green">

                <p>Perbaikan</p>

                <h2>
                    <?= $total_perbaikan ?>
                </h2>

                <i class="fa fa-tools"></i>

            </div>

        </div>

        <div class="col-md-3 mb-4">

            <div class="dashboard-card bg-orange">

                <p>Permintaan</p>

                <h2>
                    <?= $total_permintaan ?>
                </h2>

                <i class="fa fa-file-alt"></i>

            </div>

        </div>

        <div class="col-md-3 mb-4">

            <div class="dashboard-card bg-red">

                <p>Total User</p>

                <h2>
                    <?= $total_user ?>
                </h2>

                <i class="fa fa-users"></i>

            </div>

        </div>

    </div>

    <div class="table-box">

        <h5 class="mb-4">
            Aktivitas Sistem
        </h5>

        <table class="table table-hover">

            <thead>

                <tr>
                    <th>No</th>
                    <th>Menu</th>
                    <th>Status</th>
                </tr>

            </thead>

            <tbody>

                <tr>
                    <td>1</td>
                    <td>Data Aset</td>
                    <td>
                        <span class="badge bg-success">
                            Active
                        </span>
                    </td>
                </tr>

                <tr>
                    <td>2</td>
                    <td>Perbaikan</td>
                    <td>
                        <span class="badge bg-primary">
                            Running
                        </span>
                    </td>
                </tr>

                <tr>
                    <td>3</td>
                    <td>Permintaan</td>
                    <td>
                        <span class="badge bg-warning text-dark">
                            Pending
                        </span>
                    </td>
                </tr>

            </tbody>

        </table>

    </div>

</div>

</body>
</html>