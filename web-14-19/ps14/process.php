<!DOCTYPE html>
<html>
<head>
<title>Details Output</title>
<style>
body {
  font-family: Verdana;
  background-color: #dbe9ff;
}

.output-box {
  width: 550px;
  margin: 50px auto;
  background: #fff;
  padding: 20px;
  border-radius: 8px;
}

table {
  width: 100%;
  border-collapse: collapse;
}

td, th {
  padding: 8px;
  border-bottom: 1px solid #ccc;
}

.notice {
  margin-top: 15px;
  padding: 10px;
  background: #e6ffe6;
  border-left: 4px solid green;
}
</style>
</head>

<body>
<div class="output-box">
<h3>Submitted Data</h3>

<?php
if (
  isset($_POST['full_name']) &&
  isset($_POST['user_id']) &&
  isset($_POST['user_pass']) &&
  isset($_POST['user_age']) &&
  isset($_POST['dept'])
) {

  $fullName = $_POST['full_name'];
  $userId = $_POST['user_id'];
  $userPass = $_POST['user_pass'];
  $userAge = $_POST['user_age'];
  $department = $_POST['dept'];

  echo "<p>Type before change: $userAge (" . gettype($userAge) . ")</p>";

  settype($userAge, "integer");

  echo "<p>Type after change: $userAge (" . gettype($userAge) . ")</p>";

  if (isset($userAge)) {
    echo "<p>Age exists in memory.</p>";
  }

  echo "<table>
          <tr><th>Name</th><td>$fullName</td></tr>
          <tr><th>User ID</th><td>$userId</td></tr>
          <tr><th>Password</th><td>$userPass</td></tr>
          <tr><th>Age</th><td>$userAge</td></tr>
          <tr><th>Department</th><td>$department</td></tr>
        </table>";

  if ($userAge >= 18) {
    echo "<div class='notice'>Eligible (18+)</div>";
  } else {
    echo "<div class='notice'>Not eligible (below 18)</div>";
  }

  unset($userAge);

  if (!isset($userAge)) {
    echo "<p>Age variable removed.</p>";
  }
}
?>

</div>
</body>
</html>