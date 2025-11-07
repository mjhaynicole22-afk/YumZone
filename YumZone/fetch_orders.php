<?php
include("config.php");

$sql = "SELECT o.*, u.username, m.name AS menu_name 
        FROM orders o 
        JOIN users u ON o.user_id = u.id 
        JOIN menu m ON o.menu_id = m.id 
        ORDER BY o.id DESC";

$result = $conn->query($sql);

if (!$result) {
    echo "<p style='color:red;'>SQL Error: " . $conn->error . "</p>";
    exit;
}

if ($result->num_rows > 0) {
    echo '<table border="1" cellpadding="8" cellspacing="0" width="100%" style="border-collapse: collapse; font-size:14px;">
    <tr style="background:#333; color:white;">
        <th>User</th>
        <th>Menu</th>
        <th>Qty</th>
        <th>Total</th>
        <th>Payment</th>
        <th>Delivery</th>
        <th>Address</th>
        <th>Contact</th>
        <th>Ref</th>
        <th>Status</th>
        <th>Action</th>
    </tr>';

    while ($o = $result->fetch_assoc()) {
        $statusColor = match($o['status']) {
            'approved' => 'blue',
            'completed' => 'green',
            'cancelled' => 'red',
            default => 'orange',
        };

        echo "<tr>";
        echo "<td>" . htmlspecialchars($o['username']) . "</td>";
        echo "<td>" . htmlspecialchars($o['menu_name']) . "</td>";
        echo "<td align='center'>" . $o['quantity'] . "</td>";
        echo "<td><b>₱" . number_format($o['total'], 2) . "</b></td>";
        echo "<td>" . ucfirst($o['payment']) . "</td>";
        echo "<td>" . ucfirst($o['delivery_method']) . "</td>";
        echo "<td>" . htmlspecialchars($o['delivery_address']) . "</td>";
        echo "<td>" . htmlspecialchars($o['contact_number']) . "</td>";
        echo "<td>" . ($o['ref_number'] ? "<a href='" . htmlspecialchars($o['ref_number']) . "' target='_blank'>View</a>" : "") . "</td>";
        echo "<td><span style='color:white; background:$statusColor; padding:3px 6px; border-radius:4px;'>" . ucfirst($o['status']) . "</span></td>";

        echo "<td>
                <select onchange=\"updateStatus({$o['id']}, this.value)\">
                    <option value='pending' " . ($o['status']=='pending'?'selected':'') . ">Pending</option>
                    <option value='approved' " . ($o['status']=='approved'?'selected':'') . ">Approved</option>
                    <option value='completed' " . ($o['status']=='completed'?'selected':'') . ">Completed</option>
                    <option value='cancelled' " . ($o['status']=='cancelled'?'selected':'') . ">Cancelled</option>
                </select>
              </td>";

        echo "</tr>";
    }

    echo "</table>";
} else {
    echo "<p>No new orders.</p>";
}
?>
