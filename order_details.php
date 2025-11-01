<?php
include_once 'header.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit();
}

if (!isset($_GET['id'])) {
    header('Location: my_orders.php');
    exit();
}

$order_id = $_GET['id'];
$user = getCurrentUser();
$order_details = getOrderDetails($order_id, $user['id']);

if (empty($order_details)) {
    header('Location: my_orders.php');
    exit();
}

// أول عنصر يحتوي على معلومات الطلب
$order_info = $order_details[0];
?>

<section class="order-details-page">
    <div class="container">
        <div class="breadcrumb">
            <a href="index.php">الرئيسية</a> /
            <a href="my_orders.php">طلباتي</a> /
            <span>تفاصيل الطلب</span>
        </div>
        
        <div class="order-details-header">
            <h1 class="page-title">تفاصيل الطلب #<?php echo $order_info['order_number']; ?></h1>
            <div class="order-summary">
                <div class="summary-item">
                    <span>تاريخ الطلب:</span>
                    <strong><?php echo date('Y/m/d - h:i A', strtotime($order_info['created_at'])); ?></strong>
                </div>
                <div class="summary-item">
                    <span>الحالة:</span>
                    <span class="status-badge status-<?php echo $order_info['status']; ?>">
                        <?php 
                        $status_text = [
                            'pending' => 'قيد الانتظار',
                            'confirmed' => 'تم التأكيد',
                            'shipped' => 'تم الشحن',
                            'delivered' => 'تم التسليم',
                            'cancelled' => 'ملغي'
                        ];
                        echo $status_text[$order_info['status']];
                        ?>
                    </span>
                </div>
                <div class="summary-item">
                    <span>المجموع:</span>
                    <strong><?php echo $order_info['total_amount']; ?> ريال</strong>
                </div>
            </div>
        </div>
        
        <div class="order-items-section">
            <h2>المنتجات المشترورة</h2>
            <div class="order-items-list">
                <?php foreach ($order_details as $item): ?>
                    <div class="order-item-card">
                        <div class="item-image">
                            <img src="<?php echo $item['product_image']; ?>" alt="<?php echo $item['product_name']; ?>">
                        </div>
                        <div class="item-details">
                            <h3><?php echo $item['product_name']; ?></h3>
                            <p class="item-price">السعر: <?php echo $item['product_price']; ?> ريال</p>
                            <p class="item-quantity">الكمية: <?php echo $item['quantity']; ?></p>
                            <p class="item-total">المجموع: <?php echo $item['product_price'] * $item['quantity']; ?> ريال</p>
                            
                            <?php if ($item['color'] !== 'غير محدد'): ?>
                                <p class="item-spec">اللون: <?php echo $item['color']; ?></p>
                            <?php endif; ?>
                            
                            <?php if ($item['size'] !== 'غير محدد'): ?>
                                <p class="item-spec">المقاس: <?php echo $item['size']; ?></p>
                            <?php endif; ?>
                            
                            <?php if ($item['wood_type'] !== 'غير محدد'): ?>
                                <p class="item-spec">نوع الخشب: <?php echo $item['wood_type']; ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        
        <div class="order-actions">
            <a href="my_orders.php" class="btn btn-outline">← العودة إلى الطلبات</a>
            <button onclick="window.print()" class="btn">🖨️ طباعة الطلب</button>
        </div>
    </div>
</section>

<?php include_once 'footer.php'; ?>