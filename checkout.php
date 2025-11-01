<?php
include_once 'header.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit();
}

$user = getCurrentUser();
$cart_items = getCartItems();

if (empty($cart_items)) {
    header('Location: cart.php');
    exit();
}

// معالجة إتمام الشراء
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_order'])) {
    $result = createOrder($user['id'], $cart_items);
    
    if ($result['success']) {
        $_SESSION['order_success'] = $result['message'];
        header('Location: my_orders.php');
        exit();
    } else {
        $error_message = $result['message'];
    }
}

$cart_total = getCartTotal();
?>

<section class="checkout-page">
    <div class="container">
        <div class="breadcrumb">
            <a href="index.php">الرئيسية</a> /
            <a href="cart.php">عربة التسوق</a> /
            <span>إتمام الشراء</span>
        </div>
        
        <h1 class="page-title">إتمام الشراء</h1>
        
        <?php if (isset($error_message)): ?>
            <div class="alert error"><?php echo $error_message; ?></div>
        <?php endif; ?>
        
        <div class="checkout-content">
            <div class="checkout-summary">
                <h2>ملخص الطلب</h2>
                <div class="summary-details">
                    <div class="summary-item">
                        <span>عدد المنتجات:</span>
                        <span><?php echo count($cart_items); ?></span>
                    </div>
                    <div class="summary-item">
                        <span>المجموع النهائي:</span>
                        <strong><?php echo $cart_total; ?> ريال</strong>
                    </div>
                </div>
                
                <form method="POST">
                    <button type="submit" name="confirm_order" class="btn btn-success checkout-confirm-btn">
                        ✅ تأكيد الطلب وإنشاء طلب جديد
                    </button>
                </form>
            </div>
            
            <div class="checkout-items">
                <h2>المنتجات المشترورة</h2>
                <div class="checkout-items-list">
                    <?php foreach ($cart_items as $item): ?>
                        <div class="checkout-item">
                            <img src="<?php echo $item['product_image']; ?>" alt="<?php echo $item['product_name']; ?>">
                            <div class="item-info">
                                <h4><?php echo $item['product_name']; ?></h4>
                                <p>الكمية: <?php echo $item['quantity']; ?></p>
                                <p>السعر: <?php echo $item['product_price']; ?> ريال</p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include_once 'footer.php'; ?>