<?php

$host = getenv('DB_HOST') ?: 'mysql-service';
$db   = getenv('DB_NAME') ?: 'companydb';
$user = getenv('DB_USER') ?: 'appuser';
$pass = getenv('DB_PASSWORD') ?: '';

echo "<h1>ABC Technologies</h1>";
echo "<h2>PHP Application on Kubernetes</h2>";

try {
    $conn = new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8mb4",
        $user,
        $pass
    );

    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "<p style='color:green;'>MySQL Connection Successful!</p>";

    $conn->exec("
        CREATE TABLE IF NOT EXISTS visitors (
            id INT AUTO_INCREMENT PRIMARY KEY,
            visit_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");

    $conn->exec("INSERT INTO visitors () VALUES ()");

    $count = $conn->query(
        "SELECT COUNT(*) FROM visitors"
    )->fetchColumn();

    echo "<h3>Total Visits: " . $count . "</h3>";

} catch (PDOException $e) {
    http_response_code(500);
    echo "<p style='color:red;'>Database Connection Failed</p>";
    error_log($e->getMessage());
}

?>
