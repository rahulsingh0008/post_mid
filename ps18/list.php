<?php
include "db_connect.php";

$data = mysqli_query($conn, "SELECT * FROM results");
?>

<!DOCTYPE html>
<html>
<body>
<h2>All Records</h2>

<table border="1" cellpadding="6">
<tr>
  <th>ID</th><th>Roll</th><th>Name</th>
  <th>M1</th><th>M2</th><th>M3</th><th>M4</th>
  <th>Total</th><th>%</th>
</tr>

<?php
while ($row = mysqli_fetch_assoc($data)) {

  $sum = $row['m1'] + $row['m2'] + $row['m3'] + $row['m4'];
  $avg = $sum / 4;

  echo "<tr>
    <td>{$row['id']}</td>
    <td>{$row['roll']}</td>
    <td>{$row['student_name']}</td>
    <td>{$row['m1']}</td>
    <td>{$row['m2']}</td>
    <td>{$row['m3']}</td>
    <td>{$row['m4']}</td>
    <td>$sum</td>
    <td>$avg%</td>
  </tr>";
}
?>

</table>

<br>
<form action="index.php"><button>Back</button></form>
</body>
</html>