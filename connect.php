
<?php
//  $servername = "localhost";
//  $username = "root";
//  $password = "";
//  $dbname = "e-commerce";

  // Create connection
//  $conn = new mysqli($servername, $username, $password, $dbname);

  // Check connection
//  if ($conn->connect_error) {
//    die("Connection failed: " . $conn->connect_error);
//  }

$servername = "YOUR_CLOUD_HOST";
$username   = "YOUR_CLOUD_USERNAME";
$password   = "YOUR_CLOUD_PASSWORD";
$dbname     = "YOUR_CLOUD_DB_NAME";
$port       = 3307; 

$conn = new mysqli($servername, $username, $password, $dbname, $port);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
