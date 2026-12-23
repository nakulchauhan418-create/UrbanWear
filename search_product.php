<?php
include('includes/connect.php');
include('functions/common_function.php');
session_start();

if (isset($_GET['search_data_product']) && isset($_GET['search_data']) && !empty(trim($_GET['search_data']))) {
    $search_query = mysqli_real_escape_string($con, trim($_GET['search_data']));
    if (isset($_SESSION['username'])) {
        $username = $_SESSION['username'];
        $get_user = "select user_id from `user_table` where username='$username'";
        $res_user = mysqli_query($con, $get_user);
        if ($res_user && $row_user = mysqli_fetch_assoc($res_user)) {
            $user_id = $row_user['user_id'];
            $insert_q = "INSERT INTO `search_history` (user_id, search_query) VALUES ($user_id, '$search_query')";
            @mysqli_query($con, $insert_q);
        }
    } else {
        setcookie("guest_last_search", trim($_GET['search_data']), time() + (86400 * 30), "/");
    }
}
$term_display = isset($_GET['search_data']) ? htmlspecialchars(trim($_GET['search_data'])) : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search — Urban Wear</title>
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

<section class="uw-page-header">
    <div class="uw-page-header-inner">
        <div>
            <span class="uw-page-eyebrow">Search Results</span>
            <h1 class="uw-page-title">
                <?php echo $term_display ? "Results for &ldquo;$term_display&rdquo;" : "Search Catalog"; ?>
            </h1>
            <p class="uw-page-subtitle">Refine by brand or category using the filter panel.</p>
        </div>
        <a href="display_all.php" class="uw-btn uw-btn-secondary uw-btn-sm">View All Products</a>
    </div>
</section>

<main class="uw-container">
    <button class="uw-btn uw-btn-secondary uw-mobile-filter-btn" type="button" data-toggle="collapse" data-target="#sidebarFilter" aria-expanded="false" aria-controls="sidebarFilter">
        <i class="fa-solid fa-sliders"></i> Filter by Brand &amp; Category
    </button>

    <div class="uw-shop-grid">
        <aside class="uw-sidebar collapse d-lg-block" id="sidebarFilter">
            <div class="uw-filter-group">
                <div class="uw-filter-heading"><span>Categories</span></div>
                <ul class="uw-filter-list">
                    <?php getcategories(); ?>
                </ul>
            </div>

            <div class="uw-filter-group">
                <div class="uw-filter-heading"><span>Brands</span></div>
                <ul class="uw-filter-list">
                    <?php getbrands(); ?>
                </ul>
            </div>
        </aside>

        <section>
            <div class="row">
                <?php
                search_product();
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
