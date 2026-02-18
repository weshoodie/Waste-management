<?php
include "../config/db.php";


// If already logged in, redirect
if (isset($_SESSION['collector'])) {
    header("Location: dashboard.php");
    exit;
}

$message = '';

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Fetch collector
    $stmt = $conn->prepare("SELECT * FROM drivers WHERE email=? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows === 1) {
        $driver = $res->fetch_assoc();

        // Verify password (hashed)
        if (password_verify($password, $driver['password'])) {
            $_SESSION['collector'] = [
                'id' => $driver['id'],
                'name' => $driver['name']
            ];
            header("Location: dashboard.php");
            exit;
        } else {
            $message = "Invalid password.";
        }
    } else {
        $message = "Email not found.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Collector Login - EcoTrack</title>
<style>
body { font-family: Arial; background: #f0f0f0; }
.container { max-width: 400px; margin: 100px auto; background: #fff; padding: 30px; border-radius: 10px; }
input { width: 100%; padding: 10px; margin: 10px 0; border-radius: 6px; border: 1px solid #ccc; }
button { padding: 12px; width: 100%; background: #27ae60; color: #fff; border: none; border-radius: 6px; cursor: pointer; }
.message { color: red; font-weight: bold; }
</style>
</head>
<body>
<div class="container">
<h2>Collector Login</h2>
<?php if($message) echo "<p class='message'>$message</p>"; ?>
<form method="POST">
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<button type="submit" name="login">Login</button>
</form>
</div>
</body>
</html>
