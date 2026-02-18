<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "../config/db.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* Resident access only */
if (!isset($_SESSION['user']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'resident') {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user']['id'];

/* Fetch pickups */
$pickup_result = $conn->query(
    "SELECT * FROM pickups WHERE user_id='$user_id' ORDER BY pickup_date DESC"
);

/* Count pickups by waste type (SAFE) */
$types = [
    'Household' => 0,
    'Organic'   => 0,
    'Plastic'   => 0,
    'Mixed'     => 0
];

$pickups = [];

if ($pickup_result) {
    while ($row = $pickup_result->fetch_assoc()) {

        // SAFE waste type fallback
        $wasteType = $row['waste_type'] ?? 'Mixed';

        if (!isset($types[$wasteType])) {
            $wasteType = 'Mixed';
        }

        $types[$wasteType]++;
        $row['waste_type'] = $wasteType;

        $pickups[] = $row;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Resident Dashboard - EcoTrack</title>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Leaflet -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: url('../images/background.jpg') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        header {
            background-color: rgba(39, 174, 96, 0.9);
            color: white;
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        nav a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
            font-weight: bold;
        }
        .container {
            background-color: rgba(255, 255, 255, 0.95);
            padding: 40px;
            border-radius: 12px;
            max-width: 1000px;
            margin: 50px auto;
            text-align: center;
            flex: 1;
        }
        .cards {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            justify-content: center;
            margin-bottom: 40px;
        }
        .card {
            background-color: #27ae60;
            color: white;
            padding: 25px;
            border-radius: 12px;
            width: 220px;
            cursor: pointer;
        }
        .chart-container {
            width: 400px;
            margin: 0 auto 40px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 40px;
        }
        th, td {
            padding: 10px;
            border: 1px solid #ccc;
        }
        th {
            background-color: #27ae60;
            color: white;
        }
        .mini-map {
            height: 150px;
            width: 200px;
            margin: 0 auto;
        }
        a.btn {
            display: inline-block;
            padding: 12px 25px;
            background-color: #27ae60;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
        }
        footer {
            background-color: rgba(39, 174, 96, 0.95);
            color: white;
            padding: 20px;
            text-align: center;
        }
    </style>
</head>

<body>

<header>
    <h1>Resident Dashboard</h1>
    <nav>
        <a href="schedule_pickup.php">Schedule Pickup</a>
        <a href="../auth/logout.php">Logout</a>
    </nav>
</header>

<div class="container">
    <h2>Welcome, <?= htmlspecialchars($_SESSION['user']['name']) ?>!</h2>

    <div class="cards">
        <div class="card" onclick="document.getElementById('pickupTable').scrollIntoView({behavior:'smooth'})">
            <h3>Your Pickups</h3>
        </div>
        <div class="card" onclick="document.getElementById('wasteChart').scrollIntoView({behavior:'smooth'})">
            <h3>Waste Overview</h3>
        </div>
        <div class="card" onclick="window.location='schedule_pickup.php'">
            <h3>Schedule Pickup</h3>
        </div>
    </div>

    <div class="chart-container">
        <canvas id="wasteChart"></canvas>
    </div>

    <table id="pickupTable">
        <thead>
            <tr>
                <th>Date</th>
                <th>Waste Type</th>
                <th>Status</th>
                <th>Location</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($pickups as $row): ?>
            <tr>
                <td><?= htmlspecialchars($row['pickup_date']) ?></td>
                <td><?= htmlspecialchars($row['waste_type']) ?></td>
                <td><?= htmlspecialchars(ucfirst($row['status'])) ?></td>
                <td>
                    <div id="map<?= $row['id'] ?>" class="mini-map"></div>
                    <script>
                        const map<?= $row['id'] ?> = L.map('map<?= $row['id'] ?>', {scrollWheelZoom:false})
                            .setView([<?= $row['latitude'] ?>, <?= $row['longitude'] ?>], 15);
                        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png')
                            .addTo(map<?= $row['id'] ?>);
                        L.marker([<?= $row['latitude'] ?>, <?= $row['longitude'] ?>])
                            .addTo(map<?= $row['id'] ?>);
                    </script>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <a class="btn" href="schedule_pickup.php">Schedule New Pickup</a>
</div>

<footer>
    <p>© 2025 EcoTrack Waste Management System</p>
</footer>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
const ctx = document.getElementById('wasteChart');
new Chart(ctx, {
    type: 'pie',
    data: {
        labels: ['Household','Organic','Plastic','Mixed'],
        datasets: [{
            data: <?= json_encode(array_values($types)) ?>,
            backgroundColor: ['#27ae60','#f1c40f','#3498db','#e74c3c']
        }]
    }
});
</script>

</body>
</html>
