<?php
session_start();
include("config.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

if (isset($_POST['update_status'])) {
    $oid    = intval($_POST['order_id']);
    $status = $_POST['status'];
    $stmt   = $conn->prepare("UPDATE orders SET status=? WHERE id=?");
    $stmt->bind_param("si", $status, $oid);
    $stmt->execute();
    $stmt->close();
    exit("success");
}

if (isset($_POST['delete_menu'])) {
    $mid  = intval($_POST['menu_id']);
    $stmt = $conn->prepare("DELETE FROM menu WHERE id=?");
    $stmt->bind_param("i", $mid);
    $stmt->execute();
    $stmt->close();
    exit("success");
}

if (isset($_POST['toggle_status'])) {
    $mid    = intval($_POST['menu_id']);
    $status = ($_POST['current_status'] == 'available') ? 'unavailable' : 'available';
    $stmt   = $conn->prepare("UPDATE menu SET status=? WHERE id=?");
    $stmt->bind_param("si", $status, $mid);
    $stmt->execute();
    $stmt->close();
    exit("success");
}

$today      = date("Y-m-d");
$thisMonth  = date("Y-m");
$thisWeek   = date("W");

$dailySales = 0;
$res = $conn->query("SELECT SUM(total) AS total FROM orders WHERE status='completed' AND DATE(order_date) = '$today'");
if ($res && $row = $res->fetch_assoc()) $dailySales = $row['total'] ?? 0;

$weeklySales = 0;
$res = $conn->query("SELECT SUM(total) AS total FROM orders WHERE status='completed' AND WEEK(order_date, 1) = '$thisWeek'");
if ($res && $row = $res->fetch_assoc()) $weeklySales = $row['total'] ?? 0;

$monthlySales = 0;
$res = $conn->query("SELECT SUM(total) AS total FROM orders WHERE status='completed' AND DATE_FORMAT(order_date,'%Y-%m') = '$thisMonth'");
if ($res && $row = $res->fetch_assoc()) $monthlySales = $row['total'] ?? 0;

$mostOrdered = null;
$sql = "SELECT m.name AS menu_name, SUM(o.quantity) AS total_qty
        FROM orders o
        JOIN menu m ON o.menu_id = m.id
        WHERE o.status='completed'
        GROUP BY o.menu_id
        ORDER BY total_qty DESC
        LIMIT 1";
$res = $conn->query($sql);
if ($res && $res->num_rows > 0) $mostOrdered = $res->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
* { box-sizing:border-box; margin:0; padding:0; font-family:'Poppins',sans-serif; }
body { display:flex; background:#f3f4f6; min-height:100vh; }
.sidebar { width:220px; background:#1e40af; color:#fff; display:flex; flex-direction:column; padding:20px; position:fixed; top:0; bottom:0; }
.sidebar h2 { text-align:center; margin-bottom:30px; font-size:20px; }
.sidebar a { color:#fff; text-decoration:none; padding:12px 15px; display:block; border-radius:6px; margin-bottom:5px; font-weight:600; transition:0.3s; }
.sidebar a.active, .sidebar a:hover { background:#2563eb; }
.main { margin-left:240px; padding:20px; width:100%; }
header { display:flex; justify-content:space-between; align-items:center; background:#1e40af; color:#fff; padding:15px 20px; border-radius:8px; margin-bottom:20px; box-shadow:0 3px 6px rgba(0,0,0,0.1); }
header h1 { font-size:22px; }
.dashboard { display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:20px; margin-bottom:20px; }
.card { background:#fff; border-radius:12px; padding:20px; box-shadow:0 2px 8px rgba(0,0,0,0.1); text-align:center; transition:0.3s; }
.card:hover { transform:translateY(-3px); }
.card h2 { font-size:16px; color:#555; margin-bottom:10px; }
.card p { font-weight:700; font-size:22px; margin:0; }
.section { background:#fff; border-radius:12px; padding:20px; box-shadow:0 3px 8px rgba(0,0,0,0.1); margin-bottom:20px; }
.section h2 { font-size:18px; color:#1e40af; margin-bottom:15px; }
table { width:100%; border-collapse:collapse; font-size:14px; }
table th, table td { padding:10px; border:1px solid #e5e7eb; text-align:left; }
table th { background:#1e40af; color:#fff; }
select { padding:5px; border-radius:5px; border:1px solid #d1d5db; }
.menu-item { display:flex; justify-content:space-between; align-items:center; border:1px solid #e5e7eb; padding:10px; margin-bottom:10px; border-radius:8px; background:#f9fafb; }
.menu-item img { width:70px; height:70px; object-fit:cover; border-radius:6px; margin-right:10px; }
.menu-item-info { flex:1; }
.menu-item-info p { margin:3px 0; }
.menu-item-actions button { margin-right:5px; cursor:pointer; }
.btn { padding:6px 12px; border:none; border-radius:6px; font-size:13px; font-weight:600; cursor:pointer; }
.btn-red { background:#dc2626; color:#fff; }
.btn-green { background:#16a34a; color:#fff; }
.btn-yellow { background:#fbbf24; color:#fff; }
.btn-blue { background:#2563eb; color:#fff; }
.btn:hover { opacity:.9; }
@media (max-width:768px){ .sidebar { position:relative; width:100%; flex-direction:row; justify-content:space-around; } .main { margin-left:0; } }
</style>
</head>
<body>
<div class="sidebar">
    <h2>🍽 Admin</h2>
    <a id="dashboardLink" class="active">Dashboard</a>
    <a id="ordersLink">Orders</a>
    <a id="menuLink">Menu</a>
    <a href="logout.php" style="margin-top:auto; text-align:center; background:#ef4444; padding:10px 0;">Logout</a>
</div>
<div class="main">
<header><h1>Admin Dashboard</h1></header>

<div id="dashboardSection" class="section">
  <div class="dashboard">
    <div class="card" style="background:#dcfce7;"><h2>Daily Sales</h2><p>₱<?= number_format($dailySales,2) ?></p></div>
    <div class="card" style="background:#fef9c3;"><h2>Weekly Sales</h2><p>₱<?= number_format($weeklySales,2) ?></p></div>
    <div class="card" style="background:#dbeafe;"><h2>Monthly Sales</h2><p>₱<?= number_format($monthlySales,2) ?></p></div>
    <div class="card" style="background:#ede9fe;"><h2>Most Ordered</h2><p><?= $mostOrdered ? htmlspecialchars($mostOrdered['menu_name']) : 'No data' ?></p></div>
  </div>
</div>

<div id="ordersSection" class="section" style="display:none;">
  <h2>📦 Orders</h2>
  <div id="ordersContainer"></div>
</div>

<div id="menuSection" class="section" style="display:none;">
  <h2>🍴 Menu List</h2>
  <?php
  $menu = $conn->query("SELECT * FROM menu ORDER BY name ASC");
  while ($m = $menu->fetch_assoc()):
  ?>
    <div class="menu-item">
      <div style="display:flex;align-items:center;">
        <?php if (!empty($m['image'])): ?><img src="<?= htmlspecialchars($m['image']) ?>"><?php endif; ?>
        <div class="menu-item-info">
          <p><strong><?= htmlspecialchars($m['name']) ?></strong></p>
          <p><?= htmlspecialchars($m['description']) ?></p>
          <p style="color:#16a34a;font-weight:bold;">₱<?= number_format($m['price'],2) ?></p>
          <p style="font-size:12px;font-weight:bold; color:<?= $m['status']=='available'?'#16a34a':'#dc2626' ?>"><?= ucfirst($m['status']) ?></p>
        </div>
      </div>
      <div class="menu-item-actions">
        <button class="btn <?= $m['status']=='available'?'btn-yellow':'btn-green' ?>" onclick="toggleStatus(<?= $m['id'] ?>,'<?= $m['status'] ?>', this)">
          <?= $m['status']=='available'?'Unavailable':'Available' ?>
        </button>
        <button class="btn btn-red" onclick="deleteMenu(<?= $m['id'] ?>, this)">Delete</button>
      </div>
    </div>
  <?php endwhile; ?>
  <a href="upload_menu.php" class="btn btn-blue" style="margin-top:15px; display:inline-block;">+ Add Menu</a>
</div>

</div>
<script>
// JS remains same as before
let ordersInterval;
function loadOrders(){fetch("fetch_orders.php").then(res=>res.text()).then(data=>{document.getElementById("ordersContainer").innerHTML=data;});}
function startOrdersRefresh(){loadOrders(); ordersInterval=setInterval(loadOrders,5000);}
function stopOrdersRefresh(){if(ordersInterval) clearInterval(ordersInterval);}
const dashboard=document.getElementById('dashboardSection'),orders=document.getElementById('ordersSection'),menu=document.getElementById('menuSection');
document.getElementById('dashboardLink').addEventListener('click',()=>{dashboard.style.display='block'; orders.style.display='none'; menu.style.display='none'; setActive('dashboardLink'); stopOrdersRefresh();});
document.getElementById('ordersLink').addEventListener('click',()=>{dashboard.style.display='none'; orders.style.display='block'; menu.style.display='none'; setActive('ordersLink'); startOrdersRefresh();});
document.getElementById('menuLink').addEventListener('click',()=>{dashboard.style.display='none'; orders.style.display='none'; menu.style.display='block'; setActive('menuLink'); stopOrdersRefresh();});
function setActive(id){document.querySelectorAll('.sidebar a').forEach(a=>a.classList.remove('active')); document.getElementById(id).classList.add('active');}
function toggleStatus(menuId,currentStatus,btn){let f=new FormData(); f.append("menu_id",menuId); f.append("current_status",currentStatus); f.append("toggle_status","1"); fetch("admin.php",{method:"POST",body:f}).then(()=>{if(currentStatus=='available'){btn.textContent="Available"; btn.className="btn btn-green"; btn.setAttribute('onclick',`toggleStatus(${menuId},'unavailable',this)`);}else{btn.textContent="Unavailable"; btn.className="btn btn-yellow"; btn.setAttribute('onclick',`toggleStatus(${menuId},'available',this)`);}});}
function deleteMenu(menuId,btn){if(!confirm("Delete this menu item?")) return; let f=new FormData(); f.append("menu_id",menuId); f.append("delete_menu","1"); fetch("admin.php",{method:"POST",body:f}).then(()=>{btn.closest('.menu-item').remove();});}
function updateStatus(orderId,newStatus){if(!confirm(`Are you sure you want to change the status to "${newStatus}"?`)) return; let f=new FormData(); f.append('order_id',orderId); f.append('status',newStatus); f.append('update_status','1'); fetch('admin.php',{method:'POST',body:f}).then(res=>res.text()).then(res=>{if(res.trim()==='success'){alert('Order status updated!');loadOrders();}else{alert('Failed to update order status.');}});}
</script>
</body>
</html>
