<?php
include('../includes/connect.php');
include('../functions/common_function.php');
ini_set('display_errors', 1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Registration — Urban Wear</title>
    <link rel="icon" type="image/svg+xml" href="../images/favicon.svg">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <div class="uw-auth-wrapper" style="min-height: 100vh;">
        <div class="uw-auth-card">
            <a href="../index.php" class="uw-auth-brand">Urban Wear</a>
            <h1 class="uw-auth-title">Admin Registration</h1>
            <p class="uw-auth-subtitle">Create an administrator account for Urban Wear.</p>

            <form action="" method="post">
                <div class="form-group mb-3">
                    <label for="admin_name" class="form-label">Username</label>
                    <input type="text" id="admin_name" class="form-control" placeholder="Enter your username" required="required" name="admin_name" autocomplete="username">
                </div>

                <div class="form-group mb-3">
                    <label for="admin_email" class="form-label">Email</label>
                    <input type="email" id="admin_email" class="form-control" placeholder="Enter your email" required="required" name="admin_email" autocomplete="email">
                </div>

                <div class="form-group mb-3">
                    <label for="admin_password" class="form-label">Password</label>
                    <input type="password" id="admin_password" class="form-control" placeholder="Enter your password" required="required" name="admin_password" autocomplete="new-password">
                </div>

                <div class="form-group mb-4">
                    <label for="confirm_password" class="form-label">Confirm Password</label>
                    <input type="password" id="confirm_password" class="form-control" placeholder="Confirm your password" required="required" name="confirm_password" autocomplete="new-password">
                </div>

                <button type="submit" name="admin_registration" class="btn uw-btn-primary uw-btn-lg w-100">
                    Create Admin Account
                </button>
            </form>

            <div class="uw-auth-footer">
                Already have an account? <a href="admin_login.php">Login here</a>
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
if (isset($_POST['admin_registration'])) {
    $admin_name = $_POST['admin_name'];
    $admin_email = $_POST['admin_email'];
    $admin_password = $_POST['admin_password'];
    $hash_password = password_hash($admin_password, PASSWORD_DEFAULT);
    $confirm_password = $_POST['confirm_password'];

    // Check for existing user
    $select_query = "SELECT * FROM `admin_table` WHERE admin_name='$admin_name' OR admin_email='$admin_email'";
    $result = mysqli_query($con, $select_query);
    $rows_count = $result ? mysqli_num_rows($result) : 0;
    if ($rows_count > 0) {
        echo "<script>alert('Internal Username and Email already exist!')</script>";
    } else if ($admin_password != $confirm_password) {
        echo "<script>alert('Passwords do not match')</script>";
    } else {
        $insert_query = "INSERT INTO `admin_table` (admin_name, admin_email, admin_password) VALUES ('$admin_name', '$admin_email', '$hash_password')";
        $sql_execute = mysqli_query($con, $insert_query);
        if ($sql_execute) {
            echo "<script>alert('Data inserted successfully')</script>";
            echo "<script>window.open('admin_login.php', '_self')</script>";
        }
    }
}
?>
