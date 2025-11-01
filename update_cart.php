<?php
include 'cart_functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = $_POST['product_id'] ?? '';
    $quantity_change = intval($_POST['quantity_change'] ?? 0);
    
    if (!empty($product_id) && isset($_SESSION['cart'][$product_id])) {
        $new_quantity = $_SESSION['cart'][$product_id]['quantity'] + $quantity_change;
        
        if ($new_quantity <= 0) {
            removeFromCart($product_id);
        } else {
            updateCartQuantity($product_id, $new_quantity);
        }
        
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false]);
    }
}
?>