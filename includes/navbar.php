<?php
$uw_base = isset($base_path) ? $base_path : '';
$uw_current = basename($_SERVER['PHP_SELF']);
?>
<!-- Top Utility Bar -->
<div class="uw-topbar">
    <div class="uw-topbar-inner">
        <span class="uw-topbar-promo">Complimentary shipping on all Urban Wear orders</span>
        <div class="uw-topbar-links">
            <?php if(!isset($_SESSION['username'])): ?>
                <span>Welcome, Guest</span>
                <span class="uw-topbar-sep">|</span>
                <a href="<?php echo $uw_base; ?>users_area/user_login.php">Sign In</a>
                <span class="uw-topbar-sep">|</span>
                <a href="<?php echo $uw_base; ?>users_area/user_registration.php">Register</a>
            <?php else: ?>
                <span>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                <span class="uw-topbar-sep">|</span>
                <a href="<?php echo $uw_base; ?>users_area/profile.php">Account</a>
                <span class="uw-topbar-sep">|</span>
                <a href="<?php echo $uw_base; ?>users_area/logout.php">Logout</a>
            <?php endif; ?>
            <span class="uw-topbar-sep">|</span>
            <a href="<?php echo $uw_base; ?>admin area/admin_login.php">
                <i class="fa-solid fa-shield-halved mr-1"></i>Admin
            </a>
        </div>
    </div>
</div>

<!-- Main Clean White Navigation Bar -->
<nav class="navbar navbar-expand-lg uw-navbar">
    <div class="uw-navbar-inner d-flex align-items-center justify-content-between flex-wrap">
        <a href="<?php echo $uw_base; ?>index.php" class="uw-brand">
            <span class="uw-brand-wordmark">URBAN WEAR</span>
        </a>

        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#urbanWearNav" aria-controls="urbanWearNav" aria-expanded="false" aria-label="Toggle navigation">
            <i class="fa-solid fa-bars"></i>
        </button>

        <div class="collapse navbar-collapse" id="urbanWearNav">
            <ul class="navbar-nav uw-nav-links mx-lg-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?php echo ($uw_current === 'index.php') ? 'is-active' : ''; ?>" href="<?php echo $uw_base; ?>index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($uw_current === 'display_all.php') ? 'is-active' : ''; ?>" href="<?php echo $uw_base; ?>display_all.php">Shop All</a>
                </li>
                <?php if(isset($_SESSION['username'])): ?>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($uw_current === 'profile.php') ? 'is-active' : ''; ?>" href="<?php echo $uw_base; ?>users_area/profile.php">My Account</a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($uw_current === 'user_registration.php') ? 'is-active' : ''; ?>" href="<?php echo $uw_base; ?>users_area/user_registration.php">Register</a>
                    </li>
                <?php endif; ?>
            </ul>

            <div class="d-flex flex-column flex-lg-row align-items-stretch align-items-lg-center" style="gap: 0.75rem;">
                <form class="uw-search-form" action="<?php echo $uw_base; ?>search_product.php" method="get">
                    <input
                        class="uw-search-input"
                        type="search"
                        placeholder="Search products..."
                        aria-label="Search products"
                        name="search_data"
                        value="<?php echo isset($_GET['search_data']) ? htmlspecialchars($_GET['search_data']) : ''; ?>"
                    >
                    <button type="submit" class="uw-search-btn" name="search_data_product" value="search">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </button>
                </form>

                <a href="<?php echo $uw_base; ?>cart.php" class="uw-cart-link" title="View Shopping Bag">
                    <i class="fa-solid fa-bag-shopping"></i>
                    <span class="uw-cart-badge"><?php cart_items(); ?></span>
                    <span class="uw-cart-total">₹<?php total_cart_price(); ?></span>
                </a>
            </div>
        </div>
    </div>
</nav>
