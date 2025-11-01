<?php
include 'cart_functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (clearCart()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false]);
    }
}
?>