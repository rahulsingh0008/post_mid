<?php
$var = 10;

echo "Original value: $var\n";
echo "Original type: " . gettype($var) . "\n";

// Change type to string
settype($var, "string");

echo "After settype:\n";
echo "Value: $var\n";
echo "Type: " . gettype($var) . "\n";
?>