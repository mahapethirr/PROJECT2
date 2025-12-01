<?php
// This file should be placed in the PROJECT2 folder to use the PHP server's mysqli extensions

// Connection parameters
$host = 'localhost';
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
    echo "<p>Database created or already exists.</p>";
} else {
    die("Error creating database: " . mysqli_error($conn));
}

// Select the database
mysqli_select_db($conn, $db);

// Read the SQL file
$sql_file = __DIR__ . '/../si_crud (1).sql';
if (!file_exists($sql_file)) {
    die("SQL file not found: " . $sql_file);
}

$sql = file_get_contents($sql_file);

// Execute multiple queries
if (mysqli_multi_query($conn, $sql)) {
    echo "<p><strong>SQL imported successfully!</strong></p>";
    
    // Consume all result sets
    do {
        if ($result = mysqli_store_result($conn)) {
            mysqli_free_result($result);
        }
    } while (mysqli_next_result($conn));
    
    // Check tables
    $result = mysqli_query($conn, "SHOW TABLES");
    echo "<p><strong>Tables created:</strong></p>";
    echo "<ul>";
    while ($row = mysqli_fetch_array($result)) {
        echo "<li>" . htmlspecialchars($row[0]) . "</li>";
    }
    echo "</ul>";
} else {
    echo "<p><strong>Error importing SQL:</strong> " . mysqli_error($conn) . "</p>";
}

mysqli_close($conn);
?>
