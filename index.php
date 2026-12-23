<?php
include('./includes/connect.php');
include('functions/common_function.php');
session_start();

// Dynamic catalog counts for editorial hero stats
$uw_prod_res = @mysqli_query($con, "SELECT COUNT(*) AS cnt FROM `products`");
$uw_prod_count = ($uw_prod_res && $r = mysqli_fetch_assoc($uw_prod_res)) ? intval($r['cnt']) : 0;
$uw_brand_res = @mysqli_query($con, "SELECT COUNT(*) AS cnt FROM `brands`");
$uw_brand_count = ($uw_brand_res && $r = mysqli_fetch_assoc($uw_brand_res)) ? intval($r['cnt']) : 0;
$uw_cat_res = @mysqli_query($con, "SELECT COUNT(*) AS cnt FROM `categories`");
$uw_cat_count = ($uw_cat_res && $r = mysqli_fetch_assoc($uw_cat_res)) ? intval($r['cnt']) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Urban Wear — Modern Minimal Apparel</title>
    <link rel="icon" type="image/svg+xml" href="./images/favicon.svg">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php
include('./includes/navbar.php');
cart();
notify_product_handler();
check_notifications();
?>

<!-- Editorial Hero Section -->
<section class="uw-hero">
    <div class="uw-hero-inner">
        <div>
            <span class="uw-hero-eyebrow">New Season &middot; Urban Wear</span>
            <h1 class="uw-hero-title">Elevated Essentials<br>for Everyday Wear.</h1>
            <p class="uw-hero-subtitle">Thoughtfully curated silhouettes crafted in neutral palettes and enduring fabrics — refined style without the noise.</p>
            <div class="uw-hero-actions">
                <a href="#collection" class="uw-btn uw-btn-primary uw-btn-lg">Shop Collection</a>
                <a href="display_all.php" class="uw-btn uw-btn-secondary uw-btn-lg">Browse All Products</a>
            </div>
        </div>
        <div class="uw-hero-stats">
            <div class="uw-hero-stat">
                <strong><?php echo $uw_prod_count; ?>+</strong>
                <span>Pieces</span>
            </div>
            <div class="uw-hero-stat">
                <strong><?php echo $uw_brand_count; ?></strong>
                <span>Brands</span>
            </div>
            <div class="uw-hero-stat">
                <strong><?php echo $uw_cat_count; ?></strong>
                <span>Categories</span>
            </div>
        </div>
    </div>
</section>

<?php display_related_search_products(); ?>

<!-- Main Storefront Grid -->
<main class="uw-container" id="collection">
    <div class="uw-section-head">
        <div>
            <span class="uw-page-eyebrow">Curated Edit</span>
            <h2 class="uw-section-title">
                <?php
                if (isset($_GET['category'])) {
                    $cid = intval($_GET['category']);
                    $cr = mysqli_query($con, "SELECT category_title FROM `categories` WHERE category_id=$cid");
                    $cname = ($cr && $row = mysqli_fetch_assoc($cr)) ? htmlspecialchars($row['category_title']) : 'Category';
                    echo $cname;
                } elseif (isset($_GET['brand'])) {
                    $bid = intval($_GET['brand']);
                    $br = mysqli_query($con, "SELECT brands_title FROM `brands` WHERE brands_id=$bid");
                    $bname = ($br && $row = mysqli_fetch_assoc($br)) ? htmlspecialchars($row['brands_title']) : 'Brand';
                    echo $bname;
                } else {
                    echo 'Featured Collection';
                }
                ?>
            </h2>
        </div>
        <div class="uw-section-meta">
            <?php if (isset($_GET['category']) || isset($_GET['brand'])): ?>
                <a href="index.php" class="uw-btn uw-btn-secondary uw-btn-sm">
                    <i class="fa-solid fa-xmark"></i> Clear Filter
                </a>
            <?php else: ?>
                <span>Showing curated apparel</span>
            <?php endif; ?>
        </div>
    </div>

    <!-- Mobile Filter Toggle -->
    <button class="uw-btn uw-btn-secondary uw-mobile-filter-btn" type="button" data-toggle="collapse" data-target="#sidebarFilter" aria-expanded="false" aria-controls="sidebarFilter">
        <i class="fa-solid fa-sliders"></i> Filter by Brand &amp; Category
    </button>

    <div class="uw-shop-grid">
        <!-- Clean Filter Sidebar -->
        <aside class="uw-sidebar collapse d-lg-block" id="sidebarFilter">
            <div class="uw-filter-group">
                <div class="uw-filter-heading">
                    <span>Categories</span>
                </div>
                <ul class="uw-filter-list">
                    <?php getcategories(); ?>
                </ul>
            </div>

            <div class="uw-filter-group">
                <div class="uw-filter-heading">
                    <span>Brands</span>
                </div>
                <ul class="uw-filter-list">
                    <?php getbrands(); ?>
                </ul>
            </div>

            <?php if (isset($_GET['category']) || isset($_GET['brand'])): ?>
                <a href="index.php" class="uw-filter-clear">
                    <i class="fa-solid fa-rotate-left"></i> Reset all filters
                </a>
            <?php endif; ?>
        </aside>

        <!-- Product Grid -->
        <section>
            <div class="row">
                <?php
                getproducts();
                get_unique_categories();
                get_unique_brands();
                ?>
            </div>
        </section>
    </div>
</main>

<?php include('./includes/footer.php'); ?>

<script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/js/bootstrap.min.js" integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6" crossorigin="anonymous"></script>
</body>
</html>
