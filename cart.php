<?php
include('includes/connect.php');
include('functions/common_function.php');
session_start();

$get_ip_add = getIPAddress();

// Handle Update Cart / Remove / Continue Shopping BEFORE output
if (isset($_POST['continue_shopping'])) {
    echo "<script>window.open('index.php','_self')</script>";
    exit();
}

if (isset($_POST['update_cart'])) {
    $cart_check = mysqli_query($con, "SELECT * FROM `cart_detalis` WHERE ip_address='$get_ip_add'");
    $limit_hit = false;
    while ($crow = mysqli_fetch_assoc($cart_check)) {
        $pid = intval($crow['product_id']);
        $field = 'qty_' . $pid;
        if (isset($_POST[$field])) {
            $qty = max(1, intval($_POST[$field]));
            $pq = mysqli_query($con, "SELECT product_quantity FROM `products` WHERE products_id=$pid");
            $prow = mysqli_fetch_assoc($pq);
            $stock = isset($prow['product_quantity']) ? intval($prow['product_quantity']) : 10;
            if ($stock > 0 && $qty > $stock) {
                $qty = $stock;
                $limit_hit = true;
            }
            mysqli_query($con, "UPDATE `cart_detalis` SET quantity=$qty WHERE ip_address='$get_ip_add' AND product_id=$pid");
        }
    }
    if ($limit_hit) {
        echo "<script>alert('Some quantities were adjusted to available stock limits.');</script>";
    }
    echo "<script>window.open('cart.php', '_self')</script>";
    exit();
}

if (isset($_POST['remove_cart']) && isset($_POST['removeitem']) && is_array($_POST['removeitem'])) {
    foreach ($_POST['removeitem'] as $remove_id) {
        $rid = intval($remove_id);
        mysqli_query($con, "DELETE FROM `cart_detalis` WHERE ip_address='$get_ip_add' AND product_id=$rid");
    }
    echo "<script>window.open('cart.php','_self')</script>";
    exit();
}

