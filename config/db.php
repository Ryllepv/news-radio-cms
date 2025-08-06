<?php
$host = 'localhost'; // Database host
$dbname = 'news_management'; // Database name
$username = 'root'; // Database username
$password = ''; // Database password

// List of possible database names to try if the main one fails
$alternativeDbs = ['k5newsradio', 'rylle', 'k5_news_radio'];

try {
    // First try with the main database name
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Test if system_settings table exists in this database
        $stmt = $pdo->query("SHOW TABLES LIKE 'system_settings'");
        if ($stmt->rowCount() === 0) {
            // Table doesn't exist, so this might be the wrong database
            throw new PDOException("system_settings table not found in $dbname");
        }
    } catch (PDOException $e) {
        // Try alternative databases if the main one fails
        $connected = false;
        foreach ($alternativeDbs as $altDb) {
            try {
                $pdo = new PDO("mysql:host=$host;dbname=$altDb;charset=utf8", $username, $password);
                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                
                // Test if system_settings table exists
                $stmt = $pdo->query("SHOW TABLES LIKE 'system_settings'");
                if ($stmt->rowCount() > 0) {
                    $dbname = $altDb; // Update the dbname variable
                    $connected = true;
                    break;
                }
            } catch (PDOException $innerEx) {
                // Continue to the next alternative
                continue;
            }
        }
        
        if (!$connected) {
            // If we couldn't connect to any alternative database, re-throw the original exception
            throw $e;
        }
    }
} catch (PDOException $e) {
    // Handle connection error
    die("Database connection failed: " . $e->getMessage());
}
?>