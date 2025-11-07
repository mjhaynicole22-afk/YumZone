<?php
session_start();
include("config.php");

if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = md5($_POST['password']);

    $stmt = $conn->prepare("SELECT id, role, status FROM users WHERE username = ? AND password = ?");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if ($row['status'] === 'blocked') {
            echo "<script>alert('Your account is blocked');</script>";
        } else {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['role'] = $row['role'];
            header("Location: " . ($row['role'] === 'admin' ? 'admin.php' : 'user.php'));
            exit;
        }
    } else {
        echo "<script>alert('Invalid credentials');</script>";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
    min-height: 100vh;
}
.login-container {
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}
.card {
    border-radius: 1rem;
    box-shadow: 0 6px 20px rgba(0,0,0,0.15);
}
.password-wrapper {
    position: relative;
}
.password-wrapper button {
    position: absolute;
    right: 10px;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    font-size: 1rem;
    color: #666;
    cursor: pointer;
}
.go-back-btn {
    position: absolute;
    top: 20px;
    left: 20px;
}
</style>
</head>
<body>

<a href="index.php" class="btn btn-primary go-back-btn">← Go Back</a>

<div class="container login-container">
    <div class="card p-4 col-md-4">
        <h3 class="text-center mb-3">Login to YumZone</h3>
        <form method="POST">
            <div class="mb-3">
                <input type="text" name="username" class="form-control" placeholder="Enter username" required>
            </div>
            <div class="mb-3 password-wrapper">
                <input type="password" id="password" name="password" class="form-control" placeholder="Enter password" required>
                <button type="button" onclick="togglePassword()"></button>
            </div>
            <div class="d-grid">
                <button type="submit" name="login" class="btn btn-danger">Login</button>
            </div>
        </form>
        <p class="text-center mt-3">
            Don’t have an account? 
            <a href="register.php">Register here</a>
        </p>
    </div>
</div>

<script>
function togglePassword() {
    const pass = document.getElementById("password");
    pass.type = pass.type === "password" ? "text" : "password";
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
