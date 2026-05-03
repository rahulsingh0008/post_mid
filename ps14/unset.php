<?php
$x = 100;

echo "Before unset:\n";
var_dump(isset($x));  // true

unset($x);

echo "After unset:\n";
var_dump(isset($x));  // false
?>