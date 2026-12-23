<?php
@session_start();
if (!isset($_SESSION['admin_name'])) {
    echo "<script>window.open('admin_login.php','_self')</script>";
    exit();
}
include('../includes/connect.php');
include('../functions/common_function.php');

// Fetching statistics for the dashboard
$get_products_query = "SELECT * FROM `products`";
$result_products_count = mysqli_query($con, $get_products_query);
$count_products = $result_products_count ? mysqli_num_rows($result_products_count) : 0;

$get_categories_query = "SELECT * FROM `categories`";
$result_categories_count = mysqli_query($con, $get_categories_query);
$count_categories = $result_categories_count ? mysqli_num_rows($result_categories_count) : 0;

$get_brands_query = "SELECT * FROM `brands`";
$result_brands_count = mysqli_query($con, $get_brands_query);
$count_brands = $result_brands_count ? mysqli_num_rows($result_brands_count) : 0;

$count_users = 0;
$get_users_query = "SELECT * FROM `user_table`";
$result_users_count = @mysqli_query($con, $get_users_query);
if ($result_users_count) {
    $count_users = mysqli_num_rows($result_users_count);
}

$count_orders = 0;
$result_orders_count = @mysqli_query($con, "SELECT * FROM `user_orders`");
if ($result_orders_count) {
    $count_orders = mysqli_num_rows($result_orders_count);
}

