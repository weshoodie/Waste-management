<?php
include "../config/db.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Admin access only
if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$message = '';
$message_type = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (!$name || !$email || !$password || !$confirm_password) {
        $message = "All fields are required.";
        $message_type = "error";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email format.";
        $message_type = "error";
    } elseif ($password !== $confirm_password) {
        $message = "Passwords do not match.";
        $message_type = "error";
    } else {
        // Check if email already exists
        $stmt = $conn->prepare("SELECT id FROM drivers WHERE email=? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res->num_rows > 0) {
            $message = "A collector with this email already exists.";
            $message_type = "error";
        } else {
            // Hash the password
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // Insert collector
            $stmt = $conn->prepare("INSERT INTO drivers (name, email, password, status) VALUES (?, ?, ?, 'active')");
            $stmt->bind_param("sss", $name, $email, $hashedPassword);
            if ($stmt->execute()) {
                $message = "Collector account created successfully!";
                $message_type = "success";
            } else {
                $message = "Database error. Try again.";
                $message_type = "error";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Create Collector Account - Admin</title>
<style>
body { font-family: Arial; background: #f4f6f7; margin: 0; }
header { background: #27ae60; color: white; padding: 20px; display: flex; justify-content: space-between; }
header a { color: white; text-decoration: none; margin-left: 15px; font-weight: bold; }
.container { max-width: 500px; margin: 40px auto; background: white; padding: 30px; border-radius: 10px; }
input { width: 100%; padding: 10px; margin: 10px 0; border-radius: 6px; border: 1px solid #ccc; }
button { padding: 12px 20px; background: #27ae60; color: white; border: none; border-radius: 6px; cursor: pointer; }
.message.success { color: green; font-weight: bold; }
.message.error { color: red; font-weight: bold; }
</style>
</head>
<body>

<header>
    <h2>Admin - Create Collector</h2>
    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="../auth/logout.php">Logout</a>
    </nav>
</header>

<div class="container">
<?php if ($message): ?>
<p class="message <?= $message_type ?>"><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<form method="POST">
    <label>Full Name</label>
    <input type="text" name="name" required>

    <label>Email</label>
    <input type="email" name="email" required>

    <label>Password</label>
    <input type="password" name="password" required>

    <label>Confirm Password</label>
    <input type="password" name="confirm_password" required>

    <button type="submit">Create Collector</button>
</form>
</div>

</body>
</html>
