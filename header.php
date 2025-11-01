<?php
// header.php
include_once 'auth_functions.php';
include_once 'cart_functions.php';

$current_page = basename($_SERVER['PHP_SELF']);
$cart_count = getCartItemCount();
$user = getCurrentUser();

// الحصول على الثيم الحالي
$current_theme = 'light';
if ($user) {
    $preferences = getUserPreferences($user['id']);
    $current_theme = $preferences['theme'];
}

// معالجة تغيير الثيم
if (isset($_POST['change_theme']) && $user) {
    $new_theme = $_POST['theme'] === 'dark' ? 'dark' : 'light';
    updateUserPreferences($user['id'], $new_theme);
    $current_theme = $new_theme;
    
    // إعادة تحميل الصفحة لتطبيق الثيم الجديد
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit();
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl" data-theme="<?php echo $current_theme; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>متجرنا الإلكتروني - أفضل المنتجات بأفضل الأسعار</title>
    <link rel="stylesheet" href="style1.css">
    <style>
        /* أنماط الثيم المظلم */
        [data-theme="dark"] {
            --bg-primary: #1a1a1a;
            --bg-secondary: #2d2d2d;
            --text-primary: #ffffff;
            --text-secondary: #b0b0b0;
            --border-color: #404040;
        }

        [data-theme="dark"] body {
            background-color: var(--bg-primary);
            color: var(--text-primary);
        }

        [data-theme="dark"] .navbar {
            background: var(--bg-secondary);
        }

        [data-theme="dark"] .product-card,
        [data-theme="dark"] .auth-form,
        [data-theme="dark"] .category-filter,
        [data-theme="dark"] .cart-items,
        [data-theme="dark"] .cart-summary,
        [data-theme="dark"] .order-card,
        [data-theme="dark"] .purchased-product-card,
        [data-theme="dark"] .checkout-summary,
        [data-theme="dark"] .checkout-items {
            background: var(--bg-secondary);
            color: var(--text-primary);
            border-color: var(--border-color);
        }

        [data-theme="dark"] .form-group input {
            background: var(--bg-primary);
            color: var(--text-primary);
            border-color: var(--border-color);
        }

        [data-theme="dark"] .section-title,
        [data-theme="dark"] .page-title,
        [data-theme="dark"] .product-content h3,
        [data-theme="dark"] .category-content h3 {
            color: var(--text-primary);
        }

        [data-theme="dark"] .product-description,
        [data-theme="dark"] .category-content p,
        [data-theme="dark"] .page-subtitle {
            color: var(--text-secondary);
        }

        [data-theme="dark"] .breadcrumb a {
            color: #3498db;
        }

        [data-theme="dark"] .breadcrumb span {
            color: var(--text-primary);
        }

        [data-theme="dark"] .filter-btn {
            background: var(--bg-primary);
            color: var(--text-primary);
            border-color: var(--border-color);
        }

        [data-theme="dark"] .filter-btn.active,
        [data-theme="dark"] .filter-btn:hover {
            background: #3498db;
            color: white;
        }
    </style>
</head>
<body>
    <!-- شريط التنقل -->
    <header>
        <div class="container">
            <nav class="navbar">
                <a href="index.php" class="logo">متجر<span>نا</span></a>
                <ul class="nav-links">
                    <li><a href="index.php" class="<?php echo $current_page == 'index.php' ? 'active' : ''; ?>">الرئيسية</a></li>
                    <li><a href="categories.php" class="<?php echo $current_page == 'categories.php' ? 'active' : ''; ?>">الفئات</a></li>
                    <li><a href="products.php" class="<?php echo $current_page == 'products.php' ? 'active' : ''; ?>">المنتجات</a></li>
                    <li><a href="my_orders.php" class="<?php echo $current_page == 'my_orders.php' ? 'active' : ''; ?>">طلباتي</a></li>
                    <li><a href="../contact.php" class="<?php echo $current_page == 'contact.php' ? 'active' : ''; ?>">اتصل بنا</a></li>
                </ul>
                <div class="nav-icons">
                    <?php if ($user): ?>
                        <!-- زر تغيير الثيم -->
                        <div class="nav-icon theme-toggle">
                            <form method="POST" class="theme-form">
                                <input type="hidden" name="change_theme" value="1">
                                <input type="hidden" name="theme" value="<?php echo $current_theme === 'light' ? 'dark' : 'light'; ?>">
                                <button type="submit" class="theme-btn">
                                    <?php echo $current_theme === 'light' ? '🌙' : '☀️'; ?>
                                </button>
                            </form>
                        </div>

                        <div class="nav-icon user-menu">
                            <span>👤 <?php echo $user['name']; ?></span>
                            <div class="user-dropdown">
                                <p>مرحباً، <?php echo $user['name']; ?></p>
                                <p class="user-email"><?php echo $user['email']; ?></p>
                                <p class="theme-info">الثيم: <?php echo $current_theme === 'light' ? 'فاتح' : 'مظلم'; ?></p>
                                <a href="logout.php" class="logout-btn">تسجيل الخروج</a>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="nav-icon">
                            <a href="login.php" style="color: white; text-decoration: none;">👤 تسجيل الدخول</a>
                        </div>
                    <?php endif; ?>
                    
                    <div class="nav-icon">
                        <a href="cart.php" style="color: white; text-decoration: none;">
                            🛒
                            <span class="cart-count"><?php echo $cart_count; ?></span>
                        </a>
                    </div>
                </div>
            </nav>
        </div>
    </header>

    <!-- عرض رسائل النظام -->
    <?php if (isset($_SESSION['logout_message'])): ?>
        <div class="system-message">
            <?php echo $_SESSION['logout_message']; ?>
            <?php unset($_SESSION['logout_message']); ?>
        </div>
    <?php endif; ?>