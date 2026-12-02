
<?php

require_once __DIR__ . '/../core/db_class.php';

class OrderClass extends Database {

    // Get all orders with customer and payment information.
    public function getAllOrders() {

        $sql = "SELECT
                    o.order_id,
                    o.invoice_no,
                    o.order_date,
                    o.order_status,
                    c.customer_name,
                    c.customer_email,
                    c.customer_contact,
                    COALESCE(
                        SUM(od.qty * p.product_price), 0
                    ) AS order_total,
                    (
                        SELECT COALESCE(SUM(pay.amt), 0)
                        FROM payment pay
                        WHERE pay.order_id = o.order_id
                    ) AS amount_paid
                FROM orders o
                LEFT JOIN customer c
                    ON o.customer_id = c.customer_id
                LEFT JOIN orderdetails od
                    ON o.order_id = od.order_id
                LEFT JOIN products p
                    ON od.product_id = p.product_id
                GROUP BY
                    o.order_id,
                    o.invoice_no,
                    o.order_date,
                    o.order_status,
                    c.customer_name,
                    c.customer_email,
                    c.customer_contact
                ORDER BY o.order_id DESC";

        $result = $this->conn->query($sql);

        if (!$result) {
            error_log($this->conn->error);
            return [];
        }

        return $result->fetch_all(MYSQLI_ASSOC);
    }


    // Update an order's status.
    public function updateOrderStatus($order_id, $status) {

        $sql = "UPDATE orders
                SET order_status = ?
                WHERE order_id = ?";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("si", $status, $order_id);

        $success = $stmt->execute();

        $stmt->close();

        return $success;
    }

}
?>
