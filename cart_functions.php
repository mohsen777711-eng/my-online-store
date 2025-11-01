<?php
// cart_functions.php

// تضمين ملف المصادقة مرة واحدة فقط
if (!function_exists('isLoggedIn')) {
    include_once 'auth_functions.php';
}

// دالة تنظيف عربة التسوق المنتهية الصلاحية
function cleanupExpiredCartItems() {
    $pdo = getDBConnection();
    if (!$pdo) return;
    
    try {
        $stmt = $pdo->prepare("DELETE FROM cart_items WHERE expires_at < NOW()");
        $stmt->execute();
    } catch (PDOException $e) {
        error_log("Cleanup cart error: " . $e->getMessage());
    }
}

// دالة إضافة منتج إلى عربة التسوق مع مدة الصلاحية
function addToCart($product_id, $product_name, $product_price, $product_image, $quantity = 1, $color = 'غير محدد', $size = 'غير محدد', $wood = 'غير محدد') {
    
    if (!isLoggedIn()) {
        return ['success' => false, 'message' => 'يجب تسجيل الدخول أولاً'];
    }
    
    $user_id = $_SESSION['user_id'];
    $pdo = getDBConnection();
    
    if (!$pdo) {
        return ['success' => false, 'message' => 'خطأ في الاتصال بقاعدة البيانات'];
    }
    
    try {
        // تنظيف العناصر المنتهية أولاً
        cleanupExpiredCartItems();
        
        // تاريخ انتهاء الصلاحية (أسبوع من الآن)
        $expires_at = date('Y-m-d H:i:s', strtotime('+1 week'));
        
        // التحقق إذا كان المنتج موجوداً مسبقاً
        $stmt = $pdo->prepare("
            SELECT id, quantity FROM cart_items 
            WHERE user_id = ? AND product_id = ? AND color = ? AND size = ? AND wood_type = ?
        ");
        $stmt->execute([$user_id, $product_id, $color, $size, $wood]);
        $existing_item = $stmt->fetch();
        
        if ($existing_item) {
            // تحديث الكمية وتاريخ الانتهاء
            $new_quantity = $existing_item['quantity'] + $quantity;
            $stmt = $pdo->prepare("
                UPDATE cart_items 
                SET quantity = ?, expires_at = ?, updated_at = CURRENT_TIMESTAMP 
                WHERE id = ?
            ");
            $result = $stmt->execute([$new_quantity, $expires_at, $existing_item['id']]);
        } else {
            // إضافة منتج جديد
            $stmt = $pdo->prepare("
                INSERT INTO cart_items (user_id, product_id, product_name, product_price, product_image, quantity, color, size, wood_type, expires_at) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $result = $stmt->execute([$user_id, $product_id, $product_name, $product_price, $product_image, $quantity, $color, $size, $wood, $expires_at]);
        }
        
        if ($result) {
            return ['success' => true, 'message' => 'تمت إضافة المنتج إلى عربة التسوق'];
        } else {
            return ['success' => false, 'message' => 'حدث خطأ أثناء إضافة المنتج'];
        }
        
    } catch (PDOException $e) {
        error_log("Cart error: " . $e->getMessage());
        return ['success' => false, 'message' => 'خطأ في إضافة المنتج إلى العربة'];
    }
}

// دالة جلب محتويات عربة التسوق
function getCartItems() {
    if (!isLoggedIn()) {
        return [];
    }
    
    $user_id = $_SESSION['user_id'];
    $pdo = getDBConnection();
    
    if (!$pdo) {
        return [];
    }
    
    try {
        // تنظيف العناصر المنتهية أولاً
        cleanupExpiredCartItems();
        
        $stmt = $pdo->prepare("
            SELECT product_id, product_name, product_price, product_image, quantity, color, size, wood_type 
            FROM cart_items 
            WHERE user_id = ? AND (expires_at IS NULL OR expires_at > NOW())
            ORDER BY created_at DESC
        ");
        $stmt->execute([$user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Get cart error: " . $e->getMessage());
        return [];
    }
}

// دالة إزالة منتج من عربة التسوق
function removeFromCart($product_id, $color = 'غير محدد', $size = 'غير محدد', $wood = 'غير محدد') {
    if (!isLoggedIn()) {
        return false;
    }
    
    $user_id = $_SESSION['user_id'];
    $pdo = getDBConnection();
    
    if (!$pdo) {
        return false;
    }
    
    try {
        $stmt = $pdo->prepare("
            DELETE FROM cart_items 
            WHERE user_id = ? AND product_id = ? AND color = ? AND size = ? AND wood_type = ?
        ");
        return $stmt->execute([$user_id, $product_id, $color, $size, $wood]);
    } catch (PDOException $e) {
        error_log("Remove from cart error: " . $e->getMessage());
        return false;
    }
}

// دالة تحديث كمية المنتج
function updateCartQuantity($product_id, $quantity, $color = 'غير محدد', $size = 'غير محدد', $wood = 'غير محدد') {
    if (!isLoggedIn()) {
        return false;
    }
    
    $user_id = $_SESSION['user_id'];
    $pdo = getDBConnection();
    
    if (!$pdo) {
        return false;
    }
    
    try {
        if ($quantity <= 0) {
            return removeFromCart($product_id, $color, $size, $wood);
        }
        
        $stmt = $pdo->prepare("
            UPDATE cart_items 
            SET quantity = ?, updated_at = CURRENT_TIMESTAMP 
            WHERE user_id = ? AND product_id = ? AND color = ? AND size = ? AND wood_type = ?
        ");
        return $stmt->execute([$quantity, $user_id, $product_id, $color, $size, $wood]);
    } catch (PDOException $e) {
        error_log("Update cart quantity error: " . $e->getMessage());
        return false;
    }
}

// دالة الحصول على عدد المنتجات في العربة
function getCartItemCount() {
    $cart_items = getCartItems();
    $count = 0;
    
    foreach ($cart_items as $item) {
        $count += $item['quantity'];
    }
    
    return $count;
}

// دالة الحصول على الإجمالي
function getCartTotal() {
    $cart_items = getCartItems();
    $total = 0;
    
    foreach ($cart_items as $item) {
        $total += $item['product_price'] * $item['quantity'];
    }
    
    return $total;
}

// دالة تفريغ عربة التسوق
function clearCart() {
    if (!isLoggedIn()) {
        return false;
    }
    
    $user_id = $_SESSION['user_id'];
    $pdo = getDBConnection();
    
    if (!$pdo) {
        return false;
    }
    
    try {
        $stmt = $pdo->prepare("DELETE FROM cart_items WHERE user_id = ?");
        return $stmt->execute([$user_id]);
    } catch (PDOException $e) {
        error_log("Clear cart error: " . $e->getMessage());
        return false;
    }
}

// دالة إنشاء طلب جديد
function createOrder($user_id, $cart_items) {
    $pdo = getDBConnection();
    if (!$pdo) {
        return ['success' => false, 'message' => 'خطأ في الاتصال بقاعدة البيانات'];
    }
    
    try {
        $pdo->beginTransaction();
        
        // إنشاء رقم طلب فريد
        $order_number = 'ORD-' . date('Ymd') . '-' . uniqid();
        $total_amount = 0;
        
        // حساب الإجمالي
        foreach ($cart_items as $item) {
            $total_amount += $item['product_price'] * $item['quantity'];
        }
        
        // إنشاء الطلب
        $stmt = $pdo->prepare("
            INSERT INTO orders (user_id, order_number, total_amount, status) 
            VALUES (?, ?, ?, 'confirmed')
        ");
        $stmt->execute([$user_id, $order_number, $total_amount]);
        $order_id = $pdo->lastInsertId();
        
        // إضافة عناصر الطلب
        foreach ($cart_items as $item) {
            $stmt = $pdo->prepare("
                INSERT INTO order_items (order_id, product_id, product_name, product_price, product_image, quantity, color, size, wood_type) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $order_id, 
                $item['product_id'], 
                $item['product_name'], 
                $item['product_price'], 
                $item['product_image'], 
                $item['quantity'], 
                $item['color'], 
                $item['size'], 
                $item['wood_type']
            ]);
        }
        
        // تفريغ عربة التسوق بعد إنشاء الطلب
        clearCart();
        
        $pdo->commit();
        
        return [
            'success' => true, 
            'message' => 'تم تأكيد الطلب بنجاح! رقم الطلب: ' . $order_number,
            'order_number' => $order_number,
            'order_id' => $order_id
        ];
        
    } catch (PDOException $e) {
        $pdo->rollBack();
        error_log("Create order error: " . $e->getMessage());
        return ['success' => false, 'message' => 'خطأ في إنشاء الطلب: ' . $e->getMessage()];
    }
}

// دالة جلب الطلبات السابقة للمستخدم
function getUserOrders($user_id) {
    $pdo = getDBConnection();
    if (!$pdo) {
        return [];
    }
    
    try {
        $stmt = $pdo->prepare("
            SELECT o.*, 
                   COUNT(oi.id) as items_count,
                   (SELECT COUNT(*) FROM order_items WHERE order_id = o.id) as total_items
            FROM orders o 
            WHERE o.user_id = ? 
            ORDER BY o.created_at DESC
        ");
        $stmt->execute([$user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Get user orders error: " . $e->getMessage());
        return [];
    }
}

// دالة جلب تفاصيل طلب معين
function getOrderDetails($order_id, $user_id = null) {
    $pdo = getDBConnection();
    if (!$pdo) {
        return [];
    }
    
    try {
        $sql = "SELECT oi.*, o.order_number, o.total_amount, o.status, o.created_at 
                FROM order_items oi 
                JOIN orders o ON oi.order_id = o.id 
                WHERE oi.order_id = ?";
        
        $params = [$order_id];
        
        if ($user_id) {
            $sql .= " AND o.user_id = ?";
            $params[] = $user_id;
        }
        
        $sql .= " ORDER BY oi.created_at DESC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Get order details error: " . $e->getMessage());
        return [];
    }
}

// دالة جلب جميع المنتجات المشترورة من قبل المستخدم
function getPurchasedProducts($user_id) {
    $pdo = getDBConnection();
    if (!$pdo) {
        return [];
    }
    
    try {
        $stmt = $pdo->prepare("
            SELECT DISTINCT 
                oi.product_id,
                oi.product_name,
                oi.product_image,
                oi.product_price,
                oi.color,
                oi.size,
                oi.wood_type,
                MAX(oi.created_at) as last_purchased,
                COUNT(oi.id) as times_purchased,
                SUM(oi.quantity) as total_quantity
            FROM order_items oi 
            JOIN orders o ON oi.order_id = o.id 
            WHERE o.user_id = ? AND o.status != 'cancelled'
            GROUP BY oi.product_id, oi.color, oi.size, oi.wood_type
            ORDER BY last_purchased DESC
        ");
        $stmt->execute([$user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Get purchased products error: " . $e->getMessage());
        return [];
    }
}
?>