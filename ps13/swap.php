<!-- <!DOCTYPE html>
<html>
<body> -->

<form method="post">
    Enter first number: <input type="number" name="a"><br><br>
    Enter second number: <input type="number" name="b"><br><br>
    <!-- <input type="submit" value="Swap"> -->
    <button type="submit">Click</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $a = $_POST['a'];
    $b = $_POST['b'];

    echo "Before swapping: a = $a, b = $b<br>";

    // Swap
    $temp = $a;
    $a = $b;
    $b = $temp;

    echo "After swapping: a = $a, b = $b";
}
?>

<!-- </body>
</html> -->