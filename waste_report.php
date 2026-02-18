<?php
include "../config/db.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Admin access only
if (!isset($_SESSION['user']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

// Fetch waste type filter
$waste_type = isset($_GET['waste_type']) ? $_GET['waste_type'] : '';
$filter_sql = '';
if($waste_type && in_array($waste_type, ['Household','Organic','Plastic','Mixed'])) {
    $filter_sql = "WHERE pickups.waste_type='$waste_type'";
}

// Fetch pickups joined with resident names
$sql = "SELECT pickups.*, resident.name AS resident_name 
        FROM pickups 
        LEFT JOIN resident ON pickups.user_id = resident.id
        $filter_sql 
        ORDER BY pickup_date DESC";

$result = $conn->query($sql);

// Generate CSV if requested
if(isset($_GET['export']) && $_GET['export'] == 'csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="waste_report.csv"');

    $output = fopen('php://output', 'w');
    fputcsv($output, ['Resident', 'Pickup Date', 'Waste Type', 'Status', 'Latitude', 'Longitude']);
    while($row = $result->fetch_assoc()) {
        fputcsv($output, [$row['resident_name'], $row['pickup_date'], $row['waste_type'], $row['status'], $row['latitude'], $row['longitude']]);
    }
    fclose($output);
    exit;
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Waste Reports - EcoTrack</title>
    <style>
        body { font-family: Arial, sans-serif; margin:0; background:#f4f4f4; }
        header { background-color:#27ae60; color:white; padding:20px; display:flex; justify-content:space-between; align-items:center; }
        nav a { color:white; text-decoration:none; margin-left:15px; font-weight:bold; }
        nav a:hover { text-decoration:underline; }
        .container { max-width:1000px; margin:40px auto; background:white; padding:30px; border-radius:12px; box-shadow:0 5px 15px rgba(0,0,0,0.2);}
        h2 { color:#2c3e50; }
        select, button { padding:10px; margin-right:10px; border-radius:6px; border:1px solid #ccc; }
        table { width:100%; border-collapse:collapse; margin-top:20px; }
        th, td { padding:12px; border:1px solid #ccc; text-align:center; }
        th { background-color:#27ae60; color:white; }
        .btn { background-color:#27ae60; color:white; border:none; padding:10px 20px; border-radius:8px; cursor:pointer; }
        .btn:hover { background-color:#2ecc71; }
    </style>
</head>
<body>

<header>
    <h1>Waste Reports</h1>
    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="../auth/logout.php">Logout</a>
    </nav>
</header>

<div class="container">
    <h2>Generate Waste Report</h2>

    <form method="GET">
        <label>Filter by Waste Type:</label>
        <select name="waste_type">
            <option value="">All</option>
            <option value="Household" <?php if($waste_type=='Household') echo 'selected'; ?>>Household</option>
            <option value="Organic" <?php if($waste_type=='Organic') echo 'selected'; ?>>Organic</option>
            <option value="Plastic" <?php if($waste_type=='Plastic') echo 'selected'; ?>>Plastic</option>
            <option value="Mixed" <?php if($waste_type=='Mixed') echo 'selected'; ?>>Mixed</option>
        </select>

        <button type="submit" class="btn">Filter</button>
        <?php if($result && $result->num_rows > 0): ?>
            <a href="?<?php echo http_build_query(['waste_type'=>$waste_type,'export'=>'csv']); ?>" class="btn">Export CSV</a>
        <?php endif; ?>
    </form>

    <table>
        <thead>
            <tr>
                <th>Resident</th>
                <th>Pickup Date</th>
                <th>Waste Type</th>
                <th>Status</th>
                <th>Latitude</th>
                <th>Longitude</th>
            </tr>
        </thead>
        <tbody>
        <?php if($result && $result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['resident_name']); ?></td>
                    <td><?php echo $row['pickup_date']; ?></td>
                    <td><?php echo $row['waste_type']; ?></td>
                    <td><?php echo ucfirst($row['status']); ?></td>
                    <td><?php echo $row['latitude']; ?></td>
                    <td><?php echo $row['longitude']; ?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="6">No pickups found for this category.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>
