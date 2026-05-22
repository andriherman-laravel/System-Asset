<?php
session_start();

include '../../config/koneksi.php';


$id = $_GET['id'];

$query = mysqli_query($conn, "SELECT * FROM users WHERE id_user='$id'");
$data  = mysqli_fetch_assoc($query);

// UPDATE DATA
if(isset($_POST['submit'])){

    $nama  = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $role  = mysqli_real_escape_string($conn, $_POST['role']);

    // JIKA PASSWORD DIISI
    if(!empty($_POST['password'])){

        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

        $update = mysqli_query($conn, "UPDATE users SET
                        nama='$nama',
                        email='$email',
                        password='$password',
                        role='$role'
                        WHERE id_user='$id'");

    }else{

        $update = mysqli_query($conn, "UPDATE users SET
                        nama='$nama',
                        email='$email',
                        role='$role'
                        WHERE id_user='$id'");

    }

    if($update){

        echo "
        <script>
            alert('User berhasil diupdate');
            window.location='index.php';
        </script>
        ";

    }else{

        echo "
        <script>
            alert('Gagal update user');
        </script>
        ";

    }

}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>

        *{
            font-family: 'Poppins', sans-serif;
        }

        body{
            background: #f1f5f9;
        }

        .card-form{
            border: none;
            border-radius: 25px;
        }

        .topbar{
            background: linear-gradient(135deg,#0f172a,#1e293b);
            color: white;
            padding: 25px;
            border-radius: 0 0 25px 25px;
            margin-bottom: 30px;
        }

        .form-control,
        .form-select{
            border-radius: 12px;
            padding: 12px;
        }

        .btn-custom{
            border-radius: 12px;
            padding: 10px 20px;
        }

    </style>

</head>
<body>

<div class="topbar">

    <div class="container-fluid">

        <h2 class="fw-bold">
            <i class="fa-solid fa-user-pen"></i> Edit User
        </h2>

        <p class="mb-0 opacity-75">
            Form edit data user sistem
        </p>

    </div>

</div>

<div class="container">

    <div class="card shadow card-form">

        <div class="card-body p-4">

            <form method="POST">

                <div class="mb-3">

                    <label class="form-label fw-semibold">
                        Nama
                    </label>

                    <input type="text"
                           name="nama"
                           class="form-control"
                           value="<?= $data['nama']; ?>"
                           required>

                </div>

                <div class="mb-3">

                    <label class="form-label fw-semibold">
                        Email
                    </label>

                    <input type="email"
                           name="email"
                           class="form-control"
                           value="<?= $data['email']; ?>"
                           required>

                </div>

                <div class="mb-3">

                    <label class="form-label fw-semibold">
                        Password Baru
                    </label>

                    <input type="password"
                           name="password"
                           class="form-control">

                    <small class="text-muted">
                        Kosongkan jika password tidak ingin diganti
                    </small>

                </div>

                <div class="mb-4">

                    <label class="form-label fw-semibold">
                        Role
                    </label>

                    <select name="role" class="form-select" required>

                        <option value="admin"
                        <?= ($data['role'] == 'admin') ? 'selected' : ''; ?>>
                            Admin
                        </option>

                        <option value="pimpinan"
                        <?= ($data['role'] == 'pimpinan') ? 'selected' : ''; ?>>
                            Pimpinan
                        </option>

                    </select>

                </div>

                <div class="d-flex gap-2">

                    <button type="submit"
                            name="submit"
                            class="btn btn-primary btn-custom">

                        <i class="fa-solid fa-save"></i>
                        Update

                    </button>

                    <a href="index.php"
                       class="btn btn-secondary btn-custom">

                        <i class="fa-solid fa-arrow-left"></i>
                        Kembali

                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

</body>
</html>