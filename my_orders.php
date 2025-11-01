<?php
include_once 'header.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit();
}

$user = getCurrentUser();
$user_id = $user['id'];

// جلب الطلبات والمنتجات المشترورة
$orders = getUserOrders($user_id);
$purchased_products = getPurchasedProducts($user_id);

// تحديد التبويب الحالي
$current_tab = isset($_GET['tab']) ? $_GET['tab'] : 'orders';
?>

<section class="orders-page">
    <div class="container">
        <div class="breadcrumb">
            <a href="index.php">الرئيسية</a> /
            <span>طلباتي</span>
        </div>
        
        <h1 class="page-title">طلباتي والمنتجات المشترورة</h1>
        
        <!-- تبويبات الصفحة -->
        <div class="orders-tabs">
            <a href="my_orders.php?tab=orders" class="orders-tab <?php echo $current_tab === 'orders' ? 'active' : ''; ?>">
                📦 طلباتي
            </a>
            <a href="my_orders.php?tab=products" class="orders-tab <?php echo $current_tab === 'products' ? 'active' : ''; ?>">
                🛍️ المنتجات المشترورة
            </a>
        </div>
        
        <div class="orders-content">
            <?php if ($current_tab === 'orders'): ?>
                <!-- قسم الطلبات -->
                <div class="orders-section active">
                    <h2>تاريخ الطلبات</h2>
                    
                    <?php if (empty($orders)): ?>
                        <div class="empty-orders">
                            <div class="empty-icon">📦</div>
                            <h3>لا توجد طلبات سابقة</h3>
                            <p>لم تقم بأي عمليات شراء حتى الآن</p>
                            <a href="products.php" class="btn">تسوق الآن</a>
                        </div>
                    <?php else: ?>
                        <div class="orders-list">
                            <?php foreach ($orders as $order): ?>
                                <div class="order-card">
                                    <div class="order-header">
                                        <div class="order-info">
                                            <h3>طلب #<?php echo $order['order_number']; ?></h3>
                                            <p class="order-date">تاريخ الطلب: <?php echo date('Y/m/d', strtotime($order['created_at'])); ?></p>
                                        </div>
                                        <div class="order-status">
                                            <span class="status-badge status-<?php echo $order['status']; ?>">
                                                <?php 
                                                $status_text = [
                                                    'pending' => 'قيد الانتظار',
                                                    'confirmed' => 'تم التأكيد',
                                                    'shipped' => 'تم الشحن',
                                                    'delivered' => 'تم التسليم',
                                                    'cancelled' => 'ملغي'
                                                ];
                                                echo $status_text[$order['status']];
                                                ?>
                                            </span>
                                        </div>
                                    </div>
                                    
                                    <div class="order-details">
                                        <div class="order-amount">
                                            <strong>المجموع: <?php echo $order['total_amount']; ?> ريال</strong>
                                        </div>
                                        <div class="order-items-count">
                                            عدد المنتجات: <?php echo $order['total_items']; ?>
                                        </div>
                                    </div>
                                    
                                    <div class="order-actions">
                                        <a href="order_details.php?id=<?php echo $order['id']; ?>" class="btn btn-outline">عرض التفاصيل</a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
                
            <?php else: ?>
                <!-- قسم المنتجات المشترورة -->
                <div class="orders-section active">
                    <h2>المنتجات التي قمت بشرائها</h2>
                    
                    <?php if (empty($purchased_products)): ?>
                        <div class="empty-orders">
                            <div class="empty-icon">🛍️</div>
                            <h3>لا توجد منتجات مشترورة</h3>
                            <p>لم تقم بشراء أي منتجات حتى الآن</p>
                            <a href="products.php" class="btn">تسوق الآن</a>
                        </div>
                    <?php else: ?>
                        <div class="purchased-products-grid">
                            <?php foreach ($purchased_products as $product): ?>
                                <div class="purchased-product-card">
                                    <div class="product-image">
                                        <img src="<?php echo $product['product_image']; ?>" alt="<?php echo $product['product_name']; ?>">
                                    </div>
                                    <div class="product-info">
                                        <h3><?php echo $product['product_name']; ?></h3>
                                        <p class="product-price">السعر: <?php echo $product['product_price']; ?> ريال</p>
                                        
                                        <?php if ($product['color'] !== 'غير محدد'): ?>
                                            <p class="product-spec">اللون: <?php echo $product['color']; ?></p>
                                        <?php endif; ?>
                                        
                                        <?php if ($product['size'] !== 'غير محدد'): ?>
                                            <p class="product-spec">المقاس: <?php echo $product['size']; ?></p>
                                        <?php endif; ?>
                                        
                                        <?php if ($product['wood_type'] !== 'غير محدد'): ?>
                                            <p class="product-spec">نوع الخشب: <?php echo $product['wood_type']; ?></p>
                                        <?php endif; ?>
                                        
                                        <div class="purchase-stats">
                                            <span class="stat">تم الشراء <?php echo $product['times_purchased']; ?> مرات</span>
                                            <span class="stat">الكمية الإجمالية: <?php echo $product['total_quantity']; ?></span>
                                            <span class="stat">آخر شراء: <?php echo date('Y/m/d', strtotime($product['last_purchased'])); ?></span>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include_once 'footer.php'; ?>