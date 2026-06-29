<?php
session_start();
include 'config/koneksi.php';

$error = "";


if (isset($_POST['login'])) {

    $user = $_POST['username'];
    $pass = $_POST['password'];

    $query = mysqli_query(
        $conn,
        "SELECT * FROM users WHERE username='$user' AND password='$pass'"
    );

    $data = mysqli_fetch_assoc($query);

    if ($data) {

        $_SESSION['login'] = true;
        $_SESSION['id']    = $data['id'];
        $_SESSION['nama']  = $data['nama'];
        $_SESSION['role']  = $data['role'];
        $_SESSION['kode']  = $data['kode']; 

        if ($data['role'] == 'admin') {
            header("Location: admin/dashboard.php");
        } else {
            header("Location: user/dashboard.php");
        }

        exit;

    } else {

        $error = "Username atau password salah!";

    }

}

?>

<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<head>
<title>Login KONSTANTA</title>

<style>
body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    height: 100vh;
    background: linear-gradient(to right, #cde6d6, #1e73be);
    display: flex;
    justify-content: center;
    align-items: center;
}

.login-card {
    width: 400px;
    background: #eaeaea;
    border-radius: 12px;
    padding: 30px;
    text-align: center;
    box-shadow: 0 10px 25px rgba(0,0,0,0.3);
}

.logo {
    width: 150px;
    margin-bottom: 10px;
    height:150px;
    object-fit:contain;
}

h2 {
    margin: 5px 0;
    font-size: 16px;
}

h1 {
    color: #1b5e20;
    margin: 10px 0;
}

.subtitle {
    color: #1b5e20;
    font-size: 14px;
    margin-bottom: 20px;
}

.input-group{
    position:relative;
    margin-bottom:15px;
}

.input-group input{
    width:100%;
    padding:12px 45px 12px 12px;
    border-radius:10px;
    border:none;
    background:#dcdcdc;
    outline:none;
    box-sizing:border-box;
     box-sizing:border-box; 
}

.input-group i{
    position:absolute;
    right:15px;
    top:50%;
    transform:translateY(-50%);
    color:#666;
    font-size:16px;
}

.btn-group{
    margin-top:18px;
}

.btn{
    width:100%;
    padding:12px;
    border:none;
    border-radius:12px;
    background:#0b5e0b;
    color:#fff;
    font-size:15px;
    font-weight:600;
    cursor:pointer;
    transition:.3s;
}

.btn:hover{
    background:#094d09;
    transform:translateY(-2px);
}

.desc {
    margin-top: 20px;
    font-size: 13px;
    color: #2e7d32;
}

.error {
    color: red;
    font-size: 13px;
}
</style>

</head>
<body>

<div class="login-card">

    <img src="assets/img/BPS.png" class="logo">

    <h2>BADAN PUSAT STATISTIK<br>KOTA SUKABUMI</h2>

    <h1>KONSTANTA</h1>
    <div class="subtitle">KONTRAK PETUGAS DAN BERITA ACARA</div>

    <?php if ($error): ?>
        <p class="error"><?= $error ?></p>
    <?php endif; ?>

    <form method="POST">

            <div class="input-group">
            <input type="text" name="username" placeholder="Username" required>
            <i class="fas fa-user"></i>
        </div>

        <div class="input-group">
            <input type="password" name="password" placeholder="********" required>
            <i class="fas fa-lock"></i>
        </div>

       <div class="btn-group">
    <button type="submit" name="login" class="btn">
        Login
    </button>
</div>
    </form>

    <div class="desc">
        Aplikasi untuk mengelola Kontrak Mitra Statistik<br>
        dan Berita Acara Serah Terima Pekerjaan
    </div>

</div>

</body>
</html>