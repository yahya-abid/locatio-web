<?php
/**
 * Database Connection Test
 * Remove this file after testing
 */

require_once __DIR__ . '/../app/config/config.php';

echo "<!DOCTYPE html><html><head><title>DB Test</title><style>
    body { font-family: Arial, sans-serif; max-width: 800px; margin: 50px auto; padding: 20px; }
    .success { color: green; background: #d4edda; padding: 15px; border-radius: 5px; margin: 10px 0; }
    .error { color: red; background: #f8d7da; padding: 15px; border-radius: 5px; margin: 10px 0; }
    .warning { color: orange; background: #fff3cd; padding: 15px; border-radius: 5px; margin: 10px 0; }
    .info { background: #d1ecf1; padding: 15px; border-radius: 5px; margin: 10px 0; }
    pre { background: #f4f4f4; padding: 10px; border-radius: 5px; overflow-x: auto; }
    ul { line-height: 1.8; }
</style></head><body>";
echo "<h2>Database Connection Test</h2>";

echo "<div class='info'>";
echo "<strong>Current Configuration:</strong><br>";
echo "Host: " . htmlspecialchars(DB_HOST) . "<br>";
echo "Port: " . (defined('DB_PORT') ? htmlspecialchars(DB_PORT) : '3306 (default)') . "<br>";
echo "Database: " . htmlspecialchars(DB_NAME) . "<br>";
echo "User: " . htmlspecialchars(DB_USER) . "<br>";
echo "Charset: " . htmlspecialchars(DB_CHARSET) . "<br>";
echo "</div>";

// Test 1: Check if MySQL extension is loaded
if (!extension_loaded('pdo_mysql')) {
    echo "<div class='error'>✗ PDO MySQL extension is not loaded!</div>";
    echo "</body></html>";
    exit;
} else {
    echo "<div class='success'>✓ PDO MySQL extension is loaded</div>";
}

// Test 2: Try to connect
try {
    $port = defined('DB_PORT') ? ';port=' . DB_PORT : '';
    $dsn = "mysql:host=" . DB_HOST . $port . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
    echo "<div class='info'>Attempting connection with DSN: " . htmlspecialchars($dsn) . "</div>";
    
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_TIMEOUT => 5,
    ]);
    
    echo "<div class='success'>✓ Database connection successful!</div>";
    
    // Test query
    try {
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM users");
        $result = $stmt->fetch();
        echo "<div class='success'>✓ Query test successful - Users table exists</div>";
        echo "<p>Users in database: <strong>" . $result['count'] . "</strong></p>";
        
        // Check if seed data exists
        $stmt = $pdo->query("SELECT email, role FROM users LIMIT 5");
        $users = $stmt->fetchAll();
        
        if (empty($users)) {
            echo "<div class='warning'>⚠ No users found. You need to import the seed data:</div>";
            echo "<pre>mysql -u " . htmlspecialchars(DB_USER) . " -p " . htmlspecialchars(DB_NAME) . " < database/seed_data.sql</pre>";
        } else {
            echo "<div class='success'>✓ Users found in database:</div>";
            echo "<ul>";
            foreach ($users as $user) {
                echo "<li>" . htmlspecialchars($user['email']) . " (" . htmlspecialchars($user['role']) . ")</li>";
            }
            echo "</ul>";
            echo "<p><strong>Default password for all users:</strong> password123</p>";
        }
    } catch (PDOException $e) {
        echo "<div class='warning'>⚠ Connection works but query failed: " . htmlspecialchars($e->getMessage()) . "</div>";
        echo "<p>This might mean the database schema hasn't been imported yet.</p>";
        echo "<pre>mysql -u " . htmlspecialchars(DB_USER) . " -p " . htmlspecialchars(DB_NAME) . " < database/schema.sql</pre>";
    }
    
} catch (PDOException $e) {
    echo "<div class='error'>✗ Database connection failed!</div>";
    echo "<div class='error'><strong>Error Code:</strong> " . $e->getCode() . "<br>";
    echo "<strong>Error Message:</strong> " . htmlspecialchars($e->getMessage()) . "</div>";
    
    echo "<h3>Troubleshooting Steps:</h3>";
    echo "<ul>";
    echo "<li><strong>Check MySQL is running:</strong><br>";
    echo "<pre># On Windows host, check if MySQL service is running<br># In WSL, try: mysql -h " . htmlspecialchars(DB_HOST) . " -u " . htmlspecialchars(DB_USER) . " -p</pre></li>";
    
    echo "<li><strong>Verify database exists:</strong><br>";
    echo "<pre>mysql -h " . htmlspecialchars(DB_HOST) . " -u " . htmlspecialchars(DB_USER) . " -p -e \"SHOW DATABASES;\"</pre></li>";
    
    echo "<li><strong>Create database if needed:</strong><br>";
    echo "<pre>mysql -h " . htmlspecialchars(DB_HOST) . " -u " . htmlspecialchars(DB_USER) . " -p -e \"CREATE DATABASE IF NOT EXISTS " . htmlspecialchars(DB_NAME) . " CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;\"</pre></li>";
    
    echo "<li><strong>Check network connectivity:</strong><br>";
    echo "<pre>ping " . htmlspecialchars(DB_HOST) . "</pre></li>";
    
    echo "<li><strong>Try connecting without database name (to test credentials):</strong><br>";
    try {
        $port_test = defined('DB_PORT') ? ';port=' . DB_PORT : '';
        $dsn_test = "mysql:host=" . DB_HOST . $port_test . ";charset=" . DB_CHARSET;
        $pdo_test = new PDO($dsn_test, DB_USER, DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        echo "<span style='color: green;'>✓ Credentials are correct (can connect to MySQL server)</span><br>";
        echo "The issue is likely that the database '" . htmlspecialchars(DB_NAME) . "' doesn't exist.";
    } catch (PDOException $e2) {
        echo "<span style='color: red;'>✗ Cannot connect to MySQL server at all</span><br>";
        echo "Error: " . htmlspecialchars($e2->getMessage()) . "<br>";
        echo "Check: Host IP, credentials, firewall, MySQL service status";
    }
    echo "</li>";
    
    echo "<li><strong>Common WSL issues:</strong><ul>";
    echo "<li>If MySQL is on Windows host, ensure it allows remote connections</li>";
    echo "<li>Check Windows Firewall allows MySQL port (3306)</li>";
    echo "<li>Verify the IP address (try 'localhost' if MySQL is in WSL)</li>";
    echo "<li>Check MySQL bind-address in my.cnf/my.ini</li>";
    echo "</ul></li>";
    
    echo "</ul>";
}

echo "</body></html>";

