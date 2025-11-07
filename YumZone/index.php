<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Foodelicious</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      color: #333;
      background: #f8f9fa;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }
    nav {
      background: #fff;
      padding: 15px 20px;
      border-bottom: 1px solid #ddd;
    }
    nav h1 {
      margin: 0;
      font-size: 22px;
      color: #d6336c;
    }
    .hero {
      flex: 1;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      text-align: center;
      padding: 40px 20px;
    }
    .hero h2 {
      font-size: 28px;
      color: #222;
      margin-bottom: 10px;
    }
    .hero p {
      font-size: 16px;
      margin-bottom: 20px;
    }
    .btn {
      display: inline-block;
      padding: 10px 20px;
      border-radius: 6px;
      font-weight: bold;
      text-decoration: none;
    }
    .btn-primary {
      background: #d6336c;
      color: #fff;
    }
    .btn-primary:hover {
      background: #b42b59;
    }
    footer {
      background: #fff;
      text-align: center;
      padding: 12px;
      font-size: 14px;
      color: #555;
      border-top: 1px solid #ddd;
    }
  </style>
</head>
<body>
  <nav>
    <h1>Yumzone</h1>
  </nav>
  <section class="hero">
    <h2>Delicious Meals Anytime</h2>
    <p>Fresh, fast, and made with love. Order your favorite food now.</p>
    <a href="register.php" class="btn btn-primary">Get Started</a>
  </section>
  <footer>
    &copy; 2025 Foodelicious
  </footer>
</body>
</html>
