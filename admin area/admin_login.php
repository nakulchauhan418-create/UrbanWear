<?php
include('../includes/connect.php');
include('../functions/common_function.php');
ini_set('display_errors', 1);
@session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — Urban Wear</title>
    <link rel="icon" type="image/svg+xml" href="../images/favicon.svg">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <div class="uw-auth-wrapper" style="min-height: 100vh;">
        <div class="uw-auth-card">
            <a href="../index.php" class="uw-auth-brand">Urban Wear</a>
            <h1 class="uw-auth-title">Admin Login</h1>
            <p class="uw-auth-subtitle">Sign in to access the Urban Wear admin portal.</p>

            <form action="" method="post">
                <div class="form-group mb-3">
                    <label for="admin_name" class="form-label">Username</label>
                    <input type="text" id="admin_name" class="form-control" placeholder="Enter your username" required="required" name="admin_name" autocomplete="username">
                </div>

                <div class="form-group mb-4">
                    <label for="admin_password" class="form-label">Password</label>
                    <input type="password" id="admin_password" class="form-control" placeholder="Enter your password" required="required" name="admin_password" autocomplete="current-password">
                </div>

                <button type="submit" name="admin_login" class="btn uw-btn-primary uw-btn-lg w-100">
                    Sign In
                </button>
            </form>

            <div class="uw-auth-footer">
                Don't have an admin account? <a href="admin_registration.php">Register here</a>
            </div>
            <div class="text-center mt-3">
                <a href="../index.php" class="small" style="color: var(--uw-muted);">
                    <i class="fa-solid fa-arrow-left mr-1"></i> Back to Store
                </a>
            </div>
        </div>
    </div>
</body>
</html>

<?php
if (isset($_POST['admin_login'])) {
    $admin_name = $_POST['admin_name'];
    $admin_password = $_POST['admin_password'];

    $select_query = "SELECT * FROM `admin_table` WHERE admin_name='$admin_name'";
    $result = mysqli_query($con, $select_query);
    $row_count = $result ? mysqli_num_rows($result) : 0;
    $row_data = $result ? mysqli_fetch_assoc($result) : null;

    if ($row_count > 0) {
        if (password_verify($admin_password, $row_data['admin_password'])) {
            $_SESSION['admin_name'] = $admin_name;
            echo "<script>alert('Login Successful!')</script>";
            echo "<script>window.open('index.php','_self')</script>";
        } else {
            echo "<script>alert('Invalid Credentials')</script>";
        }
    } else {
        echo "<script>alert('Invalid Credentials')</script>";
    }
}
?>
