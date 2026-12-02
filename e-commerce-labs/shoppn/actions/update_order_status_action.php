<?php

require_once '../core/core.php';
require_admin();
require_once '../controllers/OrderController.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(base_url() . '/views/admin/orders.php');
}

$order_id = filter_input(INPUT_POST, 'order_id', FILTER_VALIDATE_INT);
$status = strtolower(trim($_POST['order_status'] ?? ''));

$allowed_statuses = [
    'paid',
    'processing',
    'shipped',
    'delivered',
    'cancelled'
];

if (!$order_id || !in_array($status, $allowed_statuses, true)) {
    $_SESSION['error'] = 'Invalid order information.';
    redirect(base_url() . '/views/admin/orders.php');
}

$controller = new OrderController();

if ($controller->updateOrderStatus($order_id, $status)) {
    $_SESSION['success'] = 'Order status updated successfully.';
} else {
    $_SESSION['error'] = 'Unable to update order status.';
}

redirect(base_url() . '/views/admin/orders.php');

?>
