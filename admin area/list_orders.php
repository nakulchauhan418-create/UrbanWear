<div class="uw-section-head">
    <div>
        <h3 class="uw-section-title" style="font-size: 1.25rem;">All Orders</h3>
        <p class="uw-page-subtitle mb-0">Review placed orders and update fulfillment status.</p>
    </div>
</div>

<div class="uw-table-wrap">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr class="text-center">
                    <th>#</th>
                    <th>Invoice Number</th>
                    <th>Amount Due</th>
                    <th>Items</th>
                    <th>Order Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $get_orders = "SELECT * FROM `user_orders` ORDER BY order_date DESC";
                $result = mysqli_query($con, $get_orders);
                $number = 0;

                if ($result && mysqli_num_rows($result) > 0):
                    while ($row = mysqli_fetch_assoc($result)):
                        $order_id = $row['order_id'];
                        $amount_due = $row['amount_due'];
                        $total_products = $row['total_products'];
                        $invoice_number = htmlspecialchars($row['invoice_number'], ENT_QUOTES, 'UTF-8');
                        $order_date = $row['order_date'];
                        $order_status = strtolower(trim($row['order_status']));
                        $number++;

                        if ($order_status === 'pending') {
                            $status_display = 'Pending';
                            $badge_class = 'uw-badge-pending';
                        } elseif ($order_status === 'complete' || $order_status === 'completed' || $order_status === 'delivered') {
                            $status_display = ($order_status === 'complete') ? 'Complete / Paid' : ucfirst($order_status);
                            $badge_class = 'uw-badge-paid';
                        } elseif ($order_status === 'in process' || $order_status === 'dispatch') {
                            $status_display = ucfirst($order_status);
                            $badge_class = 'uw-badge-transit';
                        } else {
                            $status_display = ucfirst($order_status);
                            $badge_class = 'uw-badge-pending';
                        }
                ?>
                <tr class="text-center">
                    <td><?php echo $number; ?></td>
                    <td class="font-weight-semibold">#<?php echo $invoice_number; ?></td>
                    <td style="font-variant-numeric: tabular-nums;">&#8377;<?php echo number_format((float) $amount_due); ?></td>
                    <td><?php echo $total_products; ?></td>
                    <td style="color: var(--uw-muted);"><?php echo htmlspecialchars($order_date, ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><span class="uw-badge <?php echo $badge_class; ?>"><?php echo htmlspecialchars($status_display, ENT_QUOTES, 'UTF-8'); ?></span></td>
                    <td>
                        <a href="index.php?process_order=<?php echo $order_id; ?>" class="btn uw-btn-secondary uw-btn-sm">
                            <i class="fa-solid fa-pen-to-square"></i> Process
                        </a>
                    </td>
                </tr>
                <?php
                    endwhile;
                else:
                ?>
                <tr>
                    <td colspan="7" class="text-center py-5" style="color: var(--uw-muted);">
                        No customer orders have been placed yet.
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
