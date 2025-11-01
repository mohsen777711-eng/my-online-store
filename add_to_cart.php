<?php
// add_to_cart.php
include 'cart_functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = $_POST['product_id'] ?? '';
    $product_name = $_POST['product_name'] ?? '';
    $product_price = $_POST['product_price'] ?? 0;
    $product_image = $_POST['product_image'] ?? '';
    $product_color = $_POST['product_color'] ?? 'غير محدد';
    $product_size = $_POST['product_size'] ?? 'غير محدد';
    $product_wood = $_POST['product_wood'] ?? 'غير محدد';
    $quantity = $_POST['quantity'] ?? 1;
    
    // إضافة المنتج إلى العربة
    $result = addToCart($product_id, $product_name, $product_price, $product_image, $quantity, $product_color, $product_size, $product_wood);
    
    echo json_encode([
        'success' => $result['success'],
        'message' => $result['message'],
        'cart_count' => getCartItemCount()
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'طريقة الطلب غير مسموحة'
    ]);
}
?>