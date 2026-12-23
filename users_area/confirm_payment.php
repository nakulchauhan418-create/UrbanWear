<?php
include('../includes/connect.php');
include_once('../functions/common_function.php');
session_start();

$invoice_number = '';
$amount_due = '';
$order_id = 0;

if (isset($_GET['order_id'])) {
    $order_id = intval($_GET['order_id']);
    $select_data = "select * from `user_orders` where order_id=$order_id";
    $result = mysqli_query($con, $select_data);
    if ($row_fetch = mysqli_fetch_assoc($result)) {
        $invoice_number = $row_fetch['invoice_number'];
        $amount_due = $row_fetch['amount_due'];
    }
}

if (isset($_POST['confirm_payment'])) {
    $invoice_number = mysqli_real_escape_string($con, $_POST['invoice_number']);
    $amount_due = floatval($_POST['amount']);
    $payment_mode = mysqli_real_escape_string($con, $_POST['payment_mode']);
    $insert_query = "insert into `user_payment` (order_id,invoice_number,amount,payment_mode) values($order_id,$invoice_number,$amount_due,'$payment_mode')";
    $result = mysqli_query($con, $insert_query);
    if ($result) {
        mysqli_query($con, "update `user_orders` set order_status='complete' where order_id=$order_id");
        echo "<script>alert('Payment confirmed successfully!')</script>";
        echo "<script>window.open('profile.php?my_orders','_self')</script>";
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirm Payment — Urban Wear</title>
    <link rel="icon" type="image/svg+xml" href="../images/favicon.svg">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<?php
$base_path = '../';
include('../includes/navbar.php');
?>

<div class="uw-auth-wrapper">
    <div class="uw-auth-card">
        <span class="uw-auth-brand">URBAN WEAR</span>
        <h2 class="uw-auth-title">Confirm Payment</h2>
        <p class="uw-auth-subtitle">Review your invoice amount and choose a payment mode.</p>

        <form action="" method="post">
            <div class="form-group mb-3">
                <label for="invoice_number">Invoice Number</label>
                <input type="text" id="invoice_number" class="form-control" name="invoice_number" value="<?php echo htmlspecialchars($invoice_number); ?>" required>
            </div>
            <div class="form-group mb-3">
                <label for="amount">Amount Due (₹)</label>
                <input type="text" id="amount" class="form-control" name="amount" value="<?php echo htmlspecialchars($amount_due); ?>" required>
            </div>
            <div class="form-group mb-4">
                <label for="payment_mode">Payment Mode</label>
                <select name="payment_mode" id="payment_mode" class="form-control" required>
                    <option value="Cash on delivery">Cash on Delivery</option>
                    <option value="UPI">UPI</option>
                    <option value="Net Banking">Net Banking</option>
                </select>
            </div>
            <button type="submit" class="uw-btn uw-btn-primary uw-btn-lg w-100" name="confirm_payment">
                Confirm Payment
            </button>
        </form>
    </div>
</div>

<?php include('../includes/footer.php'); ?>
</body>
</html>
