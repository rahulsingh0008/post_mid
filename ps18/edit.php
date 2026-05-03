<?php
include "db_connect.php";

$msg = "";

if (isset($_POST['update'])) {
  $id = $_POST['id'];
  $newName = $_POST['name'];

  mysqli_query($conn, "UPDATE results SET student_name='$newName' WHERE id=$id");

  $msg = "Updated";
}
?>

<!DOCTYPE html>
<html>
<body>
<h2>Edit Name</h2>

<form method="post">
  <input type="number" name="id" placeholder="ID"><br>
  <input type="text" name="name" placeholder="New Name"><br><br>

  <input type="submit" name="update" value="Update">
</form>

<p><?php echo $msg; ?></p>

<form action="index.php"><button>Back</button></form>
</body>
</html>