<?php
include('../includes/connect.php');
include_once('../functions/common_function.php');
@session_start();

if (isset($_POST['user_login'])) {
    $user_username = mysqli_real_escape_string($con, $_POST['user_username']);
    $user_password = $_POST['user_password'];
    $select_query = "select * from `user_table` where username='$user_username'";
    $result = mysqli_query($con, $select_query);
    $row_count = mysqli_num_rows($result);
    $row_data = mysqli_fetch_assoc($result);

    if ($row_count > 0 && password_verify($user_password, $row_data['user_password'])) {
        $_SESSION['username'] = $user_username;
        echo "<script>alert('Signed in successfully.')</script>";
        echo "<script>window.open('../index.php','_self')</script>";
        exit();
    } else {
        echo "<script>alert('Invalid username or password.')</script>";
    }
}

$uw_embedded = defined('UW_CHECKOUT_EMBED');
?>
<?php if (!$uw_embedded): ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In — Urban Wear</title>
    <link rel="icon" type="image/svg+xml" href="../images/favicon.svg">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<?php
$base_path = '../';
include('../includes/navbar.php');
?>
<?php endif; ?>

<div class="uw-auth-wrapper" style="<?php echo $uw_embedded ? 'min-height: auto; padding: 1.5rem 1rem;' : ''; ?>">
    <div class="uw-auth-card">
        <a href="../index.php" class="uw-auth-brand">URBAN WEAR</a>
        <h2 class="uw-auth-title">Welcome Back</h2>
        <p class="uw-auth-subtitle">Sign in to manage your orders, bag, and account.</p>

        <form action="" method="post">
            <div class="form-group mb-3">
                <label for="user_username">Username</label>
                <input type="text" id="user_username" class="form-control" placeholder="Enter your username" autocomplete="username" required name="user_username">
            </div>

            <div class="form-group mb-4">
                <label for="user_password">Password</label>
                <input type="password" id="user_password" class="form-control" placeholder="Enter your password" autocomplete="current-password" required name="user_password">
            </div>

            <button type="submit" class="uw-btn uw-btn-primary uw-btn-lg w-100" name="user_login">
                Sign In
            </button>
        </form>

        <div class="uw-auth-footer">
            New to Urban Wear? <a href="user_registration.php">Create an account</a>
        </div>
    </div>
</div>

<?php if (!$uw_embedded): ?>
<?php include('../includes/footer.php'); ?>
<script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/js/bootstrap.min.js" integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6" crossorigin="anonymous"></script>
</body>
</html>
<?php endif; ?>
