<?php
/**
 * Trang kiểm tra kết nối PDO, database hiện tại và danh sách bảng để chẩn đoán môi trường.
 */
declare(strict_types=1);

$host = 'localhost';
$dbname = 'lamuse';
$username = 'root';
$password = '';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );

    echo "<h2 style='color:green'>KẾT NỐI DATABASE THÀNH CÔNG!</h2>";

    // Kiểm tra database hiện tại
    echo "<h3>Database: " . $pdo->query("SELECT DATABASE()")->fetchColumn() . "</h3>";

    // Kiểm tra danh sách bảng
    echo "<h3>Danh sách bảng trong database:</h3>";

    $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);

    echo "<pre>";
    print_r($tables);
    echo "</pre>";

} catch (PDOException $e) {
    echo "<h2 style='color:red'>Lỗi kết nối hoặc truy vấn DB!</h2>";
    echo htmlspecialchars($e->getMessage());
}