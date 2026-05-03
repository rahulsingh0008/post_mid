<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $num = $_POST["num"];

    if ($num % 2 == 0) {
        $result = "Even";
    } else {
        $result = "Odd";
    }
}
?>

<form method="post">
    Enter number: <input type="number" name="num" required>
    <button type="submit">Check</button>
</form>

<?php if (isset($result)) echo $result; ?>