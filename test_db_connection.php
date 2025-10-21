<?php
// Simple database connection test
echo "<h2>Database Connection Test</h2>";

// Try different connection configurations
$configs = [
    ['host' => 'localhost:3306', 'user' => 'root', 'pass' => '', 'db' => 'jailmanagement_system'],
    ['host' => 'localhost', 'user' => 'root', 'pass' => '', 'db' => 'jailmanagement_system'],
    ['host' => '127.0.0.1:3306', 'user' => 'root', 'pass' => '', 'db' => 'jailmanagement_system'],
    ['host' => '127.0.0.1', 'user' => 'root', 'pass' => '', 'db' => 'jailmanagement_system']
];

foreach ($configs as $i => $config) {
    echo "<h3>Test " . ($i + 1) . ": {$config['host']}</h3>";
    
    try {
        $conn = new mysqli($config['host'], $config['user'], $config['pass'], $config['db']);
        
        if ($conn->connect_error) {
            echo "<p style='color: red;'>❌ Connection failed: " . $conn->connect_error . "</p>";
        } else {
            echo "<p style='color: green;'>✅ Connection successful!</p>";
            
            // Test if database exists
            $result = $conn->query("SHOW TABLES");
            if ($result) {
                $tables = $result->fetch_all();
                echo "<p>📋 Found " . count($tables) . " tables</p>";
                
                if (count($tables) > 0) {
                    echo "<p>Tables: " . implode(', ', array_column($tables, 0)) . "</p>";
                }
            }
            
            $conn->close();
            break; // Stop on first successful connection
        }
    } catch (Exception $e) {
        echo "<p style='color: red;'>❌ Exception: " . $e->getMessage() . "</p>";
    }
}

echo "<h3>MySQL Service Check</h3>";
echo "<p>Please ensure MySQL service is running in XAMPP Control Panel</p>";
echo "<p>Default XAMPP MySQL settings:</p>";
echo "<ul>";
echo "<li>Host: localhost</li>";
echo "<li>Port: 3306</li>";
echo "<li>Username: root</li>";
echo "<li>Password: (empty)</li>";
echo "</ul>";
?>



