<?php
$server = "localhost";
$user = "root";
$pass = "";
$dbname = "marks_app";

$conn = mysqli_connect($server, $user, $pass);

mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS $dbname");

$conn = mysqli_connect($server, $user, $pass, $dbname);

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS results (
  id INT AUTO_INCREMENT PRIMARY KEY,
  roll INT,
  student_name VARCHAR(60),
  m1 INT,
  m2 INT,
  m3 INT,
  m4 INT
)");
?>