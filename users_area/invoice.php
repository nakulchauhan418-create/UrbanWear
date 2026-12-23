<?php
include('../includes/connect.php');
include('../functions/common_function.php');
session_start();

if (!isset($_SESSION['username'])) {
    echo "<script>window.open('user_login.php','_self')</script>";
    exit();
}

if (!isset($_GET['order_id'])) {
    echo "<script>alert('Invalid request!'); window.open('profile.php?my_orders','_self');</script>";
    exit();
}

$order_id = intval($_GET['order_id']);
$username = $_SESSION['username'];

$get_user = "SELECT * FROM `user_table` WHERE username='$username'";
$result_user = mysqli_query($con, $get_user);
$user_data = mysqli_fetch_assoc($result_user);
$user_id = $user_data['user_id'];
$user_email = $user_data['user_email'];
$user_address = $user_data['user_address'];
$user_mobile = $user_data['user_mobile'];

$get_order = "SELECT * FROM `user_orders` WHERE order_id=$order_id AND user_id=$user_id";
$result_order = mysqli_query($con, $get_order);

if (mysqli_num_rows($result_order) == 0) {
    echo "<script>alert('Order not found!'); window.open('profile.php?my_orders','_self');</script>";
    exit();
}

$order_data = mysqli_fetch_assoc($result_order);
$order_status = strtolower(trim($order_data['order_status']));

if ($order_status != 'complete' && $order_status != 'completed' && $order_status != 'delivered') {
    echo "<script>alert('Invoice is only available for completed and delivered orders.'); window.open('profile.php?my_orders','_self');</script>";
    exit();
}

$invoice_number = $order_data['invoice_number'];
$amount_due = $order_data['amount_due'];
$total_products = $order_data['total_products'];
$order_date = $order_data['order_date'];
$formatted_order_date = date('d M Y, h:i A', strtotime($order_date));
$formatted_invoice_date = date('d M Y', strtotime($order_date));

$payment_mode = "Cash on Delivery";
$check_table = mysqli_query($con, "SHOW TABLES LIKE 'user_payment'");
if ($check_table && mysqli_num_rows($check_table) > 0) {
    $get_payment = "SELECT * FROM `user_payment` WHERE invoice_number=$invoice_number LIMIT 1";
    $result_payment = mysqli_query($con, $get_payment);
    if ($result_payment && mysqli_num_rows($result_payment) > 0) {
        $payment_data = mysqli_fetch_assoc($result_payment);
        $payment_mode = $payment_data['payment_mode'];
    }
}

$get_products = "SELECT op.*, p.products_title, p.products_price, p.products_image1
                 FROM `orders_pending` op
                 LEFT JOIN `products` p ON op.product_id = p.products_id
                 WHERE op.invoice_number=$invoice_number AND op.user_id=$user_id";
