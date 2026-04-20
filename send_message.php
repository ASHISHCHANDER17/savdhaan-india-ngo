<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Form se data receive karna
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $message = htmlspecialchars($_POST['message']);

    // Database connection
    $conn = mysqli_connect("localhost", "root", "", "my_project");

    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    // SMART TRICK: Agar 'messages' naam ki table nahi hai, toh automatic bana do
    $table_sql = "CREATE TABLE IF NOT EXISTS messages (
        id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL,
        message TEXT NOT NULL,
        reg_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    mysqli_query($conn, $table_sql);

    // Data ko table mein Insert karna
    $sql = "INSERT INTO messages (name, email, message) VALUES ('$name', '$email', '$message')";

    if (mysqli_query($conn, $sql)) {
        echo "<div style='font-family: Arial, sans-serif; text-align: center; margin-top: 100px;'>";
        echo "<h1 style='color: #28a745;'>Message Sent Successfully! ✅</h1>";
        echo "<p style='font-size: 18px; color: #555;'>Thank you, <strong>$name</strong>. Your message has been saved in our database. We will get back to you soon.</p>";
        echo "<a href='contact.html' style='display: inline-block; margin-top: 20px; padding: 10px 20px; background-color: #007bff; color: white; text-decoration: none; border-radius: 5px; font-weight: bold;'>Go Back</a>";
        echo "</div>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }

    mysqli_close($conn);

} else {
    echo "Access Denied.";
}
?>