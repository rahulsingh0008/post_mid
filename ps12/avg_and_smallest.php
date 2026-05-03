<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $a = $_POST["a"];
    $b = $_POST["b"];
    $c = $_POST["c"];

    $avg = ($a + $b + $c) / 3;

    $smallest = $a;
    if ($b < $smallest) $smallest = $b;
    if ($c < $smallest) $smallest = $c;
}
?>

<form method="post">
    A: <input type="number" name="a" required><br>
    B: <input type="number" name="b" required><br>
    C: <input type="number" name="c" required><br>
    <button type="submit">Calculate</button>
</form>

<?php
if (isset($avg)) {
    echo "Average: $avg <br>";
    echo "Smallest: $smallest";
}
?>