// Gather cart items once for clean rendering
$cart_items_list = [];
$total_price = 0;
$cart_query = "SELECT * FROM `cart_detalis` WHERE ip_address='$get_ip_add'";
$result = mysqli_query($con, $cart_query);
if ($result) {
    while ($row = mysqli_fetch_array($result)) {
        $product_id = intval($row['product_id']);
        $cart_qty = ($row['quantity'] == 0) ? 1 : intval($row['quantity']);
        $select_products = "SELECT * FROM `products` WHERE products_id='$product_id'";
        $result_products = mysqli_query($con, $select_products);
        if ($row_product = mysqli_fetch_array($result_products)) {
            $product_stock = isset($row_product['product_quantity']) ? intval($row_product['product_quantity']) : 10;
            if ($cart_qty > $product_stock && $product_stock > 0) {
                $cart_qty = $product_stock;
            }
            $unit_price = floatval($row_product['products_price']);
            $line_total = $unit_price * $cart_qty;
            $total_price += $line_total;
            $cart_items_list[] = [
                'id' => $product_id,
                'title' => $row_product['products_title'],
                'image' => $row_product['products_image1'],
                'unit_price' => $unit_price,
                'qty' => $cart_qty,
                'stock' => $product_stock,
                'line_total' => $line_total
            ];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Bag — Urban Wear</title>
    <link rel="icon" type="image/svg+xml" href="./images/favicon.svg">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php
include('./includes/navbar.php');
cart();
?>

<section class="uw-page-header">
    <div class="uw-page-header-inner">
        <div>
            <span class="uw-page-eyebrow">Your Selection</span>
            <h1 class="uw-page-title">Shopping Bag</h1>
            <p class="uw-page-subtitle"><?php echo count($cart_items_list); ?> item<?php echo count($cart_items_list) === 1 ? '' : 's'; ?> currently in your bag.</p>
        </div>
        <a href="display_all.php" class="uw-btn uw-btn-secondary uw-btn-sm">Continue Shopping</a>
    </div>
</section>

<main class="uw-container">
    <?php if (count($cart_items_list) === 0): ?>
        <div class="uw-empty">
            <i class="fa-solid fa-bag-shopping"></i>
            <h4>Your shopping bag is empty</h4>
            <p>Discover curated apparel and add your favorite pieces to begin checkout.</p>
            <a href="index.php" class="uw-btn uw-btn-primary uw-btn-lg">Shop Collection</a>
        </div>
    <?php else: ?>
        <form action="" method="post">
            <div class="uw-cart-layout">
                <!-- Bag Items Table -->
                <div class="uw-table-wrap">
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th class="text-center">Unit Price</th>
                                    <th class="text-center">Quantity</th>
                                    <th class="text-right">Total</th>
                                    <th class="text-center">Select</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($cart_items_list as $item):
                                    $img_src = (strpos($item['image'], 'http') === 0)
                                        ? $item['image']
                                        : './admin area/product_images/' . $item['image'];
                                ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center" style="gap: 1rem;">
                                            <a href="product_details.php?product_id=<?php echo $item['id']; ?>">
                                                <img src="<?php echo $img_src; ?>" alt="<?php echo htmlspecialchars($item['title']); ?>" class="cart_img">
                                            </a>
                                            <div>
                                                <a href="product_details.php?product_id=<?php echo $item['id']; ?>" class="font-weight-semibold" style="color: var(--uw-primary); font-weight: 600;">
                                                    <?php echo htmlspecialchars($item['title']); ?>
                                                </a>
                                                <div class="small text-muted">In stock: <?php echo $item['stock']; ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center" style="font-variant-numeric: tabular-nums;">
                                        ₹<?php echo number_format($item['unit_price'], 2); ?>
                                    </td>
                                    <td class="text-center">
                                        <input
                                            type="number"
                                            min="1"
                                            max="<?php echo max(1, $item['stock']); ?>"
                                            name="qty_<?php echo $item['id']; ?>"
                                            value="<?php echo $item['qty']; ?>"
                                            class="form-control text-center mx-auto"
                                            style="width: 76px; padding: 0.4rem !important;"
                                        >
                                    </td>
                                    <td class="text-right font-weight-bold" style="font-variant-numeric: tabular-nums;">
                                        ₹<?php echo number_format($item['line_total'], 2); ?>
                                    </td>
                                    <td class="text-center">
                                        <input type="checkbox" name="removeitem[]" value="<?php echo $item['id']; ?>" aria-label="Select to remove" style="width: 16px; height: 16px; accent-color: #171717; cursor: pointer;">
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex flex-wrap justify-content-between align-items-center p-3" style="border-top: 1px solid var(--uw-border); background: var(--uw-bg); gap: 0.75rem;">
                        <button type="submit" name="remove_cart" class="btn btn-danger uw-btn-sm">
                            <i class="fa-regular fa-trash-can"></i> Remove Selected
                        </button>
                        <button type="submit" name="update_cart" class="uw-btn uw-btn-secondary uw-btn-sm">
                            <i class="fa-solid fa-rotate"></i> Update Quantities
                        </button>
                    </div>
                </div>

                <!-- Order Summary Card -->
                <aside class="uw-summary-card">
                    <h4 class="mb-3" style="font-size: 1.05rem;">Order Summary</h4>
                    <div class="uw-summary-row">
                        <span>Subtotal</span>
                        <span style="color: var(--uw-primary); font-weight: 500;">₹<?php echo number_format($total_price, 2); ?></span>
                    </div>
                    <div class="uw-summary-row">
                        <span>Shipping</span>
                        <span style="color: var(--uw-success); font-weight: 500;">Complimentary</span>
                    </div>
                    <div class="uw-summary-row total">
                        <span>Total</span>
                        <span>₹<?php echo number_format($total_price, 2); ?></span>
                    </div>

                    <a href="./users_area/checkout.php" class="uw-btn uw-btn-primary uw-btn-lg w-100 mt-4">
                        Proceed to Checkout <i class="fa-solid fa-arrow-right"></i>
                    </a>
                    <button type="submit" name="continue_shopping" class="uw-btn uw-btn-secondary w-100 mt-2">
                        Continue Shopping
                    </button>
                </aside>
            </div>
        </form>
    <?php endif; ?>
</main>

<?php include('./includes/footer.php'); ?>

<script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/js/bootstrap.min.js" integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6" crossorigin="anonymous"></script>
</body>
</html>
