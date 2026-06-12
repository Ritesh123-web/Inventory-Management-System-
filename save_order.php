<?php
session_start();
include "config/db.php";
require_once "includes/activity_logger.php";

/* READ JSON DATA */
$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['cart']) || !isset($data['grandTotal']) || !isset($data['customer_name'])) {
    echo "Invalid data";
    exit;
}

$cart = $data['cart'];
$grandTotal = (float)$data['grandTotal'];
$customerName = mysqli_real_escape_string($conn, $data['customer_name']);

/* INSERT ORDER */
$orderQuery = "
    INSERT INTO orders (customer_name, total_amount, status)
    VALUES ('$customerName', $grandTotal, 'Pending')
";

if (!mysqli_query($conn, $orderQuery)) {
    echo "Order insert failed: " . mysqli_error($conn);
    exit;
}

$orderId = mysqli_insert_id($conn);

/* DECREASE PRODUCT STOCK */
foreach ($cart as $item) {

    $name = mysqli_real_escape_string($conn, $item['name']);
    $qty  = (int)$item['qty'];

    mysqli_query($conn, "
        UPDATE products
        SET quantity = quantity - $qty
        WHERE product_name = '$name'
    ");
}

log_activity($conn, "Added order #$orderId for $customerName");

echo "Order Saved Successfully";
?>
