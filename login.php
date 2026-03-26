<?php
session_start();

if (isset($_SESSION['username'])) {
    header("Location: dashboard.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $u = $_POST['username'] ?? "";
    $p = $_POST['password'] ?? "";

    if ($u === "admin" && $p === "12345") {
        $_SESSION['username'] = $u;
        header("Location: dashboard.php");
        exit;
    }

    $error = "Username atau password salah!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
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
            width:320px;
            padding:30px;
            border-radius:10px;
            box-shadow:0 8px 20px rgba(0,0,0,.15);
            text-align:center;
        }

        h2{color:#1b5e20;margin-bottom:20px}

        label{display:block;text-align:left;margin-top:10px;font-size:14px}

        input{
            width:100%;
            padding:10px;
            margin-top:5px;
            border:1px solid #ccc;
            border-radius:6px;
        }

        input:focus{border-color:#2e7d32;outline:none}

        button{
            width:100%;
            padding:12px;
            margin-top:20px;
            background:#2e7d32;
            color:#fff;
            border:none;
            border-radius:6px;
            cursor:pointer;
        }

        button:hover{background:#1b5e20}

        .error{color:red;font-size:13px;margin-top:10px}
    </style>
</head>

<body>

<div class="card">
    <h2>Login</h2>

    <?php if ($error): ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <label>Username</label>
        <input type="text" name="username" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit">Login</button>
    </form>
</div>

</body>
</html>