<?php
session_start();
include("config.php");
if(!isset($_SESSION['user_id']) || $_SESSION['role']!='admin'){header("Location: login.php");exit();}

if(isset($_GET['id'])){
    $id = intval($_GET['id']);
    $res = $conn->query("SELECT status FROM menu WHERE id='$id'");
    if($res->num_rows>0){
        $row = $res->fetch_assoc();
        $newStatus = $row['status']=='available' ? 'unavailable' : 'available';
        $conn->query("UPDATE menu SET status='$newStatus' WHERE id='$id'");
    }
}
header("Location: admin.php");
exit();
?>
