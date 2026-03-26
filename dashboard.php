<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <style>
        body{
            font-family: Arial;
            background:#2e7d32;
            display:flex;
            justify-content:center;
            align-items:center;
            height:100vh;
            margin:0;
        }

        .card{
            background:#fff;
            padding:30px;
            border-radius:10px;
            text-align:center;
            box-shadow:0 8px 20px rgba(0,0,0,.15);
        }

        h2{color:#1b5e20}

        a{
            display:inline-block;
            margin-top:20px;
            padding:10px 20px;
            background:#2e7d32;
            color:#fff;
            text-decoration:none;
            border-radius:6px;
        }

        a:hover{background:#1b5e20}
    </style>
</head>

<body>

<div class="card">
    <h2>Halo, <?= $_SESSION['username']; ?> 👋</h2>
    <p>Kamu sudah login</p>
    <a href="logout.php">Logout</a>
</div>

</body>
</html>