<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
$username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard</title>
<style>
    * {
        box-sizing: border-box;
    }
    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #00b09b, #96c93d);
        margin: 0;
        padding: 0;
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }
    .navbar {
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(10px);
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px 40px;
        color: white;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    .navbar h2 {
        margin: 0;
        font-weight: 600;
        letter-spacing: 1px;
    }
    .navbar a {
        color: white;
        text-decoration: none;
        background: rgba(255, 255, 255, 0.25);
        padding: 8px 16px;
        border-radius: 6px;
        transition: 0.3s;
    }
    .navbar a:hover {
        background: rgba(255, 255, 255, 0.5);
        transform: scale(1.05);
    }

    .container {
        flex: 1;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 20px;
    }
    .card {
        background: #fff;
        border-radius: 20px;
        padding: 45px 35px;
        width: 420px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        text-align: center;
        animation: fadeIn 0.9s ease;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    h1 {
        color: #333;
        font-weight: 600;
    }
    p {
        color: #666;
        font-size: 15px;
        line-height: 1.6;
        margin: 15px 0 25px 0;
    }
    button {
        background: linear-gradient(135deg, #00b09b, #96c93d);
        color: white;
        border: none;
        padding: 12px 25px;
        border-radius: 8px;
        cursor: pointer;
        font-size: 15px;
        transition: 0.3s;
    }
    button:hover {
        background: linear-gradient(135deg, #019c88, #82b934);
        transform: scale(1.05);
    }
    footer {
        text-align: center;
        color: #fff;
        padding: 10px;
        font-size: 13px;
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
    }
</style>
</head>
<body>

<div class="navbar">
    <h2>🌟 Dashboard</h2>
    <a href="logout.php">Keluar</a>
</div>

<div class="container">
    <div class="card">
        <h1>Selamat Datang, <?php echo htmlspecialchars($username); ?>! 🎉</h1>
        <p>Anda telah berhasil login ke sistem. </p>
        <button onclick="location.href='logout.php'">Logout</button>
    </div>
</div>

<footer>
    © 2025 Sistem Login Aman — Semua Hak Dilindungi
</footer>

</body>
</html>
