<?php
include "../config/db.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$payments = $conn->query("
    SELECT 
        p.id,
        p.pickup_id,
        p.amount,
        p.status,
        p.paid_at,
        r.name AS resident
    FROM payments p
    JOIN resident r ON p.user_id = r.id
    ORDER BY p.paid_at DESC
");

$total_amount = $conn->query(
    "SELECT SUM(amount) AS total 
     FROM payments 
     WHERE status='paid'"
)->fetch_assoc()['total'] ?? 0;
?>

<!DOCTYPE html>
<html>
<head>
<title>Payments Report</title>
<style>
body { font-family: Arial; background:#f4f4f4; }
.container { max-width:1100px; margin:30px auto; }
.summary { background:white; padding:20px; border-radius:10px; margin-bottom:20px; text-align:center; }
table { width:100%; border-collapse:collapse; background:white; }
th, td { padding:12px; border:1px solid #ccc; text-align:center; }
th { background:#27ae60; color:white; }
</style>
</head>
<body>

<div class="container">
<h2>Payments Report</h2>

<div class="summary">
<h3>Total Revenue Collected: KES <?= number_format($total_amount, 2) ?></h3>
</div>

<table>
<tr>
<th>#</th>
<th>Resident</th>
<th>Pickup ID</th>
<th>Amount</th>
<th>Status</th>
<th>Date</th>
</tr>

<?php $i=1; while($p = $payments->fetch_assoc()): ?>
<tr>
<td><?= $i++ ?></td>
<td><?= htmlspecialchars($p['resident']) ?></td>
<td><?= $p['pickup_id'] ?></td>
<td><?= number_format($p['amount'], 2) ?></td>
<td><?= strtoupper($p['status']) ?></td>
<td><?= $p['paid_at'] ?></td>
</tr>
<?php endwhile; ?>
</table>

</div>

</body>
</html>
