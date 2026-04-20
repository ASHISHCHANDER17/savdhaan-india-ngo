<?php
session_start();

// Security: Sirf logged-in users (jaise aap) hi inbox dekh sakte hain
if (!isset($_SESSION['user_name'])) {
    header("Location: login.html");
    exit();
}

// Database connection
$conn = mysqli_connect("localhost", "root", "", "my_project");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Messages ko fetch karna (Naye messages upar aayenge)
$sql = "SELECT * FROM messages ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NGO Admin - Messages</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f8f9fa; padding: 20px; }
        .admin-container { max-width: 1000px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); }
        h2 { color: #2c3e50; border-bottom: 3px solid #ff9933; padding-bottom: 10px; margin-bottom: 30px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
        th { background-color: #2c3e50; color: white; }
        tr:hover { background-color: #f1f1f1; }
        .msg-text { background: #fdf2e9; padding: 10px; border-radius: 5px; color: #555; font-style: italic; border-left: 3px solid #ff9933; }
        .back-btn { display: inline-block; margin-top: 20px; padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px; font-weight: bold; }
    </style>
</head>
<body>

<div class="admin-container">
    <h2>📩 Savdhaan India - User Messages</h2>
    
    <p>Welcome back, <strong><?php echo $_SESSION['user_name']; ?></strong>! Yeh rahe aapki NGO ke messages:</p>

    <table>
        <tr>
            <th>ID</th>
            <th>Volunteer Name</th>
            <th>Email</th>
            <th>Message Details</th>
            <th>Date</th>
        </tr>

        <?php
        if (mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . $row['id'] . "</td>";
                echo "<td><strong>" . $row['name'] . "</strong></td>";
                echo "<td>" . $row['email'] . "</td>";
                echo "<td><div class='msg-text'>" . $row['message'] . "</div></td>";
                echo "<td>" . $row['reg_date'] . "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='5' style='text-align:center; color:red;'>Koi naya message nahi mila.</td></tr>";
        }
        mysqli_close($conn);
        ?>
    </table>

    <a href="dashboard.php" class="back-btn">← Back to Dashboard</a>
</div>

</body>
</html>