<!-- Problem statement:17 
File Uploading Using PHP (To Understand File Uploading in PHP): Create PHP To upload the user input file and using 
constraints file type, file size.  -->

<?php
$message = "";

if (!empty($_FILES['upload_file'])) {

  $fileData = $_FILES['upload_file'];
  $errorCode = $fileData['error'];

  $errors = [
    0 => "Upload OK",
    1 => "Exceeded server limit",
    2 => "Exceeded form limit",
    3 => "Incomplete upload",
    4 => "No file selected"
  ];

  if ($errorCode !== 0) {
    $message = "<p class='fail'>" . $errors[$errorCode] . "</p>";
  } else {

    $dir = "uploads/";

    if (!file_exists($dir)) {
      mkdir($dir, 0777, true);
    }

    $originalName = $fileData['name'];
    $tempPath = $fileData['tmp_name'];
    $fileSize = $fileData['size'];

    $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

    $valid = ['jpg', 'png', 'pdf'];

    if (!in_array($ext, $valid)) {
      $message = "<p class='fail'>Only JPG, PNG, PDF allowed</p>";
    }
    elseif ($fileSize > 2 * 1024 * 1024) {
      $message = "<p class='fail'>Max size is 2MB</p>";
    }
    else {
      $newFile = "upload_" . time() . "." . $ext;

      if (move_uploaded_file($tempPath, $dir . $newFile)) {
        $message = "<p class='ok'>Saved as: $newFile</p>";
      } else {
        $message = "<p class='fail'>Upload failed</p>";
      }
    }
  }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Upload Center</title>
<style>
body {
  font-family: Tahoma;
  background: #eef2f3;
  text-align: center;
  margin-top: 80px;
}

.box {
  width: 340px;
  margin: auto;
  background: #fff;
  padding: 25px;
  border-radius: 10px;
}

.ok { color: green; }
.fail { color: red; }
</style>
</head>

<body>
<div class="box">
  <h2>Select File</h2>

  <form method="post" enctype="multipart/form-data">
    <input type="file" name="upload_file" required><br><br>
    <input type="submit" value="Send File">
  </form>

  <?php echo $message; ?>
</div>
</body>
</html>