<?php
include("config.php");

if (isset($_POST['register'])) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = md5($_POST['password']);

    $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $error = "Username already exists";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $username, $email, $password);
        $stmt->execute();
        header("Location: login.php");
        exit;
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Register</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    font-family: 'Segoe UI', sans-serif;
}
.card-blur {
    background: rgba(255,255,255,0.9);
    border-radius: 16px;
    padding: 40px 35px;
    max-width: 360px;
    width: 100%;
    box-shadow: 0 6px 20px rgba(0,0,0,0.15);
    text-align: center;
}
.card-blur h2 {
    margin-bottom: 20px;
    font-size: 24px;
    font-weight: 700;
    color: #333;
}
.card-blur .form-control {
    margin-bottom: 12px;
    border-radius: 10px;
}
.card-blur button {
    width: 100%;
    padding: 12px;
    border-radius: 10px;
    font-size: 16px;
    font-weight: bold;
    color: #fff;
    background: linear-gradient(90deg, #d6336c, #b42b59);
    border: none;
    cursor: pointer;
    transition: all 0.3s;
}
.card-blur button:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 12px rgba(0,0,0,0.2);
    background: linear-gradient(90deg, #b42b59, #912047);
}
.card-blur a {
    color: #d6336c;
    font-weight: 600;
    text-decoration: none;
    display: block;
    margin-top: 14px;
}
.card-blur a:hover {
    text-decoration: underline;
}
.error {
    color: #d6336c;
    margin-bottom: 12px;
    font-size: 14px;
}
</style>
</head>
<body>

<div class="card-blur">
    <h2>Create Account</h2>
    <form method="POST">
        <?php if(isset($error)) echo '<div class="error">'.htmlspecialchars($error).'</div>'; ?>
        <input type="text" name="username" class="form-control" placeholder="Username" required>
        <input type="email" name="email" class="form-control" placeholder="Email" required>
        <input type="password" name="password" class="form-control" placeholder="Password" required>
        <button type="submit" name="register">Register</button>
    </form>
    <a href="login.php">Already have an account? Login</a>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
