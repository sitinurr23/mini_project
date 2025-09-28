<?php
include 'db.php';

if (isset($_POST['register'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // hash password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // simpan ke database
    $sql = "INSERT INTO users (username, password) VALUES ('$username', '$hashedPassword')";
    mysqli_query($conn, $sql);

    // redirect ke login
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Register Akun</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex justify-content-center align-items-center vh-100">
<div class="card shadow-lg p-4" style="width: 28rem;">
    <h3 class="text-center mb-4">Register</h3>

    <form method="post">
        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" class="form-control" name="username" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" class="form-control" name="password" required>
        </div>
        <button type="submit" name="register" class="btn btn-primary w-100">Register</button>
    </form>

    <p class="mt-3 text-center">
        Sudah punya akun? <a href="login.php">Login</a>
    </p>
</div>
</body>
</html>
