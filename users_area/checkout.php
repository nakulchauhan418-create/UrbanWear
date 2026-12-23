<?php
include('../includes/connect.php');
include_once('../functions/common_function.php');
session_start();
define('UW_CHECKOUT_EMBED', true);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout — Urban Wear</title>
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

<section class="uw-page-header">
    <div class="uw-page-header-inner">
        <div>
            <span class="uw-page-eyebrow">Secure Checkout</span>
            <h1 class="uw-page-title">Complete Your Order</h1>
            <p class="uw-page-subtitle">
                <?php echo isset($_SESSION['username']) ? 'Select your preferred payment method below.' : 'Sign in to proceed to payment.'; ?>
            </p>
        </div>
        <a href="../cart.php" class="uw-btn uw-btn-secondary uw-btn-sm">
            <i class="fa-solid fa-arrow-left"></i> Back to Bag
        </a>
    </div>
</section>

<main class="uw-container">
    <?php
    if (!isset($_SESSION['username'])) {
        include('user_login.php');
    } else {
        include('payment.php');
    }
    ?>
</main>

<?php include('../includes/footer.php'); ?>

<script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/js/bootstrap.min.js" integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6" crossorigin="anonymous"></script>
</body>
</html>
