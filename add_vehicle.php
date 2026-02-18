<?php
include "../config/db.php";

// Start session safely
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Only admin access
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

// Handle form submission
$message = '';
if (isset($_POST['add_vehicle'])) {
    $vehicle_number = trim($_POST['vehicle_number']);
    $driver_id = !empty($_POST['driver_id']) ? (int)$_POST['driver_id'] : null;
    $status = $_POST['status'] ?? 'active';
    $availability = $_POST['availability'] ?? 'available';

    if ($vehicle_number === '') {
        $message = "Vehicle number cannot be empty.";
    } else {
        $stmt = $conn->prepare("INSERT INTO vehicles (vehicle_number, driver_id, status, availability) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("siss", $vehicle_number, $driver_id, $status, $availability);
        if ($stmt->execute()) {
            $message = "Vehicle added successfully!";
        } else {
            $message = "Error adding vehicle: " . $conn->error;
        }
    }
}

// Fetch drivers (optional, if you have a drivers table)
$drivers = $conn->query("SELECT id, name FROM drivers ORDER BY name ASC");

?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Vehicle - EcoTrack</title>
    <style>
        body { font-family: Arial; background:#f0f0f0; margin:0; }
        header { background:#27ae60; color:white; padding:20px 40px; display:flex; justify-content:space-between; align-items:center; }
        nav a { color:white; text-decoration:none; margin-left:20px; font-weight:bold; }
        .container { background:#fff; max-width:600px; margin:50px auto; padding:30px; border-radius:12px; }
        input, select, button { padding:10px; width:100%; margin-bottom:15px; border-radius:8px; border:1px solid #ccc; }
        button { background:#27ae60; color:#fff; border:none; font-weight:bold; cursor:pointer; }
        .message { padding:10px; background:#f0f0f0; border-radius:8px; margin-bottom:15px; }
    </style>
</head>
<body>

<header>
    <h1>Add Vehicle - EcoTrack</h1>
    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="view_vehicles.php">View Vehicles</a>
        <a href="../auth/logout.php">Logout</a>
    </nav>
</header>

<div class="container">
    <?php if($message): ?>
        <div class="message"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="POST">
        <label>Vehicle Number</label>
        <input type="text" name="vehicle_number" placeholder="e.g. KAA 123A" required>

        <label>Assign Driver (Optional)</label>
        <select name="driver_id">
            <option value="">-- None --</option>
            <?php while($d = $drivers->fetch_assoc()): ?>
                <option value="<?= $d['id'] ?>"><?= htmlspecialchars($d['name']) ?></option>
            <?php endwhile; ?>
        </select>

        <label>Status</label>
        <select name="status">
            <option value="active" selected>Active</option>
            <option value="inactive">Inactive</option>
        </select>

        <label>Availability</label>
        <select name="availability">
            <option value="available" selected>Available</option>
            <option value="on_route">On Route</option>
        </select>

        <button type="submit" name="add_vehicle">Add Vehicle</button>
    </form>
</div>

</body>
</html>
