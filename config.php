<?php
$server = "localhost"; 
$user = "root";        
$pass = "";            
$db   = "mydatalist";

$conn = new mysqli($server, $user, $pass, $db);

if ($conn->connect_error) {
    die("Error sa connection: " . $conn->connect_error);
}
?>
