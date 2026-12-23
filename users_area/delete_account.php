<?php
$username_session = $_SESSION['username'];
if (isset($_POST['delete'])) {
    $delete_query = "delete from `user_table` where username='$username_session'";
    $result = mysqli_query($con, $delete_query);
    if ($result) {
        session_destroy();
        echo "<script>alert('Account deleted successfully.')</script>";
        echo "<script>window.open('../index.php','_self')</script>";
        exit();
    }
}
if (isset($_POST['dont_delete'])) {
    echo "<script>window.open('profile.php','_self')</script>";
    exit();
}
?>

<div class="uw-surface-card text-center py-5" style="border-color: #F0C4C4;">
    <div style="width: 56px; height: 56px; border-radius: 50%; background: var(--uw-danger-bg); color: var(--uw-danger); display: flex; align-items: center; justify-content: center; font-size: 1.25rem; margin: 0 auto 1rem;">
        <i class="fa-solid fa-triangle-exclamation"></i>
    </div>
    <h3 class="mb-2" style="font-size: 1.35rem;">Delete Account</h3>
    <p class="text-muted mx-auto mb-4" style="max-width: 420px;">
        Are you sure you want to permanently delete your Urban Wear account? This action cannot be undone.
    </p>
    <form action="" method="post" class="d-flex justify-content-center flex-wrap" style="gap: 0.75rem;">
        <button type="submit" name="delete" class="btn btn-danger">Permanently Delete</button>
        <button type="submit" name="dont_delete" class="uw-btn uw-btn-secondary">Keep My Account</button>
    </form>
</div>
