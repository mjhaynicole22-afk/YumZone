<?php
session_start();
include("config.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit();
}

if(isset($_POST['add_menu'])){
    $name = $conn->real_escape_string($_POST['name']);
    $desc = $conn->real_escape_string($_POST['description']);
    $price = floatval($_POST['price']);
    $category = $conn->real_escape_string($_POST['category'] ?? 'Uncategorized');
    $status = 'available';

    $image_path = null;
    if(!empty($_FILES['menu_image']['tmp_name'])){
        if(!is_dir("uploads")) mkdir("uploads",0777,true);
        $image_path = "uploads/".time()."_".basename($_FILES['menu_image']['name']);
        move_uploaded_file($_FILES['menu_image']['tmp_name'], $image_path);
    }

    $conn->query("INSERT INTO menu(name, description, price, status, image, category)
                  VALUES('$name','$desc','$price','$status','$image_path', '$category')");
    
    echo "<script>alert('Menu added successfully!');window.location='upload_menu.php';</script>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Upload Menu</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background: linear-gradient(120deg, #667eea 0%, #764ba2 100%); font-family: Arial, sans-serif; }
.card-blur { background: rgba(255,255,255,0.15); border: 1px solid rgba(255,255,255,0.3); backdrop-filter: blur(10px); border-radius: 12px; padding: 20px; color: #fff; }
.menu-img { width: 100%; height: 160px; object-fit: cover; border-radius: 8px; margin-bottom:10px; }
.menu-category { margin:25px 0 15px; font-size:20px; font-weight:bold; color:#ffe082; }
</style>
</head>
<body>

<div class="container my-4">
  <div class="card card-blur mx-auto" style="max-width:600px;">
    <h2 class="text-center mb-4">🍴 Add New Menu</h2>
    <form method="POST" enctype="multipart/form-data">
      <div class="mb-3">
        <label class="form-label">📌 Menu Name</label>
        <input type="text" name="name" class="form-control" placeholder="Name of food" required>
      </div>
      <div class="mb-3">
        <label class="form-label">📝 Description</label>
        <textarea name="description" class="form-control" placeholder="Enter description..." required></textarea>
      </div>
      <div class="mb-3">
        <label class="form-label">💰 Price</label>
        <input type="number" name="price" step="0.01" class="form-control" placeholder="0.00" required>
      </div>
      <div class="mb-3">
        <label class="form-label">📂 Category</label>
        <select name="category" class="form-select" required>
          <option value="">-- Select Category --</option>
          <option value="Main Dish">Main Dish</option>
          <option value="Drinks">Drinks</option>
          <option value="Dessert">Dessert</option>
          <option value="Appetizer">Appetizer</option>
          <option value="Uncategorized">Uncategorized</option>
        </select>
      </div>
      <div class="mb-3">
        <label class="form-label">🖼 Upload Image</label>
        <input type="file" name="menu_image" class="form-control" required>
      </div>
      <button type="submit" name="add_menu" class="btn btn-success w-100">➕ Add Menu</button>
      <a href="admin.php" class="btn btn-light w-100 mt-2 text-dark">← Back to Dashboard</a>
    </form>
  </div>
</div>

<div class="container menu-list">
  <h2 class="text-white">📂 Menu by Category</h2>
  <?php
  $categories = ["Main Dish", "Drinks", "Dessert", "Appetizer", "Uncategorized"];
  foreach($categories as $cat){
      $result = $conn->query("SELECT * FROM menu WHERE category='$cat' ORDER BY id DESC");
      if($result->num_rows > 0){
          echo "<div class='menu-category'>🍽 $cat</div>";
          echo "<div class='row'>";
          while($row = $result->fetch_assoc()){
              echo "<div class='col-md-4 mb-3'>";
              echo "<div class='card card-blur'>";
              if($row['image']){
                  echo "<img src='{$row['image']}' class='menu-img' alt='food'>";
              }
              echo "<h4>{$row['name']}</h4>";
              echo "<p>{$row['description']}</p>";
              echo "<p><strong>💰 ₱".number_format($row['price'],2)."</strong></p>";
              echo "</div></div>";
          }
          echo "</div>";
      }
  }
  ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
