<?php
$servername   = "localhost";
$database = "mysqltest";
$username = "npc";
$password = "npc1946!";

// Create connection
$conn = new mysqli($servername, $username, $password, $database);
// Check connection
if ($conn->connect_error) {
   die("Connection failed: " . $conn->connect_error);
}
  echo "Connected successfully";
?>
