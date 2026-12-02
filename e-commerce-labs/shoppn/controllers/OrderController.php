<?php

require_once __DIR__ . '/../classes/OrderClass.php';

class OrderController {

    private $orderClass;

    public function __construct() {
        $this->orderClass = new OrderClass();
    }

    // GET ALL ORDERS
    public function getAllOrders() {
        return $this->orderClass->getAllOrders();
    }

    // UPDATE ORDER STATUS
    public function updateOrderStatus($order_id, $status) {
        return $this->orderClass->updateOrderStatus($order_id, $status);
    }

}
?>
