<?php
include "../config/db.php";

// Safe session start
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Collector authentication
if (!isset($_SESSION['collector'])) {
    header("Location: login.php");
    exit;
}

$pickup_id = $_GET['id'] ?? null;
if (!$pickup_id) {
    die("No pickup selected.");
}

// Fetch pickup details with assigned vehicle and payment
$stmt = $conn->prepare("
    SELECT p.*, r.name AS resident_name, r.estate, r.phone, v.vehicle_number, v.availability
    FROM pickups p
    JOIN resident r ON p.user_id = r.id
    LEFT JOIN vehicles v ON p.vehicle_id = v.id
    WHERE p.id=? LIMIT 1
");
$stmt->bind_param("i", $pickup_id);
$stmt->execute();
$pickup = $stmt->get_result()->fetch_assoc();
if (!$pickup) die("Pickup not found.");

// Pricing setup
$bin_price_map = [25 => 200, 50 => 300, 75 => 350, 100 => 500];
$distance_price_per_km = 100;

// Message for UI
$message = '';
$message_type = '';

if (isset($_POST['inspect'])) {
    $organic_fill = intval($_POST['organic_fill']);
    $recycle_fill = intval($_POST['recycle_fill']);

    // Validate selection
    if (!in_array($organic_fill, [25,50,75,100]) || !in_array($recycle_fill, [25,50,75,100])) {
        $message = "Please select a valid bin fill percentage (25%,50%,75%,100%).";
        $message_type = "error";
    } else {
        // Calculate weight
        $organic_weight = ($organic_fill / 100) * 75;
        $recycle_weight = ($recycle_fill / 100) * 75;
        $total_weight = $organic_weight + $recycle_weight;

        // Calculate price
        $weight_price = $bin_price_map[$organic_fill] + $bin_price_map[$recycle_fill];
        $distance_price = floatval($pickup['distance_km']) * $distance_price_per_km;
        $total_price = $weight_price + $distance_price;

        // Insert inspection
        $stmt = $conn->prepare("
            INSERT INTO inspections 
            (pickup_id, organic_fill, recyclable_fill, calculated_weight, calculated_price, inspected_by)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $collector_name = $_SESSION['collector']['name'];
        $stmt->bind_param("iiidds", $pickup_id, $organic_fill, $recycle_fill, $total_weight, $total_price, $collector_name);
        $stmt->execute();

        // Update pickup with inspection details
        $stmt = $conn->prepare("
            UPDATE pickups
            SET inspection_completed=1, organic_bin_fill=?, recyclable_bin_fill=?, estimated_weight=?, price=?, status='inspected', bin_fill_percentage=?
            WHERE id=?
        ");
        $bin_fill_percentage = max($organic_fill, $recycle_fill); // for simplicity
        $stmt->bind_param("iidiii", $organic_fill, $recycle_fill, $total_weight, $total_price, $bin_fill_percentage, $pickup_id);
        $stmt->execute();

        $message = "Inspection completed! Weight: " . number_format($total_weight,2) . " kg, 
                    Price: " . number_format($total_price,2) . " kSh.<br>
                    Payment status: " . strtoupper($pickup['payment_status']);
        $message_type = "success";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Inspect Pickup - EcoTrack</title>
<style>
body { font-family: Arial; background: #f0f0f0; }
.container { max-width: 700px; margin: 50px auto; background: #fff; padding: 30px; border-radius: 10px; }
select, button { width: 100%; padding: 10px; margin: 10px 0; border-radius: 6px; border: 1px solid #ccc; }
button { background: #27ae60; color: #fff; border: none; cursor: pointer; }
.message { font-weight: bold; margin-bottom: 10px; padding: 10px; border-radius: 6px; }
.message.success { background: #e0f8e0; color: green; }
.message.error { background: #fce4e4; color: red; }
.info-box { background:#f9f9f9; padding:10px; border-radius:6px; margin-bottom:15px; }
.vehicle-status { padding:5px 10px; border-radius:6px; color:#fff; font-weight:bold; display:inline-block; }
.vehicle-available { background:#2ecc71; }
.vehicle-onroute { background:#e74c3c; }
</style>
</head>
<body>
<div class="container">
<h2>Inspect Pickup #<?= $pickup['id'] ?></h2>
<div class="info-box">
<p><strong>Resident:</strong> <?= htmlspecialchars($pickup['resident_name']) ?></p>
<p><strong>Estate:</strong> <?= htmlspecialchars($pickup['estate']) ?></p>
<p><strong>Phone:</strong> <?= htmlspecialchars($pickup['phone']) ?></p>
<p><strong>Assigned Vehicle:</strong> 
<?php if ($pickup['vehicle_number']): ?>
    <span class="vehicle-status <?= $pickup['availability']=='available' ? 'vehicle-available':'vehicle-onroute' ?>">
        <?= htmlspecialchars($pickup['vehicle_number']) ?> (<?= $pickup['availability'] ?>)
    </span>
<?php else: ?>
    Not assigned
<?php endif; ?>
</p>
<p><strong>Payment Status:</strong> <?= strtoupper($pickup['payment_status']) ?></p>
</div>

<?php if($message): ?>
    <div class="message <?= $message_type ?>"><?= $message ?></div>
<?php endif; ?>

<form method="POST">
<label>Organic Bin Fill</label>
<select name="organic_fill" required>
    <option value="">Select</option>
    <option value="25">25%</option>
    <option value="50">50%</option>
    <option value="75">75%</option>
    <option value="100">100%</option>
</select>

<label>Recyclable Bin Fill</label>
<select name="recycle_fill" required>
    <option value="">Select</option>
    <option value="25">25%</option>
    <option value="50">50%</option>
    <option value="75">75%</option>
    <option value="100">100%</option>
</select>

<button type="submit" name="inspect">Complete Inspection</button>
</form>

<a href="dashboard.php" style="display:block; margin-top:15px; color:#27ae60;">Back to Dashboard</a>
</div>
</body>
</html>
