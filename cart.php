<?php include 'header.php'; ?>

<section class="cart-page">
    <div class="container">
        <div class="breadcrumb">
            <a href="index.php">الرئيسية</a> /
            <span>عربة التسوق</span>
        </div>
        
        <h1 class="page-title">عربة التسوق</h1>
        
        <?php if (empty($_SESSION['cart'])): ?>
             <!-- زر إتمام الشراء -->
    <div class="checkout-section">
        <form method="POST" action="checkout.php">
            <button type="submit" class="btn checkout-btn" name="checkout">
                ✅ إتمام الشراء وإنشاء طلب
            </button>
        </form>
    </div>
            <div class="empty-cart">
                <div class="empty-cart-icon">🛒</div>
                <h2>عربة التسوق فارغة</h2>
                <p>لم تقم بإضافة أي منتجات إلى عربة التسوق بعد</p>
                <a href="categories.php" class="btn">تصفح المنتجات</a>
            </div>
        <?php else: ?>
            <div class="cart-content">
                <div class="cart-items">
                    <?php foreach ($_SESSION['cart'] as $product_id => $item): ?>
                        <div class="cart-item" data-product-id="<?php echo $product_id; ?>">
                            <div class="cart-item-image">
                                <img src="<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>">
                            </div>
                            <div class="cart-item-details">
                                <h3><?php echo $item['name']; ?></h3>
                                <p class="cart-item-price"><?php echo $item['price']; ?> ريال</p>
                            </div>
                            <div class="cart-item-quantity">
                                <button class="quantity-btn minus-btn" onclick="updateQuantity('<?php echo $product_id; ?>', -1)">-</button>
                                <span class="quantity"><?php echo $item['quantity']; ?></span>
                                <button class="quantity-btn plus-btn" onclick="updateQuantity('<?php echo $product_id; ?>', 1)">+</button>
                            </div>
                            <div class="cart-item-total">
                                <span><?php echo $item['price'] * $item['quantity']; ?> ريال</span>
                            </div>
                            <button class="remove-btn" onclick="removeItem('<?php echo $product_id; ?>')">🗑️</button>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="cart-item-details">
                    <h3><?php echo $item['name']; ?></h3>
                    <?php if (isset($item['color']) && $item['color'] !== 'غير محدد'): ?>
                        <p class="cart-item-spec">اللون: <?php echo $item['color']; ?></p>
                     <?php endif; ?>
                     <?php if (isset($item['size']) && $item['size'] !== 'غير محدد'): ?>
                        <p class="cart-item-spec">المقاس: <?php echo $item['size']; ?></p>
                    <?php endif; ?>
                    <p class="cart-item-price"><?php echo $item['price']; ?> ريال</p>
                </div>
                <div class="cart-summary">
                    <h3>ملخص الطلب</h3>
                    <div class="summary-row">
                        <span>عدد المنتجات:</span>
                        <span><?php echo getCartItemCount(); ?></span>
                    </div>
                    <div class="summary-row">
                        <span>الإجمالي:</span>
                        <span><?php echo getCartTotal(); ?> ريال</span>
                    </div>
                    <div class="summary-row total">
                        <span>المجموع النهائي:</span>
                        <span><?php echo getCartTotal(); ?> ريال</span>
                    </div>
                    <a href="checkout.php" class="btn checkout-btn">إتمام الشراء</a>
                    <button class="btn clear-cart-btn" onclick="clearCart()">تفريغ العربة</button>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<script>
function updateQuantity(productId, change) {
    fetch('update_cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `product_id=${encodeURIComponent(productId)}&quantity_change=${change}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    });
}

function removeItem(productId) {
    if (confirm('هل تريد إزالة هذا المنتج من العربة؟')) {
        fetch('remove_from_cart.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `product_id=${encodeURIComponent(productId)}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            }
        });
    }
}

function clearCart() {
    if (confirm('هل تريد تفريغ عربة التسوق بالكامل؟')) {
        fetch('clear_cart.php', {
            method: 'POST'
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            }
        });
    }
}
</script>

<?php include 'footer.php'; ?>