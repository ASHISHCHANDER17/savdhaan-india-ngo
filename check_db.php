<?php
$conn = mysqli_connect("localhost", "root", "", "my_project");

if (!$conn) {
    die("Connection failed!");
}

$result = mysqli_query($conn, "SELECT * FROM users");

echo "<h2 style='font-family: Arial;'>Database ka X-Ray Report</h2>";
echo "<table border='1' cellpadding='10' style='font-family: Arial; border-collapse: collapse;'>";
echo "<tr style='background-color: #f2f2f2;'><th>ID</th><th>Name</th><th>Email</th><th>Password (Database mein kaisa hai?)</th></tr>";

while($row = mysqli_fetch_assoc($result)) {
    echo "<tr>";
    echo "<td>" . $row['id'] . "</td>";
    echo "<td>" . $row['fullname'] . "</td>";
    echo "<td>" . $row['email'] . "</td>";
    // Highlight karne ke liye color add kiya hai
    echo "<td style='color: blue; font-weight: bold;'>" . $row['password'] . "</td>"; 
    echo "</tr>";
}
echo "</table>";
?>