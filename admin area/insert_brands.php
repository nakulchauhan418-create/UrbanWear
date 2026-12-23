<?php
include('../includes/connect.php');
if (isset($_POST['insert_brands'])) {
    $brands_title = mysqli_real_escape_string($con, trim($_POST['brands_title']));
    $select_query = "SELECT * FROM `brands` WHERE brands_title='$brands_title'";
    $result_select = mysqli_query($con, $select_query);
    $number = $result_select ? mysqli_num_rows($result_select) : 0;
    if ($brands_title === '') {
        echo "<script>alert('Please enter a brand name')</script>";
    } elseif ($number > 0) {
        echo "<script>alert('This brand is already present')</script>";
    } else {
        $insert_query = "INSERT INTO `brands` (brands_title) VALUES ('$brands_title')";
        $result = mysqli_query($con, $insert_query);
        if ($result) {
            echo "<script>alert('Brand inserted successfully')</script>";
        }
    }
}
?>

<div class="uw-surface-card mx-auto" style="max-width: 560px;">
    <h3 class="uw-section-title mb-1" style="font-size: 1.35rem;">Insert Brand</h3>
    <p class="uw-page-subtitle mb-4">Add a new label or brand to your storefront filters.</p>

    <form action="" method="post">
        <div class="form-group mb-4">
            <label for="brands_title" class="form-label">Brand Name</label>
            <input type="text" id="brands_title" class="form-control" name="brands_title" placeholder="e.g. Urban Studio" aria-label="Brand name" required="required">
        </div>
        <div class="d-flex flex-wrap" style="gap: 0.75rem;">
            <button type="submit" class="btn uw-btn-primary" name="insert_brands">
                <i class="fa-solid fa-plus"></i> Insert Brand
            </button>
            <a href="index.php" class="btn uw-btn-secondary">Back to Overview</a>
        </div>
    </form>
</div>
