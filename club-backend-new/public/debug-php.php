<?php
// Debug file to test basic PHP functionality
echo "<h1>PHP Debug Page</h1>";
echo "<p>PHP Version: " . phpversion() . "</p>";
echo "<p>Current Time: " . date('Y-m-d H:i:s') . "</p>";
echo "<p>Current Directory: " . getcwd() . "</p>";
echo "<p>Document Root: " . $_SERVER['DOCUMENT_ROOT'] ?? 'Not set' . "</p>";

echo "<h2>File System Check</h2>";
$checks = [
    'bootstrap/app.php' => file_exists(__DIR__ . '/../bootstrap/app.php'),
    'vendor/autoload.php' => file_exists(__DIR__ . '/../vendor/autoload.php'),
    'storage directory' => is_dir(__DIR__ . '/../storage'),
    'storage writable' => is_writable(__DIR__ . '/../storage'),
    'database.sqlite' => file_exists(__DIR__ . '/../database/database.sqlite'),
];

foreach ($checks as $item => $status) {
    $color = $status ? 'green' : 'red';
    echo "<p style='color: $color'>$item: " . ($status ? '✓' : '✗') . "</p>";
}

echo "<h2>Laravel Load Test</h2>";
try {
    require __DIR__.'/../vendor/autoload.php';
    echo "<p style='color: green'>✓ Autoloader loaded successfully</p>";
    
    $app = require_once __DIR__.'/../bootstrap/app.php';
    echo "<p style='color: green'>✓ Laravel app bootstrapped successfully</p>";
    
    echo "<p><a href='/'>Try Laravel Routes</a></p>";
} catch (Exception $e) {
    echo "<p style='color: red'>✗ Laravel failed to load: " . $e->getMessage() . "</p>";
    echo "<p>File: " . $e->getFile() . "</p>";
    echo "<p>Line: " . $e->getLine() . "</p>";
}

echo "<h2>Environment Variables</h2>";
$envVars = ['APP_ENV', 'APP_DEBUG', 'APP_KEY', 'APP_URL', 'DB_CONNECTION'];
foreach ($envVars as $var) {
    $value = $_ENV[$var] ?? getenv($var) ?? 'Not set';
    echo "<p>$var: $value</p>";
}
?>
