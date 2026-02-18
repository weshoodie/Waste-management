<?php
include "../config/db.php";
session_start();

if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$vehicles = $conn->query("
SELECT v.*, d.name AS driver_name
FROM vehicles v
LEFT JOIN drivers d ON v.driver_id=d.id
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Vehicles Report</title>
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
<h2>Vehicles Report</h2>

<table>
<tr>
<th>#</th><th>Vehicle Number</th><th>Status</th><th>Availability</th><th>Driver</th>
</tr>
<?php $i=1; while($v=$vehicles->fetch_assoc()): ?>
<tr>
<td><?= $i++ ?></td>
<td><?= $v['vehicle_number'] ?></td>
<td><?= $v['status'] ?></td>
<td><?= $v['availability'] ?></td>
<td><?= $v['driver_name'] ?? 'Unassigned' ?></td>
</tr>
<?php endwhile; ?>
</table>
</div>

</body>
</html>
