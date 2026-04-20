<?php
// Session start karna zaroori hai
session_start();

// Security Check: Agar user ne login nahi kiya hai (session khali hai), 
// toh usko wapas login page par bhej do
if (!isset($_SESSION['user_name'])) {
    header("Location: login.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .dashboard-container {
            background-color: #fff;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            text-align: center;
            width: 100%;
            max-width: 500px;
        }
        .logout-btn {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #dc3545; /* Red color for logout */
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
        }
        .logout-btn:hover {
            background-color: #c82333;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <h2>Welcome, <?php echo $_SESSION['user_name']; ?>! 🎉</h2>
        <p>Aap successfully apne secure dashboard mein aa gaye hain.</p>
        
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>
</body>
</html>