$admin_display_name = htmlspecialchars($_SESSION['admin_name'] ?? 'Admin', ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard — Urban Wear</title>
    <link rel="icon" type="image/svg+xml" href="../images/favicon.svg">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <!-- Top Utility Bar -->
    <div class="uw-topbar">
        <div class="uw-topbar-inner">
            <span class="uw-topbar-promo">Urban Wear Management Console</span>
            <div class="uw-topbar-links">
                <span><i class="fa-solid fa-user-shield mr-1"></i> Signed in as <?php echo $admin_display_name; ?></span>
                <span class="uw-topbar-sep">|</span>
                <a href="../index.php"><i class="fa-solid fa-arrow-up-right-from-square mr-1"></i> View Store</a>
            </div>
        </div>
    </div>

    <!-- Clean White Admin Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light uw-navbar">
        <div class="uw-navbar-inner d-flex align-items-center justify-content-between flex-wrap">
            <a class="uw-brand" href="index.php">
                <span class="uw-brand-wordmark">Urban Wear</span>
                <span class="uw-badge" style="background: var(--uw-secondary); color: var(--uw-primary); border: 1px solid var(--uw-border-strong); margin-left: 0.25rem;">Admin</span>
            </a>

            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#uwAdminNav" aria-controls="uwAdminNav" aria-expanded="false" aria-label="Toggle navigation">
                <i class="fa-solid fa-bars"></i>
            </button>

            <div class="collapse navbar-collapse justify-content-end" id="uwAdminNav">
                <ul class="navbar-nav uw-nav-links align-items-lg-center">
                    <li class="nav-item">
                        <a href="index.php" class="nav-link <?php echo empty($_GET) ? 'is-active' : ''; ?>">Overview</a>
                    </li>
                    <li class="nav-item">
                        <a href="index.php?view_products" class="nav-link <?php echo isset($_GET['view_products']) ? 'is-active' : ''; ?>">Products</a>
                    </li>
                    <li class="nav-item">
                        <a href="index.php?insert_category" class="nav-link <?php echo isset($_GET['insert_category']) ? 'is-active' : ''; ?>">Categories</a>
                    </li>
                    <li class="nav-item">
                        <a href="index.php?insert_brands" class="nav-link <?php echo isset($_GET['insert_brands']) ? 'is-active' : ''; ?>">Brands</a>
                    </li>
                    <li class="nav-item">
                        <a href="index.php?list_orders" class="nav-link <?php echo (isset($_GET['list_orders']) || isset($_GET['process_order'])) ? 'is-active' : ''; ?>">Orders</a>
                    </li>
                    <li class="nav-item ml-lg-2 mt-2 mt-lg-0">
                        <a href="admin_logout.php" class="btn btn-danger uw-btn-sm">
                            <i class="fa-solid fa-right-from-bracket"></i> Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Page Header -->
    <div class="uw-page-header">
        <div class="uw-page-header-inner">
            <div>
                <span class="uw-page-eyebrow">Admin Portal</span>
                <h1 class="uw-page-title">
                    <?php
                    if (isset($_GET['view_products'])) {
                        echo 'Products Inventory';
                    } elseif (isset($_GET['insert_category'])) {
                        echo 'Insert Category';
                    } elseif (isset($_GET['insert_brands'])) {
                        echo 'Insert Brand';
                    } elseif (isset($_GET['list_orders'])) {
                        echo 'Customer Orders';
                    } elseif (isset($_GET['process_order'])) {
                        echo 'Process Order';
                    } else {
                        echo 'Dashboard Overview';
                    }
                    ?>
                </h1>
                <p class="uw-page-subtitle">Manage catalog inventory, categories, brands, and customer orders.</p>
            </div>
            <div class="d-flex flex-wrap" style="gap: 0.65rem;">
                <a href="insert_product.php" class="btn uw-btn-primary">
                    <i class="fa-solid fa-plus"></i> Add Product
                </a>
                <a href="../index.php" class="btn uw-btn-secondary">
                    <i class="fa-solid fa-store"></i> Storefront
                </a>
            </div>
        </div>
    </div>

    <!-- Main Admin Content -->
    <main class="uw-container">
        <!-- Quick Navigation Tabs -->
        <div class="d-flex flex-wrap mb-4" style="gap: 0.6rem;">
            <a href="index.php" class="btn <?php echo empty($_GET) ? 'uw-btn-primary' : 'uw-btn-secondary'; ?> uw-btn-sm">
                <i class="fa-solid fa-gauge-high"></i> Overview
            </a>
            <a href="insert_product.php" class="btn uw-btn-secondary uw-btn-sm">
                <i class="fa-solid fa-plus-circle"></i> Insert Product
            </a>
            <a href="index.php?view_products" class="btn <?php echo isset($_GET['view_products']) ? 'uw-btn-primary' : 'uw-btn-secondary'; ?> uw-btn-sm">
                <i class="fa-solid fa-shirt"></i> View / Delete Products
            </a>
            <a href="index.php?insert_category" class="btn <?php echo isset($_GET['insert_category']) ? 'uw-btn-primary' : 'uw-btn-secondary'; ?> uw-btn-sm">
                <i class="fa-solid fa-tags"></i> Insert Categories
            </a>
            <a href="index.php?insert_brands" class="btn <?php echo isset($_GET['insert_brands']) ? 'uw-btn-primary' : 'uw-btn-secondary'; ?> uw-btn-sm">
                <i class="fa-solid fa-copyright"></i> Insert Brands
            </a>
            <a href="index.php?list_orders" class="btn <?php echo (isset($_GET['list_orders']) || isset($_GET['process_order'])) ? 'uw-btn-primary' : 'uw-btn-secondary'; ?> uw-btn-sm">
                <i class="fa-solid fa-boxes-packing"></i> All Orders (<?php echo $count_orders; ?>)
            </a>
        </div>

        <?php if (empty($_GET)): ?>
            <div class="row mb-4">
                <div class="col-sm-6 col-lg-3 mb-3">
                    <div class="uw-stat-card">
                        <div>
                            <h5>Categories</h5>
                            <h2><?php echo $count_categories; ?></h2>
                        </div>
                        <span class="uw-stat-icon"><i class="fa-solid fa-tags"></i></span>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3 mb-3">
                    <div class="uw-stat-card">
                        <div>
                            <h5>Brands</h5>
                            <h2><?php echo $count_brands; ?></h2>
                        </div>
                        <span class="uw-stat-icon"><i class="fa-solid fa-copyright"></i></span>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3 mb-3">
                    <div class="uw-stat-card">
                        <div>
                            <h5>Products</h5>
                            <h2><?php echo $count_products; ?></h2>
                        </div>
                        <span class="uw-stat-icon"><i class="fa-solid fa-shirt"></i></span>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3 mb-3">
                    <div class="uw-stat-card">
                        <div>
                            <h5>Registered Users</h5>
                            <h2><?php echo $count_users; ?></h2>
                        </div>
                        <span class="uw-stat-icon"><i class="fa-solid fa-users"></i></span>
                    </div>
                </div>
            </div>

            <div class="uw-surface-card">
                <div class="uw-section-head mb-3 pb-3">
                    <div>
                        <h3 class="uw-section-title" style="font-size: 1.2rem;">Quick Actions</h3>
                        <p class="uw-page-subtitle mb-0">Jump directly into common catalog and fulfillment tasks.</p>
                    </div>
                </div>
                <div class="d-flex flex-wrap" style="gap: 0.75rem;">
                    <a href="index.php?view_products" class="btn uw-btn-primary">
                        <i class="fa-solid fa-list"></i> Manage Products
                    </a>
                    <a href="index.php?list_orders" class="btn uw-btn-secondary">
                        <i class="fa-solid fa-boxes-packing"></i> Review Orders
                    </a>
                    <a href="insert_product.php" class="btn uw-btn-secondary">
                        <i class="fa-solid fa-plus"></i> Add New Product
                    </a>
                    <a href="index.php?insert_category" class="btn uw-btn-secondary">
                        <i class="fa-solid fa-tags"></i> New Category
                    </a>
                    <a href="index.php?insert_brands" class="btn uw-btn-secondary">
                        <i class="fa-solid fa-copyright"></i> New Brand
                    </a>
                </div>
            </div>
        <?php endif; ?>

        <?php
        if (isset($_GET['insert_category'])) {
            include('insert_categories.php');
        }
        if (isset($_GET['insert_brands'])) {
            include('insert_brands.php');
        }
        if (isset($_GET['view_products'])) {
            include('view_products.php');
        }
        if (isset($_GET['delete_product'])) {
            include('delete_product.php');
        }
        if (isset($_GET['list_payments'])) {
            include('list_payments.php');
        }
        if (isset($_GET['list_users'])) {
            include('list_users.php');
        }
        if (isset($_GET['list_orders'])) {
            include('list_orders.php');
        }
        if (isset($_GET['process_order'])) {
            include('process_order.php');
        }
        ?>
    </main>

    <?php
    $base_path = '../';
    include('../includes/footer.php');
    ?>

    <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/js/bootstrap.min.js" integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6" crossorigin="anonymous"></script>
</body>
</html>
