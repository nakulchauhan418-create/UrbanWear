<?php
include('../includes/connect.php');
include('../functions/common_function.php');
session_start();
if (!isset($_SESSION['username'])) {
    echo "<script>window.open('user_login.php','_self')</script>";
    exit();
}

$username = $_SESSION['username'];
$user_res = mysqli_query($con, "select * from `user_table` where username='$username'");
$user_row = mysqli_fetch_assoc($user_res);
$user_img = $user_row['user_image'] ?? '';
$user_email_display = $user_row['user_email'] ?? '';

$active_tab = 'pending';
if (isset($_GET['edit_account'])) $active_tab = 'edit';
elseif (isset($_GET['my_orders'])) $active_tab = 'orders';
elseif (isset($_GET['delete_account'])) $active_tab = 'delete';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Account — Urban Wear</title>
    <link rel="icon" type="image/svg+xml" href="../images/favicon.svg">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<?php
$base_path = '../';
include('../includes/navbar.php');
cart();
?>

<section class="uw-page-header">
    <div class="uw-page-header-inner">
        <div>
            <span class="uw-page-eyebrow">Member Dashboard</span>
            <h1 class="uw-page-title">My Account</h1>
            <p class="uw-page-subtitle">Manage your orders, profile details, and account preferences.</p>
        </div>
        <a href="../display_all.php" class="uw-btn uw-btn-secondary uw-btn-sm">Browse Catalog</a>
    </div>
</section>

<main class="uw-container">
    <div class="uw-profile-grid">
        <aside class="uw-profile-sidebar">
            <img src="user_images/<?php echo htmlspecialchars($user_img); ?>" class="uw-profile-avatar" alt="<?php echo htmlspecialchars($username); ?>">
            <h4 class="mb-0" style="font-size: 1.05rem;"><?php echo htmlspecialchars($username); ?></h4>
            <p class="text-muted small mb-0"><?php echo htmlspecialchars($user_email_display); ?></p>

            <nav class="uw-profile-nav">
                <a href="profile.php" class="<?php echo $active_tab === 'pending' ? 'active' : ''; ?>">
                    <i class="fa-regular fa-clock"></i> Pending Orders
                </a>
                <a href="profile.php?my_orders" class="<?php echo $active_tab === 'orders' ? 'active' : ''; ?>">
                    <i class="fa-solid fa-box"></i> Order History
                </a>
                <a href="profile.php?edit_account" class="<?php echo $active_tab === 'edit' ? 'active' : ''; ?>">
                    <i class="fa-regular fa-user"></i> Edit Account
                </a>
                <a href="profile.php?delete_account" class="danger <?php echo $active_tab === 'delete' ? 'active' : ''; ?>">
                    <i class="fa-regular fa-trash-can"></i> Delete Account
                </a>
                <a href="logout.php" class="danger">
                    <i class="fa-solid fa-right-from-bracket"></i> Sign Out
                </a>
            </nav>
        </aside>

        <section>
            <?php
            get_user_order_details();
            if (isset($_GET['edit_account'])) {
                include('edit_account.php');
            }
            if (isset($_GET['my_orders'])) {
                include('user_orders.php');
            }
            if (isset($_GET['delete_account'])) {
                include('delete_account.php');
            }
            ?>
        </section>
    </div>
</main>

<?php include('../includes/footer.php'); ?>

<script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/js/bootstrap.min.js" integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6" crossorigin="anonymous"></script>
</body>
</html>
