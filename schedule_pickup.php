<?php
include "../config/db.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Resident access only
if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'resident') {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user']['id'];

// Load service area
$area_res = $conn->query("SELECT * FROM areas WHERE name='Nairobi' LIMIT 1");
if ($area_res->num_rows === 0) {
    die("Service area not configured.");
}
$area = $area_res->fetch_assoc();

// Message variables
$message = "";
$message_type = "";

/* ===========================
   PROCESS FORM
=========================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'schedule_pickup') {

    $pickup_date = $_POST['pickup_date'] ?? '';
    $lat = $_POST['latitude'] ?? '';
    $lng = $_POST['longitude'] ?? '';

    if (!is_numeric($lat) || !is_numeric($lng)) {
        $message = "Please select a pickup location on the map.";
        $message_type = "error";
    } elseif (!$pickup_date || strtotime($pickup_date) < strtotime(date('Y-m-d'))) {
        $message = "Pickup date cannot be in the past.";
        $message_type = "error";
    } else {

        $stmt = $conn->prepare("
            INSERT INTO pickups 
            (user_id, pickup_date, latitude, longitude, area_id, status, distance_km, price)
            VALUES (?, ?, ?, ?, ?, 'scheduled', 0, 0)
        ");

        $stmt->bind_param(
            "isddi",
            $user_id,
            $pickup_date,
            $lat,
            $lng,
            $area['id']
        );

        if ($stmt->execute()) {
            $message = "✅ Pickup scheduled successfully.";
            $message_type = "success";
        } else {
            $message = "Database error while scheduling pickup.";
            $message_type = "error";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Schedule Pickup</title>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>

<style>
body {
    font-family: Arial;
    background: #f4f6f7;
    margin: 0;
}
header {
    background: #27ae60;
    color: white;
    padding: 20px;
    display: flex;
    justify-content: space-between;
}
nav a {
    color: white;
    margin-left: 20px;
    text-decoration: none;
    font-weight: bold;
}
.container {
    background: white;
    padding: 30px;
    max-width: 700px;
    margin: 40px auto;
    border-radius: 10px;
}
#map {
    height: 400px;
    border-radius: 8px;
    margin-bottom: 20px;
}
button {
    padding: 12px 20px;
    background: #27ae60;
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
}
button.secondary {
    background: #2980b9;
    margin-top: 10px;
}
.message.success {
    color: green;
    font-weight: bold;
}
.message.error {
    color: red;
    font-weight: bold;
}
</style>
</head>

<body>

<header>
    <h2>Schedule Waste Pickup</h2>
    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="../auth/logout.php">Logout</a>
    </nav>
</header>

<div class="container">
    <h3>Hello, <?= htmlspecialchars($_SESSION['user']['name']) ?></h3>

    <?php if ($message): ?>
        <p class="message <?= $message_type ?>"><?= $message ?></p>
    <?php endif; ?>

    <form method="POST" autocomplete="off" onsubmit="return validatePickupForm();">
        <input type="hidden" name="action" value="schedule_pickup">

        <label>Pickup Date</label>
        <input type="date" name="pickup_date" required min="<?= date('Y-m-d') ?>">

        <label>Select Pickup Location (click on the map)</label>

        <div id="map"></div>

        <input type="hidden" name="latitude" id="latitude">
        <input type="hidden" name="longitude" id="longitude">

        <button type="submit">Schedule Pickup</button>
    </form>

    <hr>

    <form action="../order_trashbags.php" method="get">
        <button type="submit" class="secondary">Request Trash Bags</button>
    </form>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
const map = L.map('map').setView(
    [<?= $area['center_lat'] ?>, <?= $area['center_lng'] ?>],
    12
);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19
}).addTo(map);

let marker = null;

const bounds = [
    [<?= $area['lat_min'] ?>, <?= $area['lng_min'] ?>],
    [<?= $area['lat_max'] ?>, <?= $area['lng_max'] ?>]
];

L.rectangle(bounds, {
    color: "#27ae60",
    fillOpacity: 0.2
}).addTo(map);

map.on('click', e => placeMarker(e.latlng.lat, e.latlng.lng));

function placeMarker(lat, lng) {
    if (
        lat < <?= $area['lat_min'] ?> || lat > <?= $area['lat_max'] ?> ||
        lng < <?= $area['lng_min'] ?> || lng > <?= $area['lng_max'] ?>
    ) {
        alert("Location must be within Nairobi.");
        return;
    }

    if (marker) map.removeLayer(marker);
    marker = L.marker([lat, lng]).addTo(map);

    latitude.value = lat;
    longitude.value = lng;
}

function validatePickupForm() {
    if (!document.querySelector('[name="pickup_date"]').value) {
        alert("Select pickup date.");
        return false;
    }
    if (!latitude.value || !longitude.value) {
        alert("Select pickup location on the map.");
        return false;
    }
    return true;
}
</script>

</body>
</html>
