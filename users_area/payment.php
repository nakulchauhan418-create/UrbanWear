<?php
include_once('../includes/connect.php');
include_once('../functions/common_function.php');
@session_start();

$user_ip = getIPAddress();
$get_user = "select * from `user_table` where user_ip='$user_ip'";
$result = mysqli_query($con, $get_user);
$run_query = $result ? mysqli_fetch_array($result) : null;
$user_id = $run_query ? $run_query['user_id'] : '';

$uw_embedded = defined('UW_CHECKOUT_EMBED');
?>
<?php if (!$uw_embedded): ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Options — Urban Wear</title>
    <link rel="icon" type="image/svg+xml" href="../images/favicon.svg">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
<?php
$base_path = '../';
include('../includes/navbar.php');
?>
<main class="uw-container">
<?php endif; ?>

<div class="text-center mb-4">
    <span class="uw-page-eyebrow">Step 2 of 2</span>
    <h2 class="uw-section-title">Select Payment Method</h2>
    <p class="text-muted small mt-1">Order Total: <strong>₹<?php total_cart_price(); ?></strong></p>
</div>

<div class="uw-payment-grid">
    <a href="https://www.paypal.com" target="_blank" rel="noopener noreferrer" class="uw-payment-card">
        <img src="../images/upi.jpg" alt="UPI / Online Payment">
        <h4 class="m-0" style="font-size: 1.05rem;">Online Payment (UPI / Card)</h4>
        <span class="text-muted small">Fast &amp; secure digital checkout</span>
        <span class="uw-btn uw-btn-secondary uw-btn-sm mt-1">Pay Online <i class="fa-solid fa-arrow-up-right-from-square"></i></span>
    </a>

    <a href="order.php?$user_id=<?php echo $user_id; ?>" class="uw-payment-card">
        <div style="width: 64px; height: 64px; border-radius: 8px; background: var(--uw-secondary); display: flex; align-items: center; justify-content: center; font-size: 1.5rem; color: var(--uw-primary);">
            <i class="fa-solid fa-money-bill-wave"></i>
        </div>
        <h4 class="m-0" style="font-size: 1.05rem;">Pay Offline / Cash on Delivery</h4>
        <span class="text-muted small">Place your order now &amp; pay on delivery</span>
        <span class="uw-btn uw-btn-primary uw-btn-sm mt-1">Confirm Order <i class="fa-solid fa-arrow-right"></i></span>
    </a>
</div>

<?php if (!$uw_embedded): ?>
</main>
<?php include('../includes/footer.php'); ?>
</body>
</html>
<?php endif; ?>
