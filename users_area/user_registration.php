<?php
session_start();
include('../includes/connect.php');
include_once('../functions/common_function.php');

if (isset($_POST['user_register'])) {
    $user_username = mysqli_real_escape_string($con, $_POST['user_username']);
    $user_email = mysqli_real_escape_string($con, $_POST['user_email']);
    $user_password = $_POST['user_password'];
    $hash_password = password_hash($user_password, PASSWORD_DEFAULT);
    $conf_user_password = $_POST['conf_user_password'];
    $user_address = mysqli_real_escape_string($con, $_POST['user_address']);
    $user_contact = mysqli_real_escape_string($con, $_POST['user_contact']);
    $user_image = $_FILES['user_image1']['name'];
    $user_image_tmp = $_FILES['user_image1']['tmp_name'];
    $user_ip = getIPAddress();

    $select_query = "select * from `user_table` where username='$user_username' or user_email='$user_email'";
    $result = mysqli_query($con, $select_query);
    $rows_count = mysqli_num_rows($result);
    if ($rows_count > 0) {
        echo "<script>alert('Username or email already exists. Please try another.')</script>";
    } elseif ($user_password != $conf_user_password) {
        echo "<script>alert('Passwords do not match.')</script>";
    } else {
        move_uploaded_file($user_image_tmp, "./user_images/$user_image");
        $insert_query = "insert into `user_table` (username,user_email,user_password,user_image,user_ip,user_address,user_mobile) values('$user_username','$user_email','$hash_password','$user_image','$user_ip','$user_address','$user_contact')";
        $sql_execute = mysqli_query($con, $insert_query);
        if ($sql_execute) {
            $_SESSION['username'] = $user_username;
            $select_cart_items = "select * from `cart_detalis` where ip_address='$user_ip'";
            $result_cart = mysqli_query($con, $select_cart_items);
            $cart_rows = mysqli_num_rows($result_cart);
            if ($cart_rows > 0) {
                echo "<script>alert('Account created! You have items waiting in your bag.')</script>";
                echo "<script>window.open('checkout.php','_self')</script>";
            } else {
                echo "<script>alert('Account created successfully!')</script>";
                echo "<script>window.open('../index.php','_self')</script>";
            }
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account — Urban Wear</title>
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

<div class="uw-auth-wrapper">
    <div class="uw-auth-card wide">
        <a href="../index.php" class="uw-auth-brand">URBAN WEAR</a>
        <h2 class="uw-auth-title">Create Account</h2>
        <p class="uw-auth-subtitle">Join Urban Wear for faster checkout, order tracking, and restock alerts.</p>

        <form action="" method="post" enctype="multipart/form-data">
            <div class="row">
                <div class="col-md-6 form-group mb-3">
                    <label for="user_username">Username</label>
                    <input type="text" id="user_username" class="form-control" placeholder="Choose a username" autocomplete="off" required name="user_username">
                </div>
                <div class="col-md-6 form-group mb-3">
                    <label for="user_email">Email</label>
                    <input type="email" id="user_email" class="form-control" placeholder="you@example.com" autocomplete="off" required name="user_email">
                </div>
            </div>

            <div class="form-group mb-3">
                <label for="user_image1">Profile Photo</label>
                <input type="file" id="user_image1" class="form-control" required name="user_image1" accept="image/*">
            </div>

            <div class="row">
                <div class="col-md-6 form-group mb-3">
                    <label for="user_password">Password</label>
                    <input type="password" id="user_password" class="form-control" placeholder="Create password" autocomplete="off" required name="user_password">
                </div>
                <div class="col-md-6 form-group mb-3">
                    <label for="conf_user_password">Confirm Password</label>
                    <input type="password" id="conf_user_password" class="form-control" placeholder="Repeat password" autocomplete="off" required name="conf_user_password">
                </div>
            </div>

            <div class="form-group mb-3">
                <label for="user_address">Shipping Address</label>
                <input type="text" id="user_address" class="form-control" placeholder="Street, city, postal code" autocomplete="off" required name="user_address">
            </div>

            <div class="form-group mb-4">
                <label for="user_contact">Mobile Number</label>
                <input type="text" id="user_contact" class="form-control" placeholder="10-digit phone number" autocomplete="off" required name="user_contact">
            </div>

            <button type="submit" class="uw-btn uw-btn-primary uw-btn-lg w-100" name="user_register">
                Create Account
            </button>
        </form>

        <div class="uw-auth-footer">
            Already have an account? <a href="user_login.php">Sign in</a>
        </div>
    </div>
</div>

<?php include('../includes/footer.php'); ?>
<script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/js/bootstrap.min.js" integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6" crossorigin="anonymous"></script>
</body>
</html>
