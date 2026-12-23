<?php
include('../includes/connect.php');
if (isset($_POST['insert_cat'])) {
    $category_title = mysqli_real_escape_string($con, trim($_POST['cat_title']));
    $select_query = "SELECT * FROM `categories` WHERE category_title='$category_title'";
    $result_select = mysqli_query($con, $select_query);
    $number = $result_select ? mysqli_num_rows($result_select) : 0;
    if ($category_title === '') {
        echo "<script>alert('Please enter a category name')</script>";
    } elseif ($number > 0) {
        echo "<script>alert('This category is already present')</script>";
    } else {
        $insert_query = "INSERT INTO `categories` (category_title) VALUES ('$category_title')";
        $result = mysqli_query($con, $insert_query);
        if ($result) {
            echo "<script>alert('Category inserted successfully')</script>";
        }
    }
}
?>

<div class="uw-surface-card mx-auto" style="max-width: 560px;">
    <h3 class="uw-section-title mb-1" style="font-size: 1.35rem;">Insert Category</h3>
    <p class="uw-page-subtitle mb-4">Add a new product category to organize your catalog.</p>

    <form action="" method="post">
        <div class="form-group mb-4">
            <label for="cat_title" class="form-label">Category Name</label>
            <input type="text" id="cat_title" class="form-control" name="cat_title" placeholder="e.g. Outerwear" aria-label="Category name" required="required">
        </div>
        <div class="d-flex flex-wrap" style="gap: 0.75rem;">
            <button type="submit" class="btn uw-btn-primary" name="insert_cat">
                <i class="fa-solid fa-plus"></i> Insert Category
            </button>
            <a href="index.php" class="btn uw-btn-secondary">Back to Overview</a>
        </div>
    </form>
</div>
