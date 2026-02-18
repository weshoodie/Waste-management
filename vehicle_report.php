<?php
include "../config/db.php";

/* =======================
   SESSION & ACCESS
======================= */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

/* =======================
   HANDLE ADMIN ACTIONS
======================= */

// Approve scheduled pickup
if (isset($_GET['approve_pickup'])) {
    $id = (int)$_GET['approve_pickup'];

    $stmt = $conn->prepare("
        UPDATE pickups 
        SET status='approved' 
        WHERE id=? AND status='scheduled'
    ");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: view_pickups.php");
    exit;
}

// Approve payment
if (isset($_GET['approve_payment'])) {
    $id = (int)$_GET['approve_payment'];

    $stmt = $conn->prepare("
        SELECT user_id, price 
        FROM pickups 
        WHERE id=? AND payment_status='pending'
    ");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $pickup = $stmt->get_result()->fetch_assoc();

    if ($pickup) {
        $stmt = $conn->prepare("
            INSERT INTO payments (user_id, pickup_id, amount, status)
            VALUES (?, ?, ?, 'paid')
        ");
        $stmt->bind_param("iid", $pickup['user_id'], $id, $pickup['price']);
        $stmt->execute();

        $stmt = $conn->prepare("
            UPDATE pickups 
            SET payment_status='approved' 
            WHERE id=?
        ");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }

    header("Location: view_pickups.php");
    exit;
}

// Assign vehicle
if (isset($_POST['assign_vehicle'])) {

    $pickup_id  = (int)$_POST['pickup_id'];
    $vehicle_id = (int)$_POST['vehicle_id'];

    if ($pickup_id && $vehicle_id) {

        // Get pickup area name
        $stmt = $conn->prepare("
            SELECT a.name AS area_name
            FROM pickups p
            LEFT JOIN areas a ON p.area_id = a.id
            WHERE p.id=?
        ");
        $stmt->bind_param("i", $pickup_id);
        $stmt->execute();
        $pickup = $stmt->get_result()->fetch_assoc();

        $estate = $pickup['area_name'] ?? 'N/A';

        // Update pickup with vehicle
        $stmt = $conn->prepare("
            UPDATE pickups 
            SET vehicle_id=? 
            WHERE id=?
        ");
        $stmt->bind_param("ii", $vehicle_id, $pickup_id);
        $stmt->execute();

        // Check existing assignment
        $stmt = $conn->prepare("
            SELECT id 
            FROM vehicle_assignments 
            WHERE pickup_id=?
        ");
        $stmt->bind_param("i", $pickup_id);
        $stmt->execute();

        if ($stmt->get_result()->num_rows > 0) {
            $stmt = $conn->prepare("
                UPDATE vehicle_assignments
                SET vehicle_id=?, estate=?, assignment_date=CURDATE()
                WHERE pickup_id=?
            ");
            $stmt->bind_param("isi", $vehicle_id, $estate, $pickup_id);
            $stmt->execute();
        } else {
            $stmt = $conn->prepare("
                INSERT INTO vehicle_assignments
                (vehicle_id, estate, pickup_id, assignment_date)
                VALUES (?, ?, ?, CURDATE())
            ");
            $stmt->bind_param("isi", $vehicle_id, $estate, $pickup_id);
            $stmt->execute();
        }

        // Mark vehicle on route
        $stmt = $conn->prepare("
            UPDATE vehicles 
            SET availability='on_route' 
            WHERE id=?
        ");
        $stmt->bind_param("i", $vehicle_id);
        $stmt->execute();
    }

    header("Location: view_pickups.php");
    exit;
}

/* =======================
   FETCH DATA
======================= */

$pickups = $conn->query("
    SELECT p.*, r.name AS resident_name,
           a.name AS area_name,
           v.vehicle_number, v.availability
    FROM pickups p
    JOIN resident r ON p.user_id = r.id
    LEFT JOIN areas a ON p.area_id = a.id
    LEFT JOIN vehicles v ON p.vehicle_id = v.id
    ORDER BY p.pickup_date DESC
");

$vehicles = $conn->query("
    SELECT * FROM vehicles 
    WHERE status='active'
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Pickup Requests - EcoTrack</title>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<style>
body { font-family: Arial; margin:0; background:#f0f0f0; }
header { background:#27ae60; color:white; padding:20px 40px; display:flex; justify-content:space-between; }
nav a { color:white; text-decoration:none; margin-left:20px; font-weight:bold; }
.container { background:white; padding:30px; border-radius:12px; max-width:1200px; margin:40px auto; }
#map { height:400px; margin-bottom:30px; border-radius:8px; }
table { width:100%; border-collapse:collapse; }
th, td { padding:12px; border:1px solid #ccc; text-align:center; }
th { background:#27ae60; color:white; }
.btn { padding:8px 15px; border-radius:8px; background:#27ae60; color:white; text-decoration:none; }
.btn.billing { background:#2980b9; }
.vehicle-available { background:#2ecc71; color:white; }
.vehicle-onroute { background:#e74c3c; color:white; }
</style>
</head>

<body>

<header>
<h1>Pickup Requests</h1>
<nav>
<a href="dashboard.php">Dashboard</a>
<a href="../auth/logout.php">Logout</a>
</nav>
</header>

<div class="container">

<h2>Pickup Locations</h2>
<div id="map"></div>

<table>
<tr>
<th>Resident</th>
<th>Date</th>
<th>Area</th>
<th>Payment</th>
<th>Pick Vehicle</th>
<th>Action</th>
</tr>

<?php while($row = $pickups->fetch_assoc()): ?>
<tr>
<td><?= htmlspecialchars($row['resident_name']) ?></td>
<td><?= $row['pickup_date'] ?></td>
<td><?= htmlspecialchars($row['area_name'] ?? 'N/A') ?></td>
<td><?= strtoupper($row['payment_status']) ?></td>

<td>
<form method="POST">
<input type="hidden" name="assign_vehicle" value="1">
<input type="hidden" name="pickup_id" value="<?= $row['id'] ?>">

<select name="vehicle_id" onchange="this.form.submit()">
<option value="">Select Vehicle</option>
<?php
$vehicles->data_seek(0);
while($v = $vehicles->fetch_assoc()):
$selected = ($row['vehicle_id'] == $v['id']) ? 'selected' : '';
$cls = $v['availability']=='available'?'vehicle-available':'vehicle-onroute';
?>
<option value="<?= $v['id'] ?>" class="<?= $cls ?>" <?= $selected ?>>
<?= htmlspecialchars($v['vehicle_number']) ?> (<?= $v['availability'] ?>)
</option>
<?php endwhile; ?>
</select>
</form>
</td>

<td>
<?php if($row['status']=='scheduled'): ?>
<a class="btn" href="?approve_pickup=<?= $row['id'] ?>">Approve Pickup</a>
<?php elseif($row['payment_status']=='pending'): ?>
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
const map = L.map('map').setView([-1.286389,36.817223],13);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

<?php
$pickups->data_seek(0);
while($p = $pickups->fetch_assoc()):
$color = $p['status']=='scheduled'?'red':($p['payment_status']=='approved'?'green':'orange');
?>
L.circleMarker([<?= $p['latitude'] ?>,<?= $p['longitude'] ?>],{
color:'<?= $color ?>', radius:8
}).addTo(map)
.bindPopup("<?= addslashes($p['resident_name']) ?><br><?= $p['area_name'] ?>");
<?php endwhile; ?>
</script>

</body>
</html>
