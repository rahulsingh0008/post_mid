<?php
$a = 5;
$b = null;

echo "Check a: ";
var_dump(isset($a));  // true

echo "Check b: ";
var_dump(isset($b));  // false

echo "Check c (not declared): ";
var_dump(isset($c));  // false
?>