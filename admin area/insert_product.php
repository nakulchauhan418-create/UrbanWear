<?php
@session_start();
if (!isset($_SESSION['admin_name'])) {
    echo "<script>window.open('admin_login.php','_self')</script>";
    exit();
}
include('../includes/connect.php');
if (isset($_POST['insert_products'])) {
    $product_title = mysqli_real_escape_string($con, $_POST['product_title']);
    $description = mysqli_real_escape_string($con, $_POST['description']);
    $product_keywords = mysqli_real_escape_string($con, $_POST['product_keywords']);
    $product_category = mysqli_real_escape_string($con, trim($_POST['product_category']));
    $product_brands = mysqli_real_escape_string($con, trim($_POST['product_brands']));
    $product_image1 = $_FILES['product_image1']['name'];
    $product_price = mysqli_real_escape_string($con, $_POST['product_price']);
    $product_quantity = mysqli_real_escape_string($con, $_POST['product_quantity']);
    $product_status = 'true';
    $temp_image1 = $_FILES['product_image1']['tmp_name'];

    if (
        $product_title == '' or $description == '' or $product_category == '' or
        $product_brands == '' or $product_price == '' or $product_image1 == ''
    ) {
        echo "<script>alert('Please fill all available fields')</script>";
    } else {
        move_uploaded_file($temp_image1, "./product_images/$product_image1");
        $insert_products = "INSERT INTO `products` (products_title, products_description, products_keywords, category_id, brand_id, products_image1, products_price, product_quantity, date, status)
        VALUES ('$product_title', '$description', '$product_keywords', '$product_category', '$product_brands', '$product_image1', '$product_price', '$product_quantity', NOW(), '$product_status')";
        $result_query = mysqli_query($con, $insert_products);
        if ($result_query) {
            echo "<script>alert('Product added successfully')</script>";
            echo "<script>window.open('index.php?view_products','_self')</script>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insert Product — Urban Wear Admin</title>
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
                <a href="index.php"><i class="fa-solid fa-arrow-left mr-1"></i> Dashboard</a>
                <span class="uw-topbar-sep">|</span>
                <a href="../index.php">View Store</a>
            </div>
        </div>
    </div>

    <!-- Clean White Admin Navbar -->
    <nav class="navbar navbar-light uw-navbar">
        <div class="uw-navbar-inner d-flex align-items-center justify-content-between">
            <a class="uw-brand" href="index.php">
                <span class="uw-brand-wordmark">Urban Wear</span>
                <span class="uw-badge" style="background: var(--uw-secondary); color: var(--uw-primary); border: 1px solid var(--uw-border-strong); margin-left: 0.25rem;">Admin</span>
            </a>
            <a href="index.php" class="btn uw-btn-secondary uw-btn-sm">
                <i class="fa-solid fa-arrow-left"></i> Back to Dashboard
            </a>
        </div>
    </nav>

    <div class="uw-page-header">
        <div class="uw-page-header-inner">
            <div>
                <span class="uw-page-eyebrow">Catalog</span>
                <h1 class="uw-page-title">Insert Product</h1>
                <p class="uw-page-subtitle">Add a new garment or accessory to the Urban Wear storefront.</p>
            </div>
        </div>
    </div>

    <main class="uw-container">
        <div class="uw-surface-card mx-auto" style="max-width: 720px;">
            <form action="" method="post" enctype="multipart/form-data">
                <div class="form-group mb-3">
                    <label for="product_title" class="form-label">Product Title</label>
                    <input type="text" name="product_title" id="product_title" class="form-control" placeholder="e.g. Tailored Linen Overshirt" autocomplete="off" required="required">
                </div>

                <div class="form-group mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea name="description" id="description" rows="3" class="form-control" placeholder="Describe the fit, fabric, and styling details" required="required"></textarea>
                </div>

                <div class="form-group mb-3">
                    <label for="product_keywords" class="form-label">Search Keywords</label>
                    <input type="text" name="product_keywords" id="product_keywords" class="form-control" placeholder="shirt, linen, minimal, summer" autocomplete="off" required="required">
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="product_category" class="form-label">Category</label>
                            <select name="product_category" id="product_category" class="form-control" required="required">
                                <option value="">Select a category</option>
                                <?php
                                $select_query = "SELECT * FROM `categories`";
                                $result_query = mysqli_query($con, $select_query);
                                while ($row = mysqli_fetch_assoc($result_query)) {
                                    $category_title = htmlspecialchars($row['category_title'], ENT_QUOTES, 'UTF-8');
                                    $category_id = $row['category_id'];
                                    echo "<option value='$category_id'>$category_title</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="product_brands" class="form-label">Brand</label>
                            <select name="product_brands" id="product_brands" class="form-control" required="required">
                                <option value="">Select a brand</option>
                                <?php
                                $select_query = "SELECT * FROM `brands`";
                                $result_query = mysqli_query($con, $select_query);
                                while ($row = mysqli_fetch_assoc($result_query)) {
                                    $brands_title = htmlspecialchars($row['brands_title'], ENT_QUOTES, 'UTF-8');
                                    $brands_id = $row['brands_id'];
                                    echo "<option value='$brands_id'>$brands_title</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="form-group mb-3">
                    <label for="product_image1" class="form-label">Product Image (4:5 portrait recommended)</label>
                    <input type="file" name="product_image1" id="product_image1" class="form-control" accept="image/*" required="required">
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group mb-4">
                            <label for="product_price" class="form-label">Price (&#8377;)</label>
                            <input type="text" name="product_price" id="product_price" class="form-control" placeholder="e.g. 2499" autocomplete="off" required="required">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group mb-4">
                            <label for="product_quantity" class="form-label">Stock Quantity</label>
                            <input type="number" name="product_quantity" id="product_quantity" class="form-control" placeholder="e.g. 25" autocomplete="off" required="required" min="0">
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-wrap align-items-center" style="gap: 0.75rem;">
                    <button type="submit" name="insert_products" class="btn uw-btn-primary uw-btn-lg">
                        <i class="fa-solid fa-plus"></i> Save Product
                    </button>
                    <a href="index.php?view_products" class="btn uw-btn-secondary uw-btn-lg">Cancel</a>
                </div>
            </form>
        </div>
    </main>

    <?php
    $base_path = '../';
    include('../includes/footer.php');
    ?>
</body>
</html>
