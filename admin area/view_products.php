<?php
// Update stock logic
if (isset($_POST['update_stock'])) {
    $p_id = (int) $_POST['p_id'];
    $n_qty = max(0, (int) $_POST['new_qty']);
    mysqli_query($con, "UPDATE `products` SET product_quantity=$n_qty WHERE products_id=$p_id");
    echo "<script>window.open('index.php?view_products','_self')</script>";
}
?>

<div class="uw-section-head">
    <div>
        <h3 class="uw-section-title" style="font-size: 1.25rem;">All Products</h3>
        <p class="uw-page-subtitle mb-0">Out-of-stock items are highlighted at the top for quick restocking.</p>
    </div>
    <a href="insert_product.php" class="btn uw-btn-primary uw-btn-sm">
        <i class="fa-solid fa-plus"></i> Add Product
    </a>
</div>

<div class="uw-table-wrap">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr class="text-center">
                    <th>#</th>
                    <th class="text-left">Product</th>
                    <th>Image</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Sold</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $get_products = "SELECT * FROM `products` ORDER BY CASE WHEN product_quantity <= 0 THEN 0 ELSE 1 END, date DESC";
                $result = mysqli_query($con, $get_products);
                $number = 0;

                if ($result && mysqli_num_rows($result) > 0):
                    while ($row = mysqli_fetch_assoc($result)):
                        $product_id = $row['products_id'];
                        $product_title = htmlspecialchars($row['products_title'], ENT_QUOTES, 'UTF-8');
                        $product_image1 = $row['products_image1'];
                        $product_price = $row['products_price'];
                        $product_quantity = (int) $row['product_quantity'];
                        $status = $row['status'];
                        $number++;

                        $img_src = (strpos($product_image1, 'http') === 0) ? $product_image1 : './product_images/' . $product_image1;

                        $get_count = "SELECT * FROM `orders_pending` WHERE product_id=$product_id";
                        $result_count = mysqli_query($con, $get_count);
                        $rows_count = $result_count ? mysqli_num_rows($result_count) : 0;

                        $status_badge = ($product_quantity <= 0)
                            ? "<span class='uw-badge uw-badge-danger'>Out of Stock</span>"
                            : (($status === 'true')
                                ? "<span class='uw-badge uw-badge-paid'>Active</span>"
                                : "<span class='uw-badge uw-badge-pending'>" . htmlspecialchars(ucfirst($status), ENT_QUOTES, 'UTF-8') . "</span>");
                ?>
                <tr class="text-center">
                    <td><?php echo $number; ?></td>
                    <td class="text-left" style="max-width: 240px;">
                        <span class="font-weight-semibold" style="color: var(--uw-primary);"><?php echo $product_title; ?></span>
                    </td>
                    <td>
                        <img src="<?php echo htmlspecialchars($img_src, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo $product_title; ?>" class="product_image">
                    </td>
                    <td class="font-weight-semibold" style="font-variant-numeric: tabular-nums;">&#8377;<?php echo number_format((float) $product_price); ?></td>
                    <td>
                        <form action="" method="post" class="d-inline-flex align-items-center justify-content-center" style="gap: 0.4rem;">
                            <input type="hidden" name="p_id" value="<?php echo $product_id; ?>">
                            <input type="number" name="new_qty" class="form-control text-center font-weight-bold" value="<?php echo $product_quantity; ?>" min="0" style="width: 72px; padding: 0.35rem 0.45rem !important; <?php echo $product_quantity <= 0 ? 'border-color: var(--uw-danger) !important; color: var(--uw-danger) !important;' : ''; ?>">
                            <button type="submit" name="update_stock" class="btn uw-btn-primary uw-btn-sm" title="Save stock">
                                <i class="fa-solid fa-check"></i>
                            </button>
                        </form>
                    </td>
                    <td><?php echo $rows_count; ?></td>
                    <td><?php echo $status_badge; ?></td>
                    <td>
                        <a href="index.php?delete_product=<?php echo $product_id; ?>" class="btn btn-danger uw-btn-sm" title="Delete product" onclick="return confirm('Delete this product?');">
                            <i class="fa-solid fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php
                    endwhile;
                else:
                ?>
                <tr>
                    <td colspan="8" class="text-center py-5" style="color: var(--uw-muted);">
                        No products found yet. <a href="insert_product.php" class="font-weight-semibold" style="text-decoration: underline;">Add your first product</a>.
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
