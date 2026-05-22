<?php
session_start();

include '../../config/koneksi.php';


// AMBIL DATA USER
$query = mysqli_query($conn, "SELECT * FROM `users` ORDER BY id_user DESC");

if (!$query) {
    die("Query Error : " . mysqli_error($conn));
}

// TOTAL USER
$totalUser = mysqli_num_rows($query);

// TOTAL ADMIN
$qAdmin = mysqli_query($conn, "SELECT * FROM `users` WHERE role='admin'");
$admin = mysqli_num_rows($qAdmin);

// TOTAL PIMPINAN
$qPimpinan = mysqli_query($conn, "SELECT * FROM `users` WHERE role='pimpinan'");
$pimpinan = mysqli_num_rows($qPimpinan);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Management User</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        *{
            font-family: 'Poppins', sans-serif;
        }

        body{
            background: #f1f5f9;
        }

        .topbar{
            background: linear-gradient(135deg,#0f172a,#1e293b);
            color: white;
            padding: 25px;
            border-radius: 0 0 25px 25px;
            margin-bottom: 25px;
        }

        .card-box{
            border: none;
            border-radius: 20px;
            transition: 0.3s;
        }

        .card-box:hover{
            transform: translateY(-5px);
        }

        .icon-box{
            width: 60px;
            height: 60px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 22px;
        }

        .bg-blue{
            background: linear-gradient(135deg,#2563eb,#1d4ed8);
        }

        .bg-red{
            background: linear-gradient(135deg,#dc2626,#b91c1c);
        }

        .bg-green{
            background: linear-gradient(135deg,#16a34a,#15803d);
        }

        .table-card{
            border-radius: 20px;
            border: none;
            overflow: hidden;
        }

        .table thead{
            background: #0f172a;
            color: white;
        }

        .badge-admin{
            background: #dc2626;
            color: white;
            padding: 8px 14px;
            border-radius: 20px;
            font-size: 12px;
        }

        .badge-pimpinan{
            background: #2563eb;
            color: white;
            padding: 8px 14px;
            border-radius: 20px;
            font-size: 12px;
        }

        .btn-custom{
            border-radius: 12px;
            padding: 8px 15px;
        }

        .table tbody tr:hover{
            background: #f8fafc;
        }
    </style>
</head>
<body>

<div class="topbar">
    <div class="container-fluid d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h2 class="fw-bold">
                <i class="fa-solid fa-users"></i> Management User
            </h2>
            <p class="mb-0 opacity-75">
                Dashboard data user sistem
            </p>
        </div>

        <div class="mt-3 mt-md-0">
            <a href="tambah.php" class="btn btn-light btn-custom">
                <i class="fa-solid fa-plus"></i> Tambah User
            </a>
        </div>
    </div>
</div>

<div class="container-fluid px-4">

    <!-- CARD -->
    <div class="row g-4 mb-4">

        <div class="col-md-4">
            <div class="card shadow-sm card-box">
                <div class="card-body d-flex justify-content-between align-items-center">

                    <div>
                        <p class="text-muted mb-1">Total User</p>
                        <h2 class="fw-bold"><?= $totalUser; ?></h2>
                    </div>

                    <div class="icon-box bg-blue">
                        <i class="fa-solid fa-users"></i>
                    </div>

                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm card-box">
                <div class="card-body d-flex justify-content-between align-items-center">

                    <div>
                        <p class="text-muted mb-1">Admin</p>
                        <h2 class="fw-bold"><?= $admin; ?></h2>
                    </div>

                    <div class="icon-box bg-red">
                        <i class="fa-solid fa-user-shield"></i>
                    </div>

                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm card-box">
                <div class="card-body d-flex justify-content-between align-items-center">

                    <div>
                        <p class="text-muted mb-1">Pimpinan</p>
                        <h2 class="fw-bold"><?= $pimpinan; ?></h2>
                    </div>

                    <div class="icon-box bg-green">
                        <i class="fa-solid fa-user-tie"></i>
                    </div>

                </div>
            </div>
        </div>

    </div>

    <!-- TABLE -->
    <div class="card shadow-sm table-card">

        <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center flex-wrap">

            <h5 class="fw-bold mb-0">
                <i class="fa-solid fa-table"></i> Data User
            </h5>

            <input type="text" id="searchInput" class="form-control w-auto" placeholder="Cari user...">

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table align-middle table-hover" id="tableUser">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th width="170">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php
                    $no = 1;
                    while($data = mysqli_fetch_assoc($query)){
                    ?>

                        <tr>

                            <td><?= $no++; ?></td>

                            <td>
                                <div class="fw-semibold">
                                    <?= htmlspecialchars($data['nama']); ?>
                                </div>
                            </td>

                            <td>
                                <?= htmlspecialchars($data['email']); ?>
                            </td>

                            <td>

                                <?php if($data['role'] == 'admin'){ ?>

                                    <span class="badge-admin">
                                        Admin
                                    </span>

                                <?php } else { ?>

                                    <span class="badge-pimpinan">
                                        Pimpinan
                                    </span>

                                <?php } ?>

                            </td>

                            <td>

                                <a href="edit.php?id=<?= $data['id_user']; ?>" class="btn btn-warning btn-sm btn-custom text-white">
                                    <i class="fa-solid fa-pen"></i>
                                </a>

                                <a href="hapus.php?id=<?= $data['id_user']; ?>"
                                   class="btn btn-danger btn-sm btn-custom"
                                   onclick="return confirm('Yakin ingin menghapus user ini?')">

                                    <i class="fa-solid fa-trash"></i>

                                </a>

                            </td>

                        </tr>

                    <?php } ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<script>

const searchInput = document.getElementById('searchInput');
const tableUser = document.getElementById('tableUser');

searchInput.addEventListener('keyup', function(){

    const filter = searchInput.value.toLowerCase();
    const rows = tableUser.getElementsByTagName('tr');

    for(let i = 1; i < rows.length; i++){

        let text = rows[i].textContent.toLowerCase();

        rows[i].style.display = text.includes(filter) ? '' : 'none';

    }

});

</script>

</body>
</html>