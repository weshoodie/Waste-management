<?php
include "../config/db.php";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

/* =======================
   SESSION + AUTH
======================= */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

/* =======================
   APPROVE PICKUP
======================= */
if (isset($_GET['approve_pickup'])) {
    $id = (int)$_GET['approve_pickup'];

    $stmt = $conn->prepare(
        "UPDATE pickups 
         SET status='approved' 
         WHERE id=? AND status='scheduled'"
    );
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: view_pickups.php");
    exit;
}

/* =======================
   APPROVE PAYMENT
======================= */
if (isset($_GET['approve_payment'])) {
    $pickup_id = (int)$_GET['approve_payment'];

    $stmt = $conn->prepare(
        "SELECT user_id, price 
         FROM pickups 
         WHERE id=? AND payment_status='pending'"
    );
    $stmt->bind_param("i", $pickup_id);
    $stmt->execute();
    $pickup = $stmt->get_result()->fetch_assoc();

    if ($pickup) {
        $pay = $conn->prepare(
            "INSERT INTO payments (user_id, pickup_id, amount, status)
             VALUES (?, ?, ?, 'paid')"
        );
        $pay->bind_param(
            "iid",
            $pickup['user_id'],
            $pickup_id,
            $pickup['price']
        );
        $pay->execute();

        $up = $conn->prepare(
            "UPDATE pickups 
             SET payment_status='approved' 
             WHERE id=?"
        );
        $up->bind_param("i", $pickup_id);
        $up->execute();
    }

    header("Location: view_pickups.php");
    exit;
}

/* =======================
   MARK VEHICLE AVAILABLE
======================= */
if (isset($_GET['mark_available'])) {
    $vehicle_id = (int)$_GET['mark_available'];

    $stmt = $conn->prepare(
        "UPDATE vehicles 
         SET availability='available' 
         WHERE id=?"
    );
    $stmt->bind_param("i", $vehicle_id);
    $stmt->execute();

    header("Location: view_pickups.php");
    exit;
}

/* =======================
   ASSIGN VEHICLE
======================= */
if (!empty($_POST['pickup_id']) && !empty($_POST['vehicle_id'])) {
    $pickup_id  = (int)$_POST['pickup_id'];
    $vehicle_id = (int)$_POST['vehicle_id'];

    // assign vehicle to pickup
    $stmt = $conn->prepare(
        "UPDATE pickups 
         SET vehicle_id=? 
         WHERE id=?"
    );
    $stmt->bind_param("ii", $vehicle_id, $pickup_id);
    $stmt->execute();

    // log assignment
    $assign = $conn->prepare(
        "INSERT INTO vehicle_assignments (vehicle_id, pickup_id)
         VALUES (?, ?)"
    );
    $assign->bind_param("ii", $vehicle_id, $pickup_id);
    $assign->execute();

    // update vehicle status
    $stmt2 = $conn->prepare(
        "UPDATE vehicles 
         SET availability='on_route' 
         WHERE id=?"
    );
    $stmt2->bind_param("i", $vehicle_id);
    $stmt2->execute();

    header("Location: view_pickups.php");
    exit;
}

/* =======================
   FETCH DATA
======================= */
$pickups = $conn->query(
    "SELECT 
        p.*,
        r.name AS resident_name,
        r.estate,
        v.vehicle_number,
        v.availability
     FROM pickups p
     JOIN resident r ON p.user_id = r.id
     LEFT JOIN vehicles v ON p.vehicle_id = v.id
     ORDER BY p.pickup_date DESC"
);

$vehicles = $conn->query(
    "SELECT * FROM vehicles WHERE status='active'"
);
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Pickup Management</title>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<style>
body{font-family:Arial;background:#f4f6f8;margin:0}
header{background:#27ae60;color:#fff;padding:20px 40px;display:flex;justify-content:space-between}
nav a{color:#fff;text-decoration:none;margin-left:20px;font-weight:bold}
.container{background:#fff;padding:30px;border-radius:12px;max-width:1200px;margin:30px auto}
#map{height:400px;border-radius:10px;margin-bottom:30px}
table{width:100%;border-collapse:collapse}
th,td{padding:12px;border:1px solid #ccc;text-align:center}
th{background:#27ae60;color:#fff}
.btn{padding:8px 14px;border-radius:6px;color:#fff;text-decoration:none;font-weight:bold;background:#27ae60}
.btn.billing{background:#2980b9}
.btn.available{background:#8e44ad}
</style>
</head>

<body>

<header>
<h2>Admin Pickup Management</h2>
<nav>
<a href="dashboard.php">Dashboard</a>
<a href="../auth/logout.php">Logout</a>
</nav>
</header>

<div class="container">

<h3>Pickup Locations</h3>
<div id="map"></div>

<h3>Pickup Requests</h3>

<table>
<tr>
<th>Resident</th>
<th>Estate</th>
<th>Date</th>
<th>Weight</th>
<th>Status</th>
<th>Payment</th>
<th>Vehicle</th>
<th>Action</th>
</tr>

<?php while ($row = $pickups->fetch_assoc()): ?>
<tr>
<td><?= htmlspecialchars($row['resident_name']) ?></td>
<td><?= htmlspecialchars($row['estate']) ?></td>
<td><?= $row['pickup_date'] ?></td>
<td><?= $row['estimated_weight'] ?? '-' ?></td>
<td><?= strtoupper($row['status']) ?></td>
<td><?= strtoupper($row['payment_status']) ?></td>

<td>
<form method="POST">
<input type="hidden" name="pickup_id" value="<?= $row['id'] ?>">
<select name="vehicle_id" onchange="this.form.submit()">
<option value="">Select Vehicle</option>
<?php
$vehicles->data_seek(0);
while ($v = $vehicles->fetch_assoc()):
?>
<option value="<?= $v['id'] ?>" <?= $row['vehicle_id']==$v['id']?'selected':'' ?>>
<?= htmlspecialchars($v['vehicle_number']) ?> (<?= $v['availability'] ?>)
</option>
<?php endwhile; ?>
</select>
</form>

<?php if ($row['availability'] === 'on_route'): ?>
<br><br>
<a class="btn available"
   href="?mark_available=<?= $row['vehicle_id'] ?>"
   onclick="return confirm('Mark this vehicle as available?');">
Mark Available
</a>
<?php endif; ?>
</td>

<td>
<?php if ($row['status']=='scheduled'): ?>
<a class="btn" href="?approve_pickup=<?= $row['id'] ?>">Approve</a>
<?php elseif ($row['payment_status']=='pending'): ?>
<a class="btn billing" href="?approve_payment=<?= $row['id'] ?>">Approve Payment</a>
<?php else: ?>
—
<?php endif; ?>
</td>
</tr>
<?php endwhile; ?>
</table>

</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
const map = L.map('map').setView([-1.286389,36.817223],12);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{
    attribution:'&copy; OpenStreetMap'
}).addTo(map);

<?php
$pickups->data_seek(0);
while ($p = $pickups->fetch_assoc()):
$color = $p['payment_status']=='approved' ? 'green' :
         ($p['status']=='approved' ? 'orange' : 'red');
?>
L.circleMarker(
    [<?= $p['latitude'] ?>, <?= $p['longitude'] ?>],
    { color:'<?= $color ?>', radius:8 }
).addTo(map)
.bindPopup("<b><?= addslashes($p['resident_name']) ?></b><br>Status: <?= $p['status'] ?><br>Payment: <?= $p['payment_status'] ?>");
<?php endwhile; ?>
</script>

</body>
</html>