$result_products = mysqli_query($con, $get_products);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #<?php echo $invoice_number; ?> — Urban Wear</title>
    <link rel="icon" type="image/svg+xml" href="../images/favicon.svg">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #FAF9F6; color: #171717; min-height: 100vh; }
        h1, h2, h3, h4 { font-family: 'Manrope', sans-serif; }

        .top-bar {
            background: #FFFFFF;
            border-bottom: 1px solid #E5E5E5;
            padding: 1rem 0;
        }
        .top-bar .container { display: flex; justify-content: space-between; align-items: center; gap: 1rem; flex-wrap: wrap; }
        .btn-uw {
            display: inline-flex; align-items: center; gap: 0.45rem;
            padding: 0.55rem 1.15rem; border-radius: 6px; font-size: 0.84rem; font-weight: 600;
            text-decoration: none; cursor: pointer; border: 1px solid #171717; transition: all 0.2s ease;
        }
        .btn-uw-dark { background: #171717; color: #FFFFFF; }
        .btn-uw-dark:hover { background: #2E2E2E; color: #FFFFFF; }
        .btn-uw-light { background: #FFFFFF; color: #171717; border-color: #E5E5E5; }
        .btn-uw-light:hover { border-color: #171717; color: #171717; text-decoration: none; }

        .invoice-wrapper { max-width: 820px; margin: 2.5rem auto; padding: 0 1rem 4rem; }
        .invoice-box { background: #FFFFFF; border: 1px solid #E5E5E5; border-radius: 8px; overflow: hidden; box-shadow: 0 6px 24px rgba(23,23,23,0.05); }

        .invoice-header { background: #171717; color: #FFFFFF; padding: 2.5rem; display: flex; justify-content: space-between; align-items: flex-start; gap: 1.5rem; flex-wrap: wrap; }
        .brand h1 { font-size: 1.5rem; font-weight: 800; letter-spacing: 0.16em; text-transform: uppercase; color: #FFFFFF; }
        .brand p { font-size: 0.78rem; color: #E8E3DB; letter-spacing: 0.08em; text-transform: uppercase; margin-top: 0.25rem; }
        .title-block { text-align: right; }
        .title-block h2 { font-size: 2rem; font-weight: 700; letter-spacing: 0.12em; color: #FFFFFF; }
        .title-block span { font-size: 0.85rem; color: #E8E3DB; }

        .invoice-meta { display: flex; justify-content: space-between; gap: 1.5rem; padding: 2rem 2.5rem; background: #FAF9F6; border-bottom: 1px solid #E5E5E5; flex-wrap: wrap; }
        .meta-block h4 { font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.12em; color: #827363; margin-bottom: 0.6rem; }
        .meta-block p { font-size: 0.88rem; color: #4A4640; margin-bottom: 0.2rem; line-height: 1.55; }
        .status-paid { display: inline-flex; align-items: center; gap: 0.4rem; margin-top: 0.65rem; background: #F0F7F4; color: #22543D; border: 1px solid #C6DFD2; padding: 0.3rem 0.75rem; border-radius: 4px; font-size: 0.72rem; font-weight: 700; letter-spacing: 0.06em; text-transform: uppercase; }

        .invoice-body { padding: 2rem 2.5rem; }
        .invoice-body h3 { font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.12em; color: #827363; margin-bottom: 1rem; }
        .invoice-table { width: 100%; border-collapse: collapse; }
        .invoice-table thead th { text-align: left; font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.08em; color: #6B6B6B; padding: 0.75rem 0.5rem; border-bottom: 1px solid #171717; }
        .invoice-table tbody td { padding: 0.9rem 0.5rem; border-bottom: 1px solid #E5E5E5; font-size: 0.88rem; vertical-align: middle; }
        .product-cell { display: flex; align-items: center; gap: 0.85rem; }
        .product-cell img { width: 44px; height: 55px; object-fit: cover; border-radius: 4px; border: 1px solid #E5E5E5; }

        .invoice-totals { padding: 0.5rem 2.5rem 2rem; display: flex; justify-content: flex-end; }
        .totals-box { width: 290px; }
        .total-row { display: flex; justify-content: space-between; padding: 0.5rem 0; font-size: 0.88rem; color: #6B6B6B; border-bottom: 1px solid #E5E5E5; }
        .total-row.grand { border-bottom: none; border-top: 2px solid #171717; padding-top: 0.8rem; margin-top: 0.25rem; font-size: 1.15rem; font-weight: 700; color: #171717; font-variant-numeric: tabular-nums; }

        .invoice-footer { background: #FAF9F6; padding: 1.75rem 2.5rem; border-top: 1px solid #E5E5E5; display: flex; justify-content: space-between; gap: 1.5rem; flex-wrap: wrap; }
        .invoice-footer h4 { font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.12em; color: #827363; margin-bottom: 0.45rem; }
        .invoice-footer p { font-size: 0.82rem; color: #6B6B6B; max-width: 340px; line-height: 1.6; }

        .bottom-bar { background: #171717; color: #E8E3DB; text-align: center; padding: 0.9rem; font-size: 0.75rem; letter-spacing: 0.06em; }

        @media print {
            body { background: #FFFFFF !important; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
            .no-print { display: none !important; }
            .invoice-wrapper { margin: 0; padding: 0; max-width: 100%; }
            .invoice-box { box-shadow: none; border: none; border-radius: 0; }
        }
    </style>
</head>
<body>
<div class="top-bar no-print">
    <div class="container">
        <a href="profile.php?my_orders" class="btn-uw btn-uw-light"><i class="fa-solid fa-arrow-left"></i> Back to Orders</a>
        <div class="d-flex" style="gap: 0.6rem;">
            <button type="button" class="btn-uw btn-uw-light" onclick="window.print()"><i class="fa-solid fa-print"></i> Print</button>
            <button type="button" class="btn-uw btn-uw-dark" onclick="window.print()"><i class="fa-solid fa-download"></i> Save PDF</button>
        </div>
    </div>
</div>

<div class="invoice-wrapper">
    <div class="invoice-box">
        <div class="invoice-header">
            <div class="brand">
                <h1>URBAN WEAR</h1>
                <p>Modern Minimal Apparel</p>
            </div>
            <div class="title-block">
                <h2>INVOICE</h2>
                <span>#<?php echo $invoice_number; ?></span>
            </div>
        </div>

        <div class="invoice-meta">
            <div class="meta-block">
                <h4>Billed To</h4>
                <p><strong><?php echo htmlspecialchars($username); ?></strong></p>
                <p><?php echo htmlspecialchars($user_email); ?></p>
                <p><?php echo htmlspecialchars($user_address); ?></p>
                <p>Phone: <?php echo htmlspecialchars($user_mobile); ?></p>
            </div>
            <div class="meta-block" style="text-align: right;">
                <h4>Invoice Details</h4>
                <p><strong>Invoice No:</strong> #<?php echo $invoice_number; ?></p>
                <p><strong>Order Date:</strong> <?php echo $formatted_order_date; ?></p>
                <p><strong>Issued:</strong> <?php echo $formatted_invoice_date; ?></p>
                <div class="status-paid"><i class="fa-solid fa-check"></i> Paid &amp; Delivered</div>
            </div>
        </div>

        <div class="invoice-body">
            <h3>Order Items</h3>
            <table class="invoice-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Item</th>
                        <th>Qty</th>
                        <th>Unit Price</th>
                        <th style="text-align: right;">Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $item_num = 1;
                    $subtotal = 0;
                    if ($result_products && mysqli_num_rows($result_products) > 0) {
                        while ($product = mysqli_fetch_assoc($result_products)) {
                            $p_title = htmlspecialchars($product['products_title'] ?? 'Product');
                            $p_price = floatval($product['products_price'] ?? 0);
                            $p_qty = max(1, intval($product['quantity']));
                            $p_image = $product['products_image1'] ?? '';
                            $line_total = $p_price * $p_qty;
                            $subtotal += $line_total;
                            $img_src = (strpos($p_image, 'http') === 0) ? $p_image : "../admin area/product_images/{$p_image}";

                            echo "<tr>
                                <td>{$item_num}</td>
                                <td><div class='product-cell'>";
                            if (!empty($p_image)) {
                                echo "<img src='{$img_src}' alt='{$p_title}'>";
                            }
                            echo "<strong>{$p_title}</strong></div></td>
                                <td>{$p_qty}</td>
                                <td>₹" . number_format($p_price, 2) . "</td>
                                <td style='text-align:right;font-variant-numeric:tabular-nums;'><strong>₹" . number_format($line_total, 2) . "</strong></td>
                            </tr>";
                            $item_num++;
                        }
                    } else {
                        $subtotal = $amount_due;
                        echo "<tr>
                            <td>1</td>
                            <td><strong>Order Items ({$total_products} product(s))</strong></td>
                            <td>{$total_products}</td>
                            <td>₹" . number_format($amount_due, 2) . "</td>
                            <td style='text-align:right;'><strong>₹" . number_format($amount_due, 2) . "</strong></td>
                        </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <div class="invoice-totals">
            <div class="totals-box">
                <div class="total-row"><span>Subtotal</span><span>₹<?php echo number_format($subtotal, 2); ?></span></div>
                <div class="total-row"><span>Shipping</span><span style="color: #22543D;">Free</span></div>
                <div class="total-row"><span>Tax (0%)</span><span>₹0.00</span></div>
                <div class="total-row grand"><span>Total Paid</span><span>₹<?php echo number_format($amount_due, 2); ?></span></div>
            </div>
        </div>

        <div class="invoice-footer">
            <div>
                <h4>Note</h4>
                <p>Thank you for choosing Urban Wear. Please keep this invoice for your records.</p>
            </div>
            <div style="text-align: right;">
                <h4>Payment Method</h4>
                <p><strong><?php echo htmlspecialchars($payment_mode); ?></strong></p>
                <p style="color: #22543D; font-weight: 600;">Payment Confirmed</p>
            </div>
        </div>

        <div class="bottom-bar">
            URBAN WEAR &nbsp;|&nbsp; Invoice #<?php echo $invoice_number; ?> &nbsp;|&nbsp; Generated <?php echo date('d M Y'); ?>
        </div>
    </div>
</div>
</body>
</html>
