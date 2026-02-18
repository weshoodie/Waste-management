<?php
include "config/db.php";
session_start();

// Resident access only
if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'resident') {
    header("Location: auth/login.php");
    exit;
}

$user_id = $_SESSION['user']['id'];

$message = "";
$message_type = "";

// PROCESS ORDER
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $bag_size = $_POST['bag_size'] ?? '';
    $boxes = intval($_POST['boxes'] ?? 0);

    if (!in_array($bag_size, ['small', 'medium', 'large'])) {
        $message = "Please select a valid trash bag size.";
        $message_type = "error";
    } elseif ($boxes <= 0) {
        $message = "Enter a valid number of boxes.";
        $message_type = "error";
    } else {

        $stmt = $conn->prepare("
            INSERT INTO trash_bag_orders (user_id, bag_size, boxes, status)
            VALUES (?, ?, ?, 'pending')
        ");

        $stmt->bind_param("isi", $user_id, $bag_size, $boxes);

        if ($stmt->execute()) {
            $message = "✅ Trash bag box order submitted successfully.";
            $message_type = "success";
        } else {
            $message = "Database error. Please try again.";
            $message_type = "error";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Request Trash Bags</title>

<style>
body {
    font-family: Arial;
    background: #f4f6f7;
    margin: 0;
}
.container {
    max-width: 500px;
    margin: 50px auto;
    background: white;
    padding: 30px;
    border-radius: 10px;
}
select, input {
    width: 100%;
    padding: 10px;
    margin: 10px 0;
    border-radius: 6px;
    border: 1px solid #ccc;
}
button {
    padding: 12px 20px;
    background: #2980b9;
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
}
button:hover {
    background: #3498db;
}
.message.success { color: green; font-weight: bold; }
.message.error { color: red; font-weight: bold; }
a {
    color: #27ae60;
    text-decoration: none;
    display: block;
    margin-top: 15px;
}
</style>
</head>

<body>
<div class="container">
<h2>Request Trash Bag Boxes</h2>

<?php if ($message): ?>
<p class="message <?= $message_type ?>"><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<form method="POST" autocomplete="off">

    <label>Trash Bag Size (per box)</label>
    <select name="bag_size" required>
        <option value="">-- Select Size --</option>
        <option value="small">Small Bags (Box)</option>
        <option value="medium">Medium Bags (Box)</option>
        <option value="large">Large Bags (Box)</option>
    </select>

    <label>Number of Boxes</label>
    <input type="number" name="boxes" min="1" required>

    <button type="submit">Submit Request</button>
</form>

<a href="resident/schedule_pickup.php">⬅ Back to Schedule Pickup</a>
</div>
</body>
</html>
