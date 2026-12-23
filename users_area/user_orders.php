<?php
@session_start();
if (!isset($_SESSION['username'])) {
    echo "<script>window.open('user_login.php','_self')</script>";
    exit();
}
$username = $_SESSION['username'];
$get_user = "select * from `user_table` where username='$username'";
$result = mysqli_query($con, $get_user);
$row_fetch = mysqli_fetch_assoc($result);
$user_id = $row_fetch['user_id'];

$get_order_details = "select * from `user_orders` where user_id=$user_id ORDER BY order_date DESC";
$result_orders = mysqli_query($con, $get_order_details);
$total_orders = $result_orders ? mysqli_num_rows($result_orders) : 0;
?>

<div class="mb-3 d-flex justify-content-between align-items-end flex-wrap" style="gap: 0.5rem;">
    <div>
        <span class="uw-page-eyebrow">Purchase History</span>
        <h3 class="m-0" style="font-size: 1.35rem;">All Orders</h3>
    </div>
    <span class="small text-muted"><?php echo $total_orders; ?> order<?php echo $total_orders === 1 ? '' : 's'; ?></span>
</div>

<?php if ($total_orders > 0): ?>
<div class="uw-table-wrap">
    <div class="table-responsive">
        <table class="table align-middle text-center">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Invoice</th>
                    <th>Date</th>
                    <th>Items</th>
                    <th>Amount</th>
                    <th>Order Status</th>
                    <th>Payment</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $number = 1;
                while ($row_orders = mysqli_fetch_assoc($result_orders)) {
                    $order_id = $row_orders['order_id'];
                    $amount_due = $row_orders['amount_due'];
                    $total_products = $row_orders['total_products'];
                    $invoice_number = $row_orders['invoice_number'];
                    $order_status = strtolower(trim($row_orders['order_status']));
                    $formatted_date = date('d M Y', strtotime($row_orders['order_date']));

                    if ($order_status == 'pending') {
                        $status_badge = "<span class='uw-badge uw-badge-pending'>Pending</span>";
                        $payment_status = "<span class='uw-badge uw-badge-danger'>Unpaid</span>";
                        $action_html = "<a href='confirm_payment.php?order_id=$order_id' class='uw-btn uw-btn-primary uw-btn-sm'>Pay Now</a>";
                    } elseif (in_array($order_status, ['dispatch', 'dispatched', 'shipped', 'in process'])) {
                        $status_badge = "<span class='uw-badge uw-badge-transit'>" . ucfirst($order_status) . "</span>";
                        $payment_status = "<span class='uw-badge uw-badge-paid'>Paid</span>";
                        $action_html = "<span class='small text-muted'>In Transit</span>";
                    } elseif (in_array($order_status, ['complete', 'completed', 'delivered'])) {
                        $status_badge = "<span class='uw-badge uw-badge-paid'>Completed</span>";
                        $payment_status = "<span class='uw-badge uw-badge-paid'>Paid</span>";
                        $action_html = "<a href='invoice.php?order_id=$order_id' class='uw-btn uw-btn-secondary uw-btn-sm' target='_blank'><i class='fa-regular fa-file-lines'></i> Invoice</a>";
                    } elseif (in_array($order_status, ['cancelled', 'canceled'])) {
                        $status_badge = "<span class='uw-badge uw-badge-danger'>Cancelled</span>";
                        $payment_status = "<span class='uw-badge uw-badge-transit'>Refunded</span>";
                        $action_html = "<span class='small text-muted'>&mdash;</span>";
                    } else {
                        $status_badge = "<span class='uw-badge uw-badge-transit'>" . ucfirst($order_status) . "</span>";
                        $payment_status = "<span class='uw-badge uw-badge-pending'>Pending</span>";
                        $action_html = "<span class='small text-muted'>&mdash;</span>";
                    }

                    echo "<tr>
                        <td class='text-muted'>$number</td>
                        <td><strong>#$invoice_number</strong></td>
                        <td class='text-muted'>$formatted_date</td>
                        <td>$total_products</td>
                        <td style='font-variant-numeric: tabular-nums; font-weight: 600;'>₹" . number_format(floatval($amount_due), 2) . "</td>
                        <td>$status_badge</td>
                        <td>$payment_status</td>
                        <td>$action_html</td>
                    </tr>";
                    $number++;
                }
                ?>
            </tbody>
        </table>
    </div>
</div>
<?php else: ?>
<div class="uw-empty">
    <i class="fa-solid fa-bag-shopping"></i>
    <h4>No orders yet</h4>
    <p>You haven't placed any orders yet. Explore our latest collection to get started.</p>
    <a href="../index.php" class="uw-btn uw-btn-primary">Start Shopping</a>
</div>
<?php endif; ?>
