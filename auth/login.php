<!DOCTYPE html>
<html lang="id">
<head>

<title>Login Sistem</title>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>

body{
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(135deg,#0f172a,#1e3a8a);
    font-family:Arial, Helvetica, sans-serif;
    overflow:hidden;
}

/* background blur */
.bg-circle{
    position:absolute;
    border-radius:50%;
    filter:blur(80px);
    opacity:0.4;
}

.circle1{
    width:250px;
    height:250px;
    background:#3b82f6;
    top:-50px;
    left:-50px;
}

.circle2{
    width:300px;
    height:300px;
    background:#9333ea;
    bottom:-80px;
    right:-80px;
}

/* card */
.login-card{
    position:relative;
    z-index:2;
    width:100%;
    max-width:420px;
    background:rgba(255,255,255,0.12);
    backdrop-filter:blur(15px);
    border:1px solid rgba(255,255,255,0.2);
    border-radius:25px;
    padding:40px;
    box-shadow:0 10px 30px rgba(0,0,0,0.2);
    color:white;
}

.logo-box{
    width:80px;
    height:80px;
    background:rgba(255,255,255,0.15);
    border-radius:20px;
    display:flex;
    justify-content:center;
    align-items:center;
    margin:auto;
    margin-bottom:20px;
    font-size:35px;
}

.login-title{
    text-align:center;
    font-weight:bold;
    margin-bottom:5px;
}

.login-subtitle{
    text-align:center;
    color:#cbd5e1;
    font-size:14px;
    margin-bottom:30px;
}

.form-control{
    height:50px;
    border-radius:14px;
    border:none;
    padding-left:45px;
    background:rgba(255,255,255,0.15);
    color:white;
}

.form-control::placeholder{
    color:#e2e8f0;
}

.form-control:focus{
    background:rgba(255,255,255,0.2);
    color:white;
    box-shadow:none;
}

.input-group{
    position:relative;
}

.input-icon{
    position:absolute;
    top:50%;
    left:15px;
    transform:translateY(-50%);
    color:#e2e8f0;
    z-index:10;
}

.btn-login{
    height:50px;
    border-radius:14px;
    font-weight:bold;
    background:#2563eb;
    border:none;
    transition:0.3s;
}

.btn-login:hover{
    background:#1d4ed8;
}

.footer-text{
    text-align:center;
    margin-top:20px;
    font-size:13px;
    color:#cbd5e1;
}

</style>

</head>

<body>

<!-- BACKGROUND -->
<div class="bg-circle circle1"></div>
<div class="bg-circle circle2"></div>

<!-- LOGIN CARD -->
<div class="login-card">

    <div class="logo-box">
        <i class="fa fa-tools"></i>
    </div>

    <h3 class="login-title">
        Login Sistem
    </h3>

    <div class="login-subtitle">
        Sistem Manajemen Perbaikan Aset
    </div>

    <form method="POST" action="proses_login.php">

        <!-- EMAIL -->
        <div class="mb-3 input-group">

            <i class="fa fa-envelope input-icon"></i>

            <input type="email"
                   name="email"
                   class="form-control"
                   placeholder="Masukkan email"
                   required>

        </div>

        <!-- PASSWORD -->
        <div class="mb-4 input-group">

            <i class="fa fa-lock input-icon"></i>

            <input type="password"
                   name="password"
                   class="form-control"
                   placeholder="Masukkan password"
                   required>

        </div>

        <!-- BUTTON -->
        <button type="submit"
                class="btn btn-primary btn-login w-100">

            <i class="fa fa-sign-in-alt"></i>
            Login

        </button>

    </form>

    <div class="footer-text">
        © 2026 Sistem Perbaikan Aset
    </div>

</div>

</body>
</html>