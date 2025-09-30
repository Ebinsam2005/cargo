<?php
// 1. Database connection settings
$servername = "localhost";
$username   = "root";
$password   = "";   // leave empty for XAMPP default
$database   = "cargo-booking-system";

// 2. Create connection
$connect = mysqli_connect($servername, $username, $password, $database);

// 3. Check connection
if (!$connect) {
    die("❌ Connection failed: " . mysqli_connect_error());
} else {
    // echo "✅ Connected successfully"; // Uncomment to test
}
?>
