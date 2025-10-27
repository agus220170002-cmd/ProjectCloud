<?php
session_start();
if (isset($_SESSION['username'])) {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login</title>
<style>
    * {
        box-sizing: border-box;
    }
    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #00B4DB, #0083B0);
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
    }
    .login-box {
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        width: 360px;
        padding: 40px 30px;
        text-align: center;
        animation: fadeIn 0.8s ease;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    h2 {
        margin-bottom: 25px;
        color: #333;
        font-weight: 600;
    }
    input {
        width: 100%;
        padding: 12px;
        margin: 10px 0;
        border: 1px solid #ccc;
        border-radius: 8px;
        outline: none;
        transition: 0.3s;
        font-size: 14px;
    }
    input:focus {
        border-color: #00B4DB;
        box-shadow: 0 0 5px rgba(0,180,219,0.3);
    }
    .g-recaptcha {
        margin: 15px 0;
        display: flex;
        justify-content: center;
    }
    button {
        width: 100%;
        padding: 12px;
        background: #00B4DB;
        border: none;
        color: white;
        border-radius: 8px;
        font-size: 16px;
        cursor: pointer;
        transition: 0.3s;
    }
    button:hover {
        background: #0083B0;
    }
    a {
        display: block;
        margin-top: 15px;
        font-size: 14px;
        color: #0083B0;
        text-decoration: none;
        transition: 0.3s;
    }
    a:hover {
        color: #005f73;
    }
    .footer {
        margin-top: 25px;
        font-size: 12px;
        color: #888;
    }
</style>
<!-- ✅ reCAPTCHA script -->
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
</head>
<body>
    <div class="login-box">
        <h2>Masuk ke Akun</h2>
        <form action="" method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <div class="g-recaptcha" data-sitekey="6LdoBPkrAAAAAPRPxk2xOA_g8CKc50iehOpwtp_q"></div>
            <button type="submit" name="login">Login</button>
        </form>
        <a href="register.php">Belum punya akun? Daftar sekarang</a>
        <div class="footer">© 2025 Sistem Login Aman</div>
    </div>
</body>
</html>

<?php
include "db_connect.php";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $captcha  = $_POST['g-recaptcha-response'];

    if (!$captcha) {
        echo "<script>alert('Silakan centang reCAPTCHA terlebih dahulu!');</script>";
        exit();
    }

    // ✅ Verifikasi ke server Google
    $secretKey = "6LdoBPkrAAAAAL-jrVm0NrLm_S5WYSXDRQOY7Otq";
    $verify = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret={$secretKey}&response={$captcha}");
    $response = json_decode($verify);

    if (!$response->success) {
        echo "<script>alert('Verifikasi reCAPTCHA gagal!');</script>";
        exit();
    }

    // ✅ Jika reCAPTCHA valid, lanjut login
    $stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            $_SESSION['username'] = $row['username'];
            header("Location: dashboard.php");
            exit();
        } else {
            echo "<script>alert('Password salah!');</script>";
        }
    } else {
        echo "<script>alert('Username tidak ditemukan!');</script>";
    }
}
?>
