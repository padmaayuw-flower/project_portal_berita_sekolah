<?php
$socket = "/Applications/MAMP/tmp/mysql/mysql.sock";
$username = "root";
$password = "root";
$dbname = "berita_sekolah";

try {
    $pdo = new PDO("mysql:unix_socket=$socket;dbname=$dbname", $username, $password);
    echo "Connected successfully\n";
    
    $stmt = $pdo->query("SHOW TABLES");
    echo "Tables in database:\n";
    while ($row = $stmt->fetch()) {
        echo "- " . $row[0] . "\n";
    }
} catch(PDOException $e) {
    echo "Connection failed: " . $e->getMessage() . "\n";
}
?>