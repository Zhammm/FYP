<?php
$host = "localhost";      // XAMPP default
$user = "root";           // XAMPP default
$password = "";           // empty unless you set one
$database = "ibnudarulsalaam";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
