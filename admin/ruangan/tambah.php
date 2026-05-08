<?php
session_start();
include '../../config/koneksi.php';

if($_SESSION['role'] != 'admin'){
    header('Location: ../../auth/login.php');
}

if(isset($_POST['simpan'])){

    $nama_ruangan = $_POST['nama_ruangan'];

    $query = mysqli_query($conn,

    "INSERT INTO ruangan(
        nama_ruangan
    )

    VALUES(
        '$nama_ruangan'
    )"

    );

    if($query){

        echo "
        <script>

        alert('Ruangan berhasil ditambahkan');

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

<title>Tambah Ruangan</title>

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

.form-card{
    background:white;
    padding:35px;
    border-radius:20px;
    box-shadow:0 5px 15px rgba(0,0,0,0.05);
}

.form-control{
    border-radius:12px;
    height:50px;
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

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-md-6">

            <div class="form-card">

                <h3 class="page-title">

                    <i class="fa fa-building"></i>

                    Tambah Ruangan

                </h3>

                <form method="POST">

                    <div class="mb-4">

                        <label class="mb-2">
                            Nama Ruangan
                        </label>

                        <input type="text"
                        name="nama_ruangan"
                        class="form-control"
                        placeholder="Masukkan nama ruangan..."
                        required>

                    </div>

                    <button type="submit"
                    name="simpan"
                    class="btn btn-primary btn-custom">

                        <i class="fa fa-save"></i>
                        Simpan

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