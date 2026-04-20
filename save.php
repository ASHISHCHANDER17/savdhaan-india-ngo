<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $fullname = htmlspecialchars($_POST['fullname']);
    $email = htmlspecialchars($_POST['email']);
    
    // YEH LINE PASSWORD KO SECURE (HASH) KARTI HAI
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); 

    $conn = mysqli_connect("localhost", "root", "", "my_project");

    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    $sql = "INSERT INTO users (fullname, email, password) VALUES ('$fullname', '$email', '$password')";

    if (mysqli_query($conn, $sql)) {
        echo "<h2>Registration Successful! 🎉</h2>";
        echo "<p>Ab database check karein, password encrypt ho chuka hoga.</p>";
        echo "<a href='login.html'>Ab yahan click karke Login karein</a>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }

    mysqli_close($conn);

} else {
    echo "Access Denied.";
}
?>