<?php
session_start();
include '../config/koneksi.php';

$email = $_POST['email'];
$password = $_POST['password'];

$query = mysqli_query($conn,
"SELECT * FROM users WHERE email='$email'");

$data = mysqli_fetch_assoc($query);

if($data){

    if(password_verify($password, $data['password'])){

        $_SESSION['id_user'] = $data['id_user'];
        $_SESSION['nama'] = $data['nama'];
        $_SESSION['role'] = $data['role'];

        // HANYA 2 ROLE
        if($data['role'] == 'admin'){
            header('Location: ../admin/dashboard.php');
            exit;
        }
        elseif($data['role'] == 'pimpinan'){
            header('Location: ../pimpinan/index.php');
            exit;
        }
        else{
            // role selain itu ditolak
            echo "Akses ditolak";
        }

    }else{
        echo "Password salah";
    }

}else{
    echo "Email tidak ditemukan";
}
?>