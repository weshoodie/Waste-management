<?php
include "../config/db.php";
session_start();

if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Reports - EcoTrack</title>
<style>
body { font-family: Arial; background:#f4f4f4; margin:0; }
header { background:#27ae60; color:white; padding:20px; }
.container { max-width:1000px; margin:40px auto; text-align:center; }
.btn {
    display:block;
    padding:20px;
    margin:15px auto;
    width:60%;
    background:#27ae60;
    color:white;
    text-decoration:none;
    font-size:18px;
    border-radius:10px;
}
.btn:hover { background:#2ecc71; }
</style>
</head>
<body>

<header>
<h2>Reports Dashboard</h2>
</header>

<div class="container">
<a class="btn" href="report_vehicles.php">Vehicles Report</a>
<a class="btn" href="report_vehicle_assignments.php">Vehicle Assignments Report</a>
<a class="btn" href="report_payment.php">Payments Report</a>
<a class="btn" href="dashboard.php" style="background:#555;">⬅ Back to Dashboard</a>
</div>

</body>
</html>
