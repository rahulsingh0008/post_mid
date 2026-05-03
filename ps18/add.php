<!-- Problem statement:18 
 
PHP with MySQL: Write a PHP program to connect to a database and retrieve data from a table and show the details in 
a neat format, a simple application to Enter data into database. Develop a simple application to Update, Delete table 
data from database.  -->

<?php
include "db_connect.php";

$msg = "";

if (isset($_POST['save'])) {
  $r = $_POST['roll'];
  $n = $_POST['name'];
  $a = $_POST['m1'];
  $b = $_POST['m2'];
  $c = $_POST['m3'];
  $d = $_POST['m4'];

  mysqli_query($conn, "INSERT INTO results (roll, student_name, m1, m2, m3, m4)
  VALUES ('$r','$n','$a','$b','$c','$d')");

  $msg = "Record saved";
}
?>

<!DOCTYPE html>
<html>
<body>
<h2>Add Marks</h2>

<form method="post">
  <input type="number" name="roll" placeholder="Roll"><br>
  <input type="text" name="name" placeholder="Name"><br>
  <input type="number" name="m1" placeholder="M1"><br>
  <input type="number" name="m2" placeholder="M2"><br>
  <input type="number" name="m3" placeholder="M3"><br>
  <input type="number" name="m4" placeholder="M4"><br><br>

  <input type="submit" name="save" value="Insert">
</form>

<p><?php echo $msg; ?></p>

<form action="index.php"><button>Back</button></form>
</body>
</html>