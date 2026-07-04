<?php
// $host = "sql100.infinityfree.com";   // XAMPP default host
// $user = "if0_40068089";        // XAMPP default username
// $pass = "kqpOk69CXN";            // XAMPP default password (leave empty)
// $db   = "if0_40068089_irrors";  // your database name

$host = "localhost";   // XAMPP default host
$user = "root";        // XAMPP default username
$pass = "";            // XAMPP default password (leave empty)
$db   = "irrorsdb";  // your database name





$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>
