
<?php
require_once '../../core/core.php';
require_admin();
require_once '../../controllers/OrderController.php';

include '../layout/header.php';

$controller = new OrderController();
$orders = $controller->getAllOrders();
?>

<main class="orders-page">

    <div class="orders-header">
        <h1>Manage Orders</h1>
        <p>View customer orders and manage their delivery status.</p>
    </div>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="message success">
            <?php
            echo htmlspecialchars($_SESSION['success']);
            unset($_SESSION['success']);
            ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="message error">
            <?php
            echo htmlspecialchars($_SESSION['error']);
            unset($_SESSION['error']);
            ?>
        </div>
    <?php endif; ?>

    <section class="all-orders">

        <div class="section-heading">
            <h2>All Orders</h2>
            <span><?php echo count($orders); ?> orders</span>
        </div>

        <?php if (empty($orders)): ?>

            <div class="empty-orders">
                <h3>No orders yet</h3>
                <p>Customer orders will appear here.</p>
            </div>

        <?php else: ?>

            <div class="orders-table-wrapper">

                <table class="orders-table">

                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Invoice</th>
                            <th>Customer</th>
                            <th>Date</th>
                            <th>Total</th>
                            <th>Amount Paid</th>
                            <th>Status</th>
                            <th>Update Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($orders as $order): ?>

                            <tr>
                                <td>
                                    #<?php echo (int)$order['order_id']; ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($order['invoice_no']); ?>
                                </td>

                                <td>
                                    <strong>
                                        <?php echo htmlspecialchars($order['customer_name'] ?? 'Unknown'); ?>
                                    </strong>
                                    <br>
                                    <?php echo htmlspecialchars($order['customer_email'] ?? ''); ?>
                                    <br>
                                    <?php echo htmlspecialchars($order['customer_contact'] ?? ''); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($order['order_date']); ?>
                                </td>

                                <td>
                                    GH₵<?php echo number_format((float)$order['order_total'], 2); ?>
                                </td>

                                <td>
                                    GH₵<?php echo number_format((float)$order['amount_paid'], 2); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars(ucfirst($order['order_status'])); ?>
                                </td>

                                <td>

                                    <form action="../../actions/update_order_status_action.php" method="POST">

                                        <input
                                            type="hidden"
                                            name="order_id"
                                            value="<?php echo (int)$order['order_id']; ?>"
                                        >

                                        <select name="order_status" required>

                                            <option value="paid" <?php echo strtolower($order['order_status']) === 'paid' ? 'selected' : ''; ?>>
                                                Paid
                                            </option>

                                            <option value="processing" <?php echo strtolower($order['order_status']) === 'processing' ? 'selected' : ''; ?>>
                                                Processing
                                            </option>

                                            <option value="shipped" <?php echo strtolower($order['order_status']) === 'shipped' ? 'selected' : ''; ?>>
                                                Shipped
                                            </option>

                                            <option value="delivered" <?php echo strtolower($order['order_status']) === 'delivered' ? 'selected' : ''; ?>>
                                                Delivered
                                            </option>

                                            <option value="cancelled" <?php echo strtolower($order['order_status']) === 'cancelled' ? 'selected' : ''; ?>>
                                                Cancelled
                                            </option>

                                        </select>

                                        <button type="submit">
                                            Update
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php endif; ?>

    </section>

</main>

<?php include '../layout/footer.php'; ?>
