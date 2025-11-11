<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | User Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
    <style>
        body {
            background-color: #f4f6f9;
            font-family: 'Poppins', sans-serif;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: 240px;
            background: linear-gradient(180deg, #4e73df, #224abe);
            color: white;
            padding: 20px;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
        }

        .sidebar h3 {
            font-weight: 700;
            text-align: center;
            margin-bottom: 2rem;
        }

        .sidebar a {
            display: block;
            color: #e4e4e4;
            text-decoration: none;
            padding: 10px 15px;
            margin: 5px 0;
            border-radius: 8px;
            transition: 0.3s;
        }

        .sidebar a:hover {
            background: rgba(255, 255, 255, 0.15);
            color: #fff;
        }

        .main-content {
            margin-left: 240px;
            padding: 40px;
        }

        .welcome-card {
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
            text-align: center;
            animation: fadeIn 0.7s ease-in-out;
        }

        .welcome-card img {
            width: 100px;
            margin-bottom: 20px;
        }

        .btn-logout {
            background-color: #e74a3b;
            border: none;
            transition: 0.3s;
        }

        .btn-logout:hover {
            background-color: #c0392b;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h3>User Portal</h3>
    <p class="text-center mb-4">👋 Hello, <b><?php echo htmlspecialchars($_SESSION['username']); ?></b></p>
    <a href="#">🏠 Dashboard</a>
    <a href="#">👤 Profile</a>
    <a href="#">⚙️ Settings</a>
    <a href="logout.php" class="btn btn-danger w-100 mt-3">Logout</a>
</div>

<div class="main-content">
    <div class="welcome-card mx-auto" style="max-width: 600px;">
        <img src="https://cdn-icons-png.flaticon.com/512/5087/5087579.png" alt="User Icon">
        <h2>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
        <p class="text-muted mt-2">
            You’ve successfully logged in to your account.  
            This is your personalized dashboard — you can add widgets, profile info, or stats here.
        </p>
        <div class="mt-4">
            <a href="#" class="btn btn-primary me-2">View Profile</a>
            <a href="#" class="btn btn-outline-primary">Account Settings</a>
        </div>
    </div>

    <div class="mt-5 text-center text-muted">
        <small>© <?php echo date('Y'); ?> User Portal | All rights reserved</small>
    </div>
</div>

</body>
</html>
