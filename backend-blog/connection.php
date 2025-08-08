<?php
// connection.php

$host = 'localhost';
$port = 3306;
$dbname = 'blog_api';
$username = 'root';
$password = 'root';

try {
    $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";
    $pdo = new PDO($dsn, $username, $password);

    // Set error mode to exceptions
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    //This section I used to insert dummy data to the database and 
    // use it only once not everytime I test or call it will be executing it
    //echo "Connected successfully to the database.<br>";

    // // Function to execute an SQL file
    // function executeSqlFile(PDO $pdo, string $filePath): void {
    //     if (!file_exists($filePath)) {
    //         throw new Exception("SQL file not found: $filePath");
    //     }
    //     $sql = file_get_contents($filePath);
    //     $pdo->exec($sql);
    //     echo "SQL file executed successfully: $filePath";
    // }

    // // Uncomment below line to execute your SQL file and insert dummy data
    // executeSqlFile($pdo, 'db.sql');

} catch (PDOException $e) {
    // Handle connection error gracefully
    die("Database connection failed: " . $e->getMessage());
} catch (Exception $e) {
    die("Error: " . $e->getMessage());
}
?>
