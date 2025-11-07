<?php
include("config.php");

$today = date("Y-m-d");
$thisMonth = date("Y-m");

$daily = 0;
$monthly = 0;

$res = $conn->query("SELECT SUM(total) AS total FROM orders WHERE status='completed' AND DATE(created_at) = '$today'");
if($res && $row=$res->fetch_assoc()){ $daily = $row['total'] ?? 0; }

$res = $conn->query("SELECT SUM(total) AS total FROM orders WHERE status='completed' AND DATE_FORMAT(created_at, '%Y-%m') = '$thisMonth'");
if($res && $row=$res->fetch_assoc()){ $monthly = $row['total'] ?? 0; }

echo json_encode([
    'daily'   => $daily,
    'monthly' => $monthly
]);
