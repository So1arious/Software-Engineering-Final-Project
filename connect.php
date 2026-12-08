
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

$servername = "sql5.freesqldatabase.com";
$username   = "sql5842242";
$password   = "TwMqejK23h";
$dbname     = "sql5842242";
$port       = 3306; 

$conn = new mysqli($servername, $username, $password, $dbname, $port);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
