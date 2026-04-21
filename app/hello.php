<?php
// Hello World with System Information

// Display "Hello World"
echo "<h1>Hello, World!</h1>";

// Get system information
$serverSoftware = $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown Server Software';
$phpVersion = phpversion();
$operatingSystem = php_uname('s') . ' ' . php_uname('r');
$currentDateTime = date('Y-m-d H:i:s');

// Display system information
echo "<h2>System Information:</h2>";
echo "<ul>";
echo "<li><strong>Server Software:</strong> $serverSoftware</li>";
echo "<li><strong>PHP Version:</strong> $phpVersion</li>";
echo "<li><strong>Operating System:</strong> $operatingSystem</li>";
echo "<li><strong>Current Date/Time:</strong> $currentDateTime</li>";
echo "</ul>";
?>
