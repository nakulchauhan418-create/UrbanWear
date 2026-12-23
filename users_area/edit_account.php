<?php
if (isset($_GET['edit_account'])) {
    $user_session_name = $_SESSION['username'];
    $select_query = "select * from `user_table` where username='$user_session_name'";
    $result_query = mysqli_query($con, $select_query);
    $row_fetch = mysqli_fetch_assoc($result_query);
    $user_id = $row_fetch['user_id'];
    $username = $row_fetch['username'];
    $user_email = $row_fetch['user_email'];
    $user_address = $row_fetch['user_address'];
    $user_mobile = $row_fetch['user_mobile'];
    $current_user_image = $row_fetch['user_image'];
}

if (isset($_POST['user_update'])) {
    $update_id = intval($user_id);
    $new_username = mysqli_real_escape_string($con, $_POST['user_username']);
    $new_email = mysqli_real_escape_string($con, $_POST['user_email']);
    $new_address = mysqli_real_escape_string($con, $_POST['user_address']);
    $new_mobile = mysqli_real_escape_string($con, $_POST['user_mobile']);

    $new_image = $_FILES['user_image']['name'];
    $user_image_tmp = $_FILES['user_image']['tmp_name'];

    if (!empty($new_image)) {
        move_uploaded_file($user_image_tmp, "./user_images/$new_image");
        $final_image = $new_image;
    } else {
        $final_image = $current_user_image;
    }

    $update_data = "update `user_table` set username='$new_username',user_email='$new_email',user_image='$final_image',user_address='$new_address',user_mobile='$new_mobile' where user_id=$update_id";
    $result_query_update = mysqli_query($con, $update_data);
    if ($result_query_update) {
        echo "<script>alert('Account updated successfully. Please sign in again.')</script>";
        echo "<script>window.open('logout.php','_self')</script>";
        exit();
    }
}
?>

<div class="uw-surface-card">
    <div class="mb-4 pb-3" style="border-bottom: 1px solid var(--uw-border);">
        <span class="uw-page-eyebrow">Profile Settings</span>
        <h3 class="m-0" style="font-size: 1.35rem;">Edit Account</h3>
    </div>

    <form action="" method="post" enctype="multipart/form-data">
        <div class="row">
            <div class="col-md-6 form-group mb-3">
                <label>Username</label>
                <input type="text" class="form-control" name="user_username" value="<?php echo htmlspecialchars($username); ?>" required>
            </div>
            <div class="col-md-6 form-group mb-3">
                <label>Email Address</label>
                <input type="email" class="form-control" name="user_email" value="<?php echo htmlspecialchars($user_email); ?>" required>
            </div>
        </div>

        <div class="form-group mb-3">
            <label>Profile Photo</label>
            <div class="d-flex align-items-center" style="gap: 1rem;">
                <img src="./user_images/<?php echo htmlspecialchars($current_user_image); ?>" alt="Current avatar" style="width: 56px; height: 56px; border-radius: 50%; object-fit: cover; border: 1px solid var(--uw-border);">
                <input type="file" class="form-control" name="user_image" accept="image/*">
            </div>
        </div>

        <div class="form-group mb-3">
            <label>Shipping Address</label>
            <input type="text" class="form-control" name="user_address" value="<?php echo htmlspecialchars($user_address); ?>" required>
        </div>

        <div class="form-group mb-4">
            <label>Mobile Number</label>
            <input type="text" class="form-control" name="user_mobile" value="<?php echo htmlspecialchars($user_mobile); ?>" required>
        </div>

        <button type="submit" class="uw-btn uw-btn-primary" name="user_update">
            Save Changes
        </button>
    </form>
</div>
