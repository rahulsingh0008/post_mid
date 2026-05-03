<?php include "db_connect.php"; ?>

<!DOCTYPE html>
<html>
<head>
<title>Student Marks App</title>
<style>
body { font-family: Tahoma; text-align: center; background:#eef3f8; }
.box { margin-top: 40px; }
button { padding:10px 15px; margin:10px; }
</style>
</head>

<body>
<h2>Student Marks System</h2>

<div class="box">
  <form action="add.php"><button>Add Record</button></form>
  <form action="list.php"><button>View Records</button></form>
  <form action="edit.php"><button>Update Record</button></form>
  <form action="remove.php"><button>Delete Record</button></form>
</div>

</body>
</html>