<?php
include 'db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM admins WHERE username='$username'");

    if ($result->num_rows > 0) {
        $admin = $result->fetch_assoc();
        if (password_verify($password, $admin['password'])) {
            $_SESSION['admin'] = $admin['username'];
            header("Location: admin_dashboard.php");
            exit;
        } else {
            $error = "Invalid password!";
        }
    } else {
        $error = "Admin not found!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Login - Yumisaira Pharmacy</title>
<link rel="stylesheet" href="assets/style.css">
<style>
    body {
        background: linear-gradient(135deg, #ff66a3, #ff99cc);
        font-family: 'Poppins', sans-serif;
        margin: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
    }

    .login-card {
        background: #fff;
        padding: 50px 40px;
        border-radius: 15px;
        box-shadow: 0 12px 30px rgba(0,0,0,0.15);
        max-width: 400px;
        width: 100%;
        text-align: center;
        box-sizing: border-box;
    }

    .login-card img {
        width: 70px;
        height: 70px;
        object-fit: cover;
        border-radius: 50%;
        margin-bottom: 15px;
    }

    .login-card h2 {
        margin-bottom: 25px;
        font-size: 1.8rem;
        color: #ff3385;
    }

    .login-form {
        display: flex;
        flex-direction: column;
        gap: 18px;
        width: 100%;
    }

    .login-form input {
        width: 100%;
        box-sizing: border-box;
        padding: 14px 18px;
        border-radius: 10px;
        border: 1px solid #ffb6c1;
        font-size: 1rem;
        transition: 0.3s;
    }

    .login-form input:focus {
        border-color: #ff3385;
        box-shadow: 0 0 8px rgba(255,51,133,0.2);
        outline: none;
    }

    .login-form button {
        width: 100%;
        padding: 14px;
        border-radius: 25px;
        border: none;
        background: #ff3385;
        color: #fff;
        font-weight: 700;
        font-size: 1rem;
        cursor: pointer;
        transition: 0.3s;
    }

    .login-form button:hover {
        background: #ff66a3;
    }

    .admin-error {
        color: red;
        font-weight: 600;
        margin-bottom: 10px;
    }

    .back-home {
        display: inline-block;
        margin-top: 20px;
        text-decoration: none;
        color: #ff3385;
        font-weight: 600;
        transition: 0.3s;
    }

    .back-home:hover {
        color: #d6005c;
    }

    @media (max-width: 480px) {
        .login-card {
            padding: 35px 25px;
        }

        .login-card h2 {
            font-size: 1.6rem;
        }
    }
</style>
</head>
<body>

<div class="login-card">
    <img src="assets/logo.jpg" alt="Yumisaira Logo">
    <h2>Admin Login</h2>

    <?php if(isset($error)): ?>
        <p class="admin-error"><?= $error ?></p>
    <?php endif; ?>

    <form method="POST" class="login-form">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>

    <a href="index.php" class="back-home">← Back to Home</a>
</div>

</body>
</html>

