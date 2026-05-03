<?php
include "db_connect.php";

$msg = "";

if (isset($_POST['delete'])) {
  $id = $_POST['id'];

  mysqli_query($conn, "DELETE FROM results WHERE id=$id");

  $msg = "Deleted";
}
?>

<!DOCTYPE html>
<html>
<body>
<h2>Remove Record</h2>

<form method="post">
  <input type="number" name="id" placeholder="ID"><br><br>

  <input type="submit" name="delete" value="Delete">
</form>

<p><?php echo $msg; ?></p>

<form action="index.php"><button>Back</button></form>
</body>
</html>