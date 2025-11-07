<?php
ob_start();
session_start();
include("config.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'user') {
    header("Location: login.php");
    exit();
}

$uid = $_SESSION['user_id'];
$errors = [];
$successMessage = '';

if (isset($_POST['place_orders'])) {
    if (!empty($_POST['selected'])) {
        $payment = $_POST['global_payment'] ?? '';
        $delivery = $_POST['global_delivery'] ?? '';
        $address = $_POST['global_address'] ?? '';
        $contact = $_POST['global_contact'] ?? '';
        $ref_number = null;

        if (empty($payment)) $errors[] = "⚠ Please select a payment method.";
        if (empty($delivery)) $errors[] = "⚠ Please select a delivery method.";
        if ($delivery == 'delivery') {
            if (empty($address)) $errors[] = "⚠ Please provide delivery address.";
            if (empty($contact)) $errors[] = "⚠ Please provide contact number.";
        }

        if ($payment == 'gcash') {
            if (!empty($_FILES['global_ref']['tmp_name'])) {
                if (!is_dir("uploads")) mkdir("uploads", 0777, true);
                $filename = time() . "_" . basename($_FILES['global_ref']['name']);
                $ref_number = "uploads/" . $filename;
                move_uploaded_file($_FILES['global_ref']['tmp_name'], $ref_number);
            } else {
                $errors[] = "⚠ Please upload GCash proof.";
            }
        }

        if (empty($errors)) {
            foreach ($_POST['selected'] as $index) {
                $mid = intval($_POST['menu_id'][$index]);
                $qty = intval($_POST['quantity'][$index]);

                $stmt = $conn->prepare("SELECT status, price, name FROM menu WHERE id=?");
                $stmt->bind_param("i", $mid);
                $stmt->execute();
                $menuItem = $stmt->get_result()->fetch_assoc();
                $stmt->close();

                if (!$menuItem || $menuItem['status'] != 'available') {
                    $errors[] = "❌ {$menuItem['name']} is unavailable.";
                    continue;
                }

                $price = $menuItem['price'];
                $total = $qty * $price;
                $stmt = $conn->prepare("
                    INSERT INTO orders (user_id, menu_id, quantity, total, payment, ref_number, delivery_method, delivery_address, contact_number)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
                ");
                $stmt->bind_param("iiissssss", $uid, $mid, $qty, $total, $payment, $ref_number, $delivery, $address, $contact);
                $stmt->execute();
                $stmt->close();
            }

            if (empty($errors)) {
                $_SESSION['successMessage'] = "✅ All marked orders placed successfully!";
                header("Location: user.php");
                exit();
            }
        }
    } else {
        $errors[] = "⚠ Please mark at least one menu to order.";
    }
}

if (isset($_SESSION['successMessage'])) {
    $successMessage = $_SESSION['successMessage'];
    unset($_SESSION['successMessage']);
}

$categories = ["Main Dish", "Drinks", "Dessert", "Appetizer", "Uncategorized"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    margin:0;
    font-family:'Segoe UI',sans-serif;
    background:linear-gradient(-45deg,#16a34a,#0ea5e9,#9333ea,#f97316);
    background-size:400% 400%;
    animation: gradientBG 12s ease infinite;
    color:#fff;
}
@keyframes gradientBG {0%{background-position:0% 50%;}50%{background-position:100% 50%;}100%{background-position:0% 50%;}}
.sidebar {
    position:fixed;
    top:0; left:0;
    height:100%;
    width:230px;
    background:rgba(0,0,0,0.4);
    padding-top:30px;
}
.sidebar a {
    display:block;
    color:#fff;
    text-decoration:none;
    padding:15px 20px;
    font-weight:bold;
}
.sidebar a:hover {
    background:rgba(255,255,255,0.2);
    border-radius:10px;
}
.main {
    margin-left:250px;
    padding:20px;
}
.card {
    background:rgba(255,255,255,0.15);
    border-radius:15px;
    text-align:center;
    padding:20px;
}
.hidden { display:none; }
.mark { transform:scale(1.3); margin-right:5px; cursor:pointer; }
.logout {
    position: fixed;
    top: 20px; right: 20px;
    background:#ef4444;
    padding:10px 20px;
    border-radius:10px;
    text-decoration:none;
    color:white;
    font-weight:bold;
}
.logout:hover { background:#dc2626; }
</style>
<script>
function toggleDashboard(){
    const cat=document.getElementById('categoryList');
    cat.style.display=(cat.style.display==='none'||cat.style.display==='')?'block':'none';
}
function showMenu(cat){
    document.querySelectorAll('.menu-category').forEach(div=>div.style.display='none');
    document.getElementById('cat_'+cat).style.display='block';
}
function checkMarks(){
    const marked=document.querySelectorAll('input[name="selected[]"]:checked').length;
    document.getElementById('globalOptions').style.display=(marked>0)?'block':'none';
}
function toggleGlobalPayment(sel){
    const gc=document.getElementById('globalGcash');
    const ad=document.getElementById('adminInfo');
    gc.style.display=(sel.value==='gcash')?'block':'none';
    ad.style.display=(sel.value==='gcash')?'block':'none';
}
function toggleGlobalDelivery(sel){
    const a=document.getElementById('globalAddress');
    const c=document.getElementById('globalContact');
    if(sel.value==='delivery'){a.style.display='block'; c.style.display='block';}
    else {a.style.display='none'; c.style.display='none';}
}
</script>
</head>
<body>
<div class="sidebar">
    <a href="#" onclick="toggleDashboard()">📋 Dashboard</a>
    <div id="categoryList" class="hidden mt-2" style="padding-left:15px;">
        <?php foreach($categories as $c): ?>
            <a href="#" onclick="showMenu('<?= md5($c) ?>')">🍽 <?= htmlspecialchars($c) ?></a>
        <?php endforeach; ?>
    </div>
</div>

<a href="logout.php" class="logout">🚪 Logout</a>

<div class="main">
    <h1 class="text-center mb-4">🍽 YumZone MENU</h1>

    <?php if ($successMessage): ?>
        <div class="alert alert-success"><?= htmlspecialchars($successMessage) ?></div>
    <?php endif; ?>
    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger"><ul><?php foreach($errors as $e){ echo "<li>$e</li>"; } ?></ul></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <?php 
        $index=0;
        foreach ($categories as $cat) {
            $stmt = $conn->prepare("SELECT * FROM menu WHERE category=? ORDER BY name ASC");
            $stmt->bind_param("s",$cat);
            $stmt->execute();
            $menu = $stmt->get_result();
            if($menu->num_rows>0) {
                echo "<div id='cat_".md5($cat)."' class='menu-category hidden'>";
                echo "<h3>".htmlspecialchars($cat)."</h3><div class='row g-3'>";
                while($m=$menu->fetch_assoc()) {
        ?>
        <div class="col-md-4">
            <div class="card p-3">
                <h5><?= htmlspecialchars($m['name']) ?></h5>
                <?php if(!empty($m['image'])): ?>
                    <img src="<?= htmlspecialchars($m['image']) ?>" class="img-fluid mb-2" style="max-height:150px; object-fit:cover;">
                <?php endif; ?>
                <p><?= htmlspecialchars($m['description']) ?></p>
                <p><b>₱<?= number_format($m['price'],2) ?></b></p>
                <?php if($m['status']=='available'): ?>
                    <label><input type="checkbox" name="selected[]" value="<?= $index ?>" class="mark" onchange="checkMarks()"> Mark</label>
                    <input type="hidden" name="menu_id[]" value="<?= $m['id'] ?>">
                    <input type="number" name="quantity[]" value="1" min="1" class="form-control mb-1">
                <?php else: ?>
                    <button class="btn btn-secondary w-100" disabled>Unavailable</button>
                <?php endif; ?>
            </div>
        </div>
        <?php
                    $index++;
                }
                echo "</div></div>";
            }
            $stmt->close();
        }
        ?>
        
        <div id="globalOptions" class="hidden mt-4">
            <h4>🧾 Order Details (for all marked)</h4>
            <select name="global_payment" class="form-select mb-2" onchange="toggleGlobalPayment(this)">
                <option value="">Select Payment</option>
                <option value="cash">Cash</option>
                <option value="gcash">GCash</option>
            </select>
            <div id="globalGcash" class="hidden mb-2">
                <input type="file" name="global_ref">
            </div>
            <div id="adminInfo" class="hidden mb-2">
                <p>Admin: Te**ie Qu***do | 09756614570</p>
            </div>

            <select name="global_delivery" class="form-select mb-2" onchange="toggleGlobalDelivery(this)">
                <option value="">Select Delivery</option>
                <option value="pickup">Pickup</option>
                <option value="delivery">Delivery</option>
            </select>
            <input type="text" name="global_address" id="globalAddress" class="form-control mb-2 hidden" placeholder="Delivery Address">
            <input type="text" name="global_contact" id="globalContact" class="form-control mb-2 hidden" placeholder="Contact Number">
            <button type="submit" name="place_orders" class="btn btn-primary w-50">✅ Place All Marked Orders</button>
        </div>
    </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php ob_end_flush(); ?>
