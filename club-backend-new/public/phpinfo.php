<?php
echo "PHP is working!<br>";
echo "PHP Version: " . phpversion() . "<br>";
echo "Date: " . date('Y-m-d H:i:s') . "<br>";
echo "Server: " . ($_SERVER['HTTP_HOST'] ?? 'unknown') . "<br>";
echo "Port: " . ($_SERVER['SERVER_PORT'] ?? 'unknown') . "<br>";
?>
