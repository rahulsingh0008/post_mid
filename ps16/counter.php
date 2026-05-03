<?php
session_start();

/* COOKIE */
$cookie_name = "visit_count";

if (isset($_COOKIE[$cookie_name])) {
    $cookie_count = $_COOKIE[$cookie_name] + 1;
} else {
    $cookie_count = 1;
}

setcookie($cookie_name, $cookie_count, time() + 3600);

/* SESSION */
if (isset($_SESSION['visit_count'])) {
    $_SESSION['visit_count']++;
} else {
    $_SESSION['visit_count'] = 1;
}

/* OUTPUT */
echo "Cookie Count: " . $cookie_count . "<br>";
echo "Session Count: " . $_SESSION['visit_count'] . "<br>";

echo "<pre>";
print_r($_COOKIE);
echo "</pre>";
?>