<?php
// 1. VARIABLES: Used to store database connection details
$server_name = "localhost"; // Default XAMPP server name
$username = "root";         // Default XAMPP MySQL username
$password = "";             // Default XAMPP MySQL password is empty
$db_name = "student";       // Your database name from phpMyAdmin

// 2. FUNCTION: mysqli_connect() opens a connection to the MySQL server
$conn = mysqli_connect($server_name, $username, $password, $db_name);

// 3. CONDITIONAL CHECK: Verify if the connection succeeded or failed
if (!$conn) {
    // die() stops the script immediately and prints the error message
    die("Connection Failed: " . mysqli_connect_error());
}
?>