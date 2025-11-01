<?php
// auth_functions.php

// تضمين ملف قاعدة البيانات مرة واحدة فقط
if (!function_exists('getDBConnection')) {
    include_once 'database.php';
}

// بدء الجلسة
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

function registerUser($email, $password, $full_name, $phone) {
    $email = trim($email);
    $full_name = trim($full_name);
    $phone = trim($phone);
    
    // التحقق من البيانات المطلوبة
    if (empty($email) || empty($password) || empty($full_name)) {
        return ['success' => false, 'message' => 'جميع الحقول المطلوبة يجب ملؤها'];
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return ['success' => false, 'message' => 'البريد الإلكتروني غير صحيح'];
    }
    
    if (strlen($password) < 6) {
        return ['success' => false, 'message' => 'كلمة المرور يجب أن تكون 6 أحرف على الأقل'];
    }
    
    $pdo = getDBConnection();
    
    if (!$pdo) {
        return ['success' => false, 'message' => 'خطأ في الاتصال بقاعدة البيانات'];
    }
    
    try {
        // التحقق من وجود البريد الإلكتروني
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        
        if ($stmt->fetch()) {
            return ['success' => false, 'message' => 'البريد الإلكتروني مسجل مسبقاً'];
        }
        
        // تشفير كلمة المرور
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        // إضافة المستخدم الجديد
        $stmt = $pdo->prepare("INSERT INTO users (email, password, full_name, phone) VALUES (?, ?, ?, ?)");
        
        if ($stmt->execute([$email, $hashed_password, $full_name, $phone])) {
            // تسجيل الدخول تلقائياً
            $user_id = $pdo->lastInsertId();
            $_SESSION['user_id'] = $user_id;
            $_SESSION['user_email'] = $email;
            $_SESSION['user_name'] = $full_name;
            $_SESSION['logged_in'] = true;
            
            return ['success' => true, 'message' => 'تم إنشاء الحساب بنجاح!'];
        } else {
            return ['success' => false, 'message' => 'حدث خطأ أثناء إنشاء الحساب'];
        }
        
    } catch (PDOException $e) {
        error_log("Registration error: " . $e->getMessage());
        return ['success' => false, 'message' => 'خطأ في النظام: ' . $e->getMessage()];
    }
}

function loginUser($email, $password) {
    $email = trim($email);
    
    if (empty($email) || empty($password)) {
        return ['success' => false, 'message' => 'البريد الإلكتروني وكلمة المرور مطلوبان'];
    }
    
    $pdo = getDBConnection();
    
    if (!$pdo) {
        return ['success' => false, 'message' => 'خطأ في الاتصال بقاعدة البيانات'];
    }
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['logged_in'] = true;
            
            return ['success' => true, 'message' => 'تم تسجيل الدخول بنجاح!'];
        } else {
            return ['success' => false, 'message' => 'البريد الإلكتروني أو كلمة المرور غير صحيحة'];
        }
    } catch (PDOException $e) {
        error_log("Login error: " . $e->getMessage());
        return ['success' => false, 'message' => 'خطأ في النظام: ' . $e->getMessage()];
    }
}

function logoutUser() {
    session_destroy();
    session_start();
    return ['success' => true, 'message' => 'تم تسجيل الخروج بنجاح'];
}

function isLoggedIn() {
    return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
}

function getCurrentUser() {
    if (isLoggedIn()) {
        return [
            'id' => $_SESSION['user_id'],
            'email' => $_SESSION['user_email'],
            'name' => $_SESSION['user_name']
        ];
    }
    return null;
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit();
    }
}

// دالة الحصول على تفضيلات المستخدم
function getUserPreferences($user_id) {
    $pdo = getDBConnection();
    if (!$pdo) return ['theme' => 'light'];
    
    try {
        $stmt = $pdo->prepare("SELECT theme FROM user_preferences WHERE user_id = ?");
        $stmt->execute([$user_id]);
        $preferences = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $preferences ?: ['theme' => 'light'];
    } catch (PDOException $e) {
        error_log("Get preferences error: " . $e->getMessage());
        return ['theme' => 'light'];
    }
}

// دالة تحديث تفضيلات المستخدم
function updateUserPreferences($user_id, $theme) {
    $pdo = getDBConnection();
    if (!$pdo) return false;
    
    try {
        $stmt = $pdo->prepare("
            INSERT INTO user_preferences (user_id, theme) 
            VALUES (?, ?) 
            ON DUPLICATE KEY UPDATE theme = ?, updated_at = CURRENT_TIMESTAMP
        ");
        return $stmt->execute([$user_id, $theme, $theme]);
    } catch (PDOException $e) {
        error_log("Update preferences error: " . $e->getMessage());
        return false;
    }
}
?>