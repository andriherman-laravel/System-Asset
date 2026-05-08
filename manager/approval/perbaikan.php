<?php
session_start();
include '../../config/koneksi.php';

if($_SESSION['role'] != 'manager'){
    header('Location: ../../auth/login.php');
}

$data = mysqli_query($conn,
"SELECT 
perbaikan_aset.*,
aset.nama_aset,
users.nama

FROM perbaikan_aset

LEFT JOIN aset
ON perbaikan_aset.id_aset = aset.id_aset

LEFT JOIN users
ON perbaikan_aset.id_user = users.id_user

ORDER BY id_perbaikan DESC
");
?>

<!DOCTYPE html>
<html>
<head>

<title>Approval Perbaikan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-dark text-white">
            <h3>Approval Perbaikan Aset</h3>
        </div>

        <div class="card-body">

            <table class="table table-bordered table-striped">

                <tr class="table-dark">

                    <th>No</th>
                    <th>Nama Staff</th>
                    <th>Nama Aset</th>
                    <th>Deskripsi</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th width="200">Aksi</th>

                </tr>

                <?php
                $no = 1;

                while($row = mysqli_fetch_assoc($data)){
                ?>

                <tr>

                    <td><?= $no++ ?></td>

                    <td>
                        <?= $row['nama'] ?>
                    </td>

                    <td>
                        <?= $row['nama_aset'] ?>
                    </td>

                    <td>
                        <?= $row['deskripsi'] ?>
                    </td>

                    <td>
                        <?= $row['tanggal'] ?>
                    </td>

                    <td>

                        <?php
                        if($row['status'] == 'pending'){
                            echo "<span class='badge bg-warning'>
                            Pending
                            </span>";
                        }
                        elseif($row['status'] == 'diproses'){
                            echo "<span class='badge bg-primary'>
                            Diproses
                            </span>";
                        }
                        else{
                            echo "<span class='badge bg-success'>
                            Selesai
                            </span>";
                        }
                        ?>

                    </td>

                    <td>

                        <a href="approve.php?id=<?= $row['id_perbaikan'] ?>"
                        class="btn btn-success btn-sm">

                            Approve

                        </a>

                        <a href="tolak.php?id=<?= $row['id_perbaikan'] ?>"
                        class="btn btn-danger btn-sm">

                            Tolak

                        </a>

                        <a href="detail.php?id=<?= $row['id_perbaikan'] ?>"
                        class="btn btn-info btn-sm">

                            Detail

                        </a>

                    </td>

                </tr>

                <?php } ?>

            </table>

        </div>

    </div>

</div>

</body>
</html>