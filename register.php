<?php
include "../config/db.php";
session_start();

// ===== Admin Access Code =====
define('ADMIN_ACCESS_CODE', 'wes123'); 
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User Registration - EcoTrack</title>

<style>
body {
    font-family: Arial, sans-serif;
    margin: 0;
    background: url('../images/background.jpg') no-repeat center center fixed;
    background-size: cover;
}

header {
    background-color: rgba(39, 174, 96, 0.9);
    color: white;
    padding: 20px 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

header h1 { margin: 0; font-size: 24px; }
nav a { color: white; text-decoration: none; margin-left: 20px; font-weight: bold; }
nav a:hover { text-decoration: underline; }

.container {
    display: flex;
    flex-direction: column;
    justify-content: center;
    background-color: rgba(255, 255, 255, 0.88);
    padding: 40px;
    border-radius: 12px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    max-width: 500px;
    margin: 50px auto;
    text-align: center;
}

.container h2 { color: #2c3e50; margin-bottom: 10px; }
.container p { color: #555; margin-bottom: 20px; }

input, select {
    width: 100%;
    padding: 10px;
    margin: 10px 0;
    border-radius: 6px;
    border: 1px solid #ccc;
}

.btn {
    background-color: #27ae60;
    color: white;
    padding: 12px;
    border: none;
    border-radius: 8px;
    font-weight: bold;
    cursor: pointer;
    margin-top: 10px;
}

.btn:hover { background-color: #2ecc71; }

.success { color: green; font-weight: bold; margin-top: 15px; }
.error { color: red; font-weight: bold; margin-top: 15px; }
</style>
</head>

<body>

<header>
    <h1>EcoTrack</h1>
    <nav>
        <a href="../index.php">Home</a>
        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
    </nav>
</header>

<div class="container">
    <h2>User Registration</h2>
    <p>Create an account to start managing waste pickups.</p>

    <form method="POST">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="text" name="phone" placeholder="Phone Number" required>
        <input type="password" name="password" placeholder="Password" required>

        <select name="role" id="roleSelect" required>
            <option value="">Select Role</option>
            <option value="resident">Resident</option>
            <option value="admin">Admin (Waste Company)</option>
        </select>

        <!-- Admin Access Code (hidden by default) -->
        <input type="password" name="admin_code" id="admin_code" 
               placeholder="Admin Access Code" 
               style="display:none; margin-top:10px;">

        <button type="submit" name="register" class="btn">Register</button>
    </form>

    <?php
    if (isset($_POST['register'])) {

        $name     = $_POST['name'];
        $email    = $_POST['email'];
        $phone    = $_POST['phone'];
        $role     = $_POST['role'];
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

        // =============================
        // Role-based Registration Logic
        // =============================

        if ($role === 'resident') {

            $sql = "INSERT INTO resident (name, email, phone, password)
                    VALUES ('$name', '$email', '$phone', '$password')";

        } elseif ($role === 'admin') {

            // Verify admin access code
            $admin_code = $_POST['admin_code'] ?? '';
            if ($admin_code !== ADMIN_ACCESS_CODE) {
                echo "<div class='error'>Invalid Admin Access Code. Cannot register as admin.</div>";
                exit;
            }

            $sql = "INSERT INTO admin (name, email, phone, password)
                    VALUES ('$name', '$email', '$phone', '$password')";
        } else {
            echo "<div class='error'>Please select a valid role.</div>";
            exit;
        }

        // Execute query
        if ($conn->query($sql)) {
            echo "<div class='success'>
                    Registration successful. <a href='login.php'>Login here</a>
                  </div>";
        } else {
            echo "<div class='error'>
                    Error: Email might already exist.
                  </div>";
        }
    }
    ?>
</div>

<script>
// Show/hide admin code field
document.getElementById('roleSelect').addEventListener('change', function() {
    const adminInput = document.getElementById('admin_code');
    if (this.value === 'admin') {
        adminInput.style.display = 'block';
    } else {
        adminInput.style.display = 'none';
        adminInput.value = '';
    }
});
</script>

</body>
</html>
