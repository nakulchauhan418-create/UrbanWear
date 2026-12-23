<?php
$uw_base = isset($base_path) ? $base_path : '';
?>
<footer class="uw-footer">
    <div class="uw-footer-inner">
        <div class="uw-footer-brand">
            <a href="<?php echo $uw_base; ?>index.php" class="uw-brand">
                <span class="uw-brand-wordmark">URBAN WEAR</span>
            </a>
            <p>Modern essentials and minimal silhouettes designed for everyday versatility and lasting quality.</p>
        </div>

        <div>
            <h6>Shop</h6>
            <ul>
                <li><a href="<?php echo $uw_base; ?>index.php">New Arrivals</a></li>
                <li><a href="<?php echo $uw_base; ?>display_all.php">All Products</a></li>
                <li><a href="<?php echo $uw_base; ?>cart.php">Shopping Bag</a></li>
            </ul>
        </div>

        <div>
            <h6>Account</h6>
            <ul>
                <?php if(isset($_SESSION['username'])): ?>
                    <li><a href="<?php echo $uw_base; ?>users_area/profile.php">My Account</a></li>
                    <li><a href="<?php echo $uw_base; ?>users_area/profile.php?my_orders">Order History</a></li>
                    <li><a href="<?php echo $uw_base; ?>users_area/logout.php">Sign Out</a></li>
                <?php else: ?>
                    <li><a href="<?php echo $uw_base; ?>users_area/user_login.php">Sign In</a></li>
                    <li><a href="<?php echo $uw_base; ?>users_area/user_registration.php">Create Account</a></li>
                <?php endif; ?>
            </ul>
        </div>

        <div>
            <h6>Store</h6>
            <ul>
                <li><a href="<?php echo $uw_base; ?>admin area/admin_login.php">Admin Portal</a></li>
                <li><a href="<?php echo $uw_base; ?>users_area/checkout.php">Checkout</a></li>
            </ul>
        </div>
    </div>

    <div class="uw-footer-bottom">
        <span>&copy; <?php echo date('Y'); ?> Urban Wear. All rights reserved.</span>
        <span>Minimal Contemporary Apparel</span>
    </div>
</footer>

<button type="button" onclick="history.back()" class="go-back-btn" title="Go Back" aria-label="Go Back">
    <i class="fa-solid fa-arrow-left"></i>
</button>
