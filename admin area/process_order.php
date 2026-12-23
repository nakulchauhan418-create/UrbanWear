<?php
$order_id = 0;
$order_status = 'pending';
$invoice_number = '';

if (isset($_GET['process_order'])) {
    $order_id = (int) $_GET['process_order'];
    $get_order = "SELECT * FROM `user_orders` WHERE order_id=$order_id";
    $result_order = mysqli_query($con, $get_order);
    if ($result_order && $row_order = mysqli_fetch_assoc($result_order)) {
        $order_status = $row_order['order_status'];
        $invoice_number = $row_order['invoice_number'];
    }
}

if (isset($_POST['update_order']) && $order_id > 0) {
    $new_status = mysqli_real_escape_string($con, $_POST['order_status']);
    $update_order = "UPDATE `user_orders` SET order_status='$new_status' WHERE order_id=$order_id";
    $result_update = mysqli_query($con, $update_order);
    if ($result_update) {
        echo "<script>alert('Order Status has been updated successfully')</script>";
        echo "<script>window.open('index.php?list_orders','_self')</script>";
    }
}
?>

<div class="uw-surface-card mx-auto" style="max-width: 520px;">
    <span class="uw-page-eyebrow">Fulfillment</span>
    <h3 class="uw-section-title mb-1" style="font-size: 1.35rem;">Process Order #<?php echo htmlspecialchars($invoice_number, ENT_QUOTES, 'UTF-8'); ?></h3>
    <p class="uw-page-subtitle mb-4">Update the current payment or shipping status for this order.</p>

    <form action="" method="post">
        <div class="form-group mb-4">
            <label for="order_status" class="form-label">Order Status</label>
            <select name="order_status" id="order_status" class="form-control">
                <option value="pending" <?php echo ($order_status == 'pending') ? 'selected' : ''; ?>>Pending</option>
                <option value="complete" <?php echo ($order_status == 'complete') ? 'selected' : ''; ?>>Complete / Paid</option>
                <option value="in process" <?php echo ($order_status == 'in process') ? 'selected' : ''; ?>>In Process</option>
                <option value="dispatch" <?php echo ($order_status == 'dispatch') ? 'selected' : ''; ?>>Dispatched</option>
                <option value="delivered" <?php echo ($order_status == 'delivered') ? 'selected' : ''; ?>>Delivered</option>
                <option value="completed" <?php echo ($order_status == 'completed') ? 'selected' : ''; ?>>Completed</option>
            </select>
        </div>
        <div class="d-flex flex-wrap" style="gap: 0.75rem;">
            <button type="submit" name="update_order" class="btn uw-btn-primary">
                <i class="fa-solid fa-check"></i> Update Order
            </button>
            <a href="index.php?list_orders" class="btn uw-btn-secondary">Back to Orders</a>
        </div>
    </form>
</div>
