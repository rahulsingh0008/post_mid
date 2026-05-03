<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $a = $_POST["a"];
    $b = $_POST["b"];
    $c = $_POST["c"];

    $max = $a;
    if ($b > $max) $max = $b;
    if ($c > $max) $max = $c;
}
?>

<form method="post">
    A: <input type="number" name="a" required><br>
    B: <input type="number" name="b" required><br>
    C: <input type="number" name="c" required><br>
    <button type="submit">Find Max</button>
</form>

<?php if (isset($max)) echo "Maximum: $max"; ?>