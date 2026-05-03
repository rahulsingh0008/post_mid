<?php
if (isset($_POST['name'])) {
    $name = $_POST['name'];
    echo "Welcome to PHP, " . htmlspecialchars($name);
}
?>

<form method="post">
    Enter your name:
    <input type="text" name="name" required>
    <button type="submit">Submit</button>
</form>