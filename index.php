<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>EcoTrack - Waste Management System</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Roboto', Arial, sans-serif;
            background: url('images/background.jpg') no-repeat center center fixed;
            background-size: cover;
            color: #333;
        }

        header {
            background-color: rgba(39, 174, 96, 0.95);
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 40px;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        header h1 { font-size: 24px; font-weight: 700; }

        nav a {
            color: white;
            text-decoration: none;
            margin-left: 25px;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        nav a:hover { text-decoration: underline; opacity: 0.9; }

        .hero {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: calc(100vh - 100px);
            padding: 40px 20px;
        }

        .hero-content {
            background-color: rgba(255, 255, 255, 0.9);
            padding: 40px 30px;
            border-radius: 15px;
            text-align: center;
            max-width: 600px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.25);
        }

        .hero img {
            width: 100px;
            margin-bottom: 20px;
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .hero h2 {
            font-size: 32px;
            color: #2c3e50;
            margin-bottom: 15px;
            font-weight: 700;
        }

        .hero p {
            font-size: 18px;
            color: #2c3e50;
            margin-bottom: 30px;
            line-height: 1.6;
        }

        .btn {
            display: inline-block;
            padding: 14px 30px;
            margin: 8px;
            border-radius: 50px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            color: #fff;
            background-color: #27ae60;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .btn:hover {
            background-color: #2ecc71;
            transform: translateY(-3px);
        }

        footer {
            background-color: rgba(39, 174, 96, 0.95);
            color: white;
            padding: 40px 20px;
            text-align: center;
        }

        footer h3 {
            font-size: 20px;
            margin-bottom: 15px;
        }

        .contact-icons {
            display: flex;
            justify-content: center;
            gap: 25px;
            flex-wrap: wrap;
            margin-bottom: 15px;
        }

        .contact-icons a {
            display: flex;
            align-items: center;
            gap: 8px;
            color: white;
            font-weight: 500;
            font-size: 16px;
            transition: transform 0.2s ease, opacity 0.2s ease;
        }

        .contact-icons a:hover {
            transform: scale(1.05);
            opacity: 0.9;
            text-decoration: underline;
        }

        .contact-icons img {
            width: 24px;
            height: 24px;
        }

        @media (max-width: 600px) {
            .hero h2 { font-size: 26px; }
            .hero p { font-size: 16px; }
            header { flex-direction: column; gap: 15px; }
        }
    </style>
</head>
<body>

<header>
    <h1>EcoTrack</h1>
    <nav>
        <a href="index.php">Home</a>
        <a href="auth/login.php">Login</a>
        <a href="auth/register.php">Register</a>
    </nav>
</header>

<section class="hero">
    <div class="hero-content">
        <img src="images/trash.png" alt="Trash Icon">
        <h2>Smart Waste Management</h2>
        <p>
            EcoTrack helps residents schedule waste pickups and allows admins to track and manage collections efficiently.
            Make your community cleaner, smarter, and more sustainable with EcoTrack.
        </p>
        <a href="auth/login.php" class="btn">Login</a>
        <a href="auth/register.php" class="btn">Register</a>
    </div>
</section>

<footer>
    <h3>Contact Us</h3>
    <div class="contact-icons">
        <!-- Correct Gmail link -->
        <a href="https://mail.google.com/mail/?view=cm&fs=1&to=maina.antony54@gmail.com&su=EcoTrack%20Inquiry" target="_blank">
            <img src="images/email.png" alt="Email"> ecotrack@gmail.com
        </a>

        <a href="tel:+254705275269">
            <img src="images/phone.png" alt="Phone"> +254 705275269
        </a>

        <a href="https://wa.me/254705275269?text=Hello%20EcoTrack" target="_blank">
            <img src="images/whatsapp.jpg" alt="WhatsApp"> WhatsApp Chat
        </a>
    </div>
    <p style="margin-top:15px; font-size:14px;">© 2026 EcoTrack Waste Management System</p>
</footer>

</body>
</html>
