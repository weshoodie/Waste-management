<?php
include "../config/db.php";
session_start();

if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$assignments = $conn->query("
SELECT va.*, v.vehicle_number
FROM vehicle_assignments va
JOIN vehicles v ON va.vehicle_id=v.id
ORDER BY va.assignment_date DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Vehicle Assignments Report</title>
<style>
body { font-family: Arial; background:#f4f4f4; }
.container { max-width:1100px; margin:30px auto; }
table { width:100%; border-collapse:collapse; background:white; }
th, td { padding:12px; border:1px solid #ccc; text-align:center; }
th { background:#27ae60; color:white; }
</style>
</head>
<body>

<div class="container">
<h2>Vehicle Assignments Report</h2>

<table>
<tr>
<th>#</th><th>Vehicle</th><th>Estate</th><th>Pickup ID</th><th>Date</th>
</tr>
<?php $i=1; while($a=$assignments->fetch_assoc()): ?>
<tr>
<td><?= $i++ ?></td>
<td><?= $a['vehicle_number'] ?></td>
<td><?= $a['estate'] ?: 'N/A' ?></td>
<td><?= $a['pickup_id'] ?></td>
<td><?= $a['assignment_date'] ?></td>
</tr>
<?php endwhile; ?>
</table>
</div>

</body>
</html>
