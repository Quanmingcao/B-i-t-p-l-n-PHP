<?php
require_once 'db.php';

echo "<h2>📚 Danh sách Truyện</h2>";

try {
    $stmt = $pdo->query("SELECT title FROM comics");
    echo "<ul>";
    while ($row = $stmt->fetch()) {
        echo "<li>{$row['title']}</li>";
    }
    echo "</ul>";
} catch (PDOException $e) {
    echo "Lỗi khi lấy dữ liệu truyện: " . $e->getMessage();
}
