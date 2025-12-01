<?php
// Connection parameters
$host = '127.0.0.1';
$user = 'root';
$pass = '';
$db   = 'si_crud';

// Connect to MySQL without selecting database first
$conn = mysqli_connect($host, $user, $pass);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Create database if it doesn't exist
$create_db = "CREATE DATABASE IF NOT EXISTS si_crud";
if (mysqli_query($conn, $create_db)) {
    echo "Database created or already exists.\n";
} else {
    die("Error creating database: " . mysqli_error($conn));
}

// Select the database
mysqli_select_db($conn, $db);

// Read the SQL file
$sql_file = __DIR__ . '/si_crud (1).sql';
if (!file_exists($sql_file)) {
    die("SQL file not found: " . $sql_file);
}

$sql = file_get_contents($sql_file);

// Execute multiple queries
if (mysqli_multi_query($conn, $sql)) {
    echo "SQL imported successfully!\n";
    
    // Check tables
    $result = mysqli_query($conn, "SHOW TABLES");
    echo "\nTables created:\n";
    while ($row = mysqli_fetch_array($result)) {
        echo "- " . $row[0] . "\n";
    }
} else {
    echo "Error importing SQL: " . mysqli_error($conn) . "\n";
}

mysqli_close($conn);
?>
