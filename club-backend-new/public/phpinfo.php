<?php
echo "<h1>PHP Debug Info</h1>";
echo "<p><strong>PHP Version:</strong> " . phpversion() . "</p>";
echo "<p><strong>Date:</strong> " . date('Y-m-d H:i:s') . "</p>";
echo "<p><strong>HTTP_HOST:</strong> " . ($_SERVER['HTTP_HOST'] ?? 'unknown') . "</p>";
echo "<p><strong>SERVER_PORT:</strong> " . ($_SERVER['SERVER_PORT'] ?? 'unknown') . "</p>";
echo "<p><strong>Environment PORT:</strong> " . ($_ENV['PORT'] ?? 'not set') . "</p>";
echo "<p><strong>Server Software:</strong> " . ($_SERVER['SERVER_SOFTWARE'] ?? 'unknown') . "</p>";
echo "<p><strong>Request URI:</strong> " . ($_SERVER['REQUEST_URI'] ?? 'unknown') . "</p>";

echo "<h2>All Environment Variables:</h2>";
echo "<pre>";
foreach($_ENV as $key => $value) {
    if (strpos($key, 'PORT') !== false || strpos($key, 'RAILWAY') !== false) {
        echo "$key = $value\n";
    }
}
echo "</pre>";

echo "<h2>All Server Variables:</h2>";
echo "<pre>";
foreach($_SERVER as $key => $value) {
    if (strpos($key, 'PORT') !== false || strpos($key, 'HOST') !== false) {
        echo "$key = $value\n";
    }
}
echo "</pre>";
?>
