<!-- Problem statement:19 
File Handling Using PHP: Write a pop program to Read from existing file.. Write a pho program to Write a file. 
A college stores daily student attendance records in a text file named attendance.txt. Each 
line contains: 
RollNo-Name-Status 
Example: 
101-Ram-Present 
102-Sita-Absent 
103-John-Present 
Write a PHP program to: 
> Read the contents of attendance.txt 
> Display all records in a proper format (table or line-by-line) 
> Count and display: 
  -Total students 
  -Number of Present and Absent students -->

<?php
$file = "Attendance-Record.txt";

/* SAVE DATA */
if (isset($_POST['add'])) {

  $id = $_POST['roll'];
  $student = $_POST['name'];
  $state = $_POST['status'];

  $line = "$id|$student|$state\n";

  file_put_contents($file, $line, FILE_APPEND);

  echo "<p style='color:green;'>Saved</p>";
}

/* READ FILE */
if (!file_exists($file)) {
  file_put_contents($file, "");
}

$data = file($file);

$total = 0;
$presentCount = 0;
$absentCount = 0;
?>

<!DOCTYPE html>
<html>
<head>
<title>Attendance Log</title>
<style>
body {
  font-family: Tahoma;
  text-align: center;
  background: #f4f6f8;
}

form {
  background: white;
  width: 300px;
  margin: auto;
  padding: 15px;
}

table {
  margin: auto;
  border-collapse: collapse;
  background: #fff;
}

td, th {
  border: 1px solid #000;
  padding: 6px;
}
</style>
</head>

<body>

<h2>Attendance Entry</h2>

<form method="POST">
  <input type="text" name="roll" placeholder="Roll No" required><br>
  <input type="text" name="name" placeholder="Name" required><br>

  <select name="status" required>
    <option value="">Choose</option>
    <option value="Present">Present</option>
    <option value="Absent">Absent</option>
  </select><br><br>

  <input type="submit" name="add" value="Save">
</form>

<br>

<table>
<tr>
  <th>Roll</th>
  <th>Name</th>
  <th>Status</th>
</tr>

<?php
foreach ($data as $row) {

  $row = trim($row);
  if ($row == "") continue;

  list($id, $student, $state) = explode("|", $row);

  echo "<tr>
          <td>$id</td>
          <td>$student</td>
          <td>$state</td>
        </tr>";

  $total++;

  if ($state == "Present") $presentCount++;
  if ($state == "Absent") $absentCount++;
}
?>
</table>

<br>

<?php
echo "Total: $total <br>";
echo "Present: $presentCount <br>";
echo "Absent: $absentCount <br>";
?>

</body>
</html>