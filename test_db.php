<?php
// test_db.php
echo "<h3>اختبار اتصال قاعدة البيانات</h3>";

try {
    $pdo = new PDO("mysql:host=localhost;dbname=softmart", "root", "");
    echo "<p style='color: green;'>✅ الاتصال بقاعدة البيانات ناجح</p>";
    
    // اختبار إنشاء الجدول
    $pdo->exec("CREATE TABLE IF NOT EXISTS test_users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        email VARCHAR(255),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    echo "<p style='color: green;'>✅ إنشاء الجدول ناجح</p>";
    
    // اختبار الإدراج
    $stmt = $pdo->prepare("INSERT INTO test_users (email) VALUES (?)");
    if ($stmt->execute(['test@example.com'])) {
        echo "<p style='color: green;'>✅ الإدراج في الجدول ناجح</p>";
    }
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>❌ خطأ: " . $e->getMessage() . "</p>";
}
?>