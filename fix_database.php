<?php
// fix_database.php
include_once 'database.php';

echo "<h3>فحص وإصلاح قاعدة البيانات</h3>";

$pdo = getDBConnection();

if ($pdo) {
    echo "<p style='color: green;'>✅ الاتصال بقاعدة البيانات ناجح</p>";
    
    // التحقق من الجداول
    $tables = ['users', 'cart_items', 'user_preferences'];
    
    foreach ($tables as $table) {
        $stmt = $pdo->query("SHOW TABLES LIKE '$table'");
        if ($stmt->fetch()) {
            echo "<p style='color: green;'>✅ جدول $table موجود</p>";
        } else {
            echo "<p style='color: red;'>❌ جدول $table غير موجود</p>";
        }
    }
    
} else {
    echo "<p style='color: red;'>❌ فشل الاتصال بقاعدة البيانات</p>";
}

echo "<p><a href='login.php'>العودة إلى الموقع</a></p>";
?>