<?php
session_start(); 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Form se data receive karna
    $email = htmlspecialchars($_POST['email']);
    $entered_password = $_POST['password'];

    // Database connection
    $conn = mysqli_connect("localhost", "root", "", "my_project");

    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    // Email check karna
    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        
        $row = mysqli_fetch_assoc($result);
        
        // Password verify karna
        if (password_verify($entered_password, $row['password'])) {
            
            // Login Successful -> Session mein naam save karein
            $_SESSION['user_name'] = $row['fullname'];
            
            // User ko dashboard.php par redirect karein
            header("Location: dashboard.php");
            exit(); 
            
        } else {
            // Password galat hone par
            echo "<h2>Login Failed ❌</h2>";
            echo "<p>Aapne galat password dala hai. Kripya dobara try karein.</p>";
        }

    } else {
        // Email na milne par
        echo "<h2>Account Not Found ❌</h2>";
        echo "<p>Yeh email id registered nahi hai. Pehle account banayein.</p>";
    }

    mysqli_close($conn);

} else {
    echo "Access Denied. Kripya login form submit karein.";
}
?>