<?php
// Reusable minimal 4:5 Urban Wear product card renderer
function render_product_card($row, $col_class = 'col-12 col-sm-6 col-lg-4 mb-4') {
    $product_id = $row['products_id'];
    $products_title = $row['products_title'];
    $safe_title = htmlspecialchars($products_title, ENT_QUOTES);
    $products_description = $row['products_description'];
    $safe_desc = htmlspecialchars($products_description, ENT_QUOTES);
    $products_image1 = $row['products_image1'];
    $products_price = $row['products_price'];
    $product_quantity = isset($row['product_quantity']) ? intval($row['product_quantity']) : 10;

    $img_src = (strpos($products_image1, "http") === 0)
        ? $products_image1
        : "./admin area/product_images/" . $products_image1;

    $stock_badge = "";
    if ($product_quantity <= 0) {
        $stock_badge = "<span class='uw-stock-pill out'>Sold Out</span>";
        $action_html = "<button disabled class='uw-btn uw-btn-secondary uw-btn-sm w-100'>Out of Stock</button>";
        if (isset($_SESSION['username'])) {
            $action_html .= "<a href='index.php?notify_product=$product_id' class='uw-btn uw-btn-accent uw-btn-sm w-100 mt-2'>Notify Me</a>";
        }
        $actions_wrap = "<div class='uw-product-actions single'>$action_html</div>";
    } else {
        if ($product_quantity < 5) {
            $stock_badge = "<span class='uw-stock-pill low'>Only $product_quantity left</span>";
        }
        $actions_wrap = "
            <div class='uw-product-actions'>
                <a href='index.php?add_to_cart=$product_id' class='uw-btn uw-btn-primary uw-btn-sm'>
                    <i class='fa-solid fa-bag-shopping'></i> Add to Bag
                </a>
                <a href='product_details.php?product_id=$product_id' class='uw-btn uw-btn-secondary uw-btn-sm' title='View details'>
                    View
                </a>
            </div>";
    }

    echo "
    <div class='$col_class'>
        <article class='uw-product-card'>
            <a href='product_details.php?product_id=$product_id' class='uw-product-media'>
                $stock_badge
                <img src='$img_src' alt='$safe_title' loading='lazy'>
            </a>
            <div class='uw-product-body'>
                <a href='product_details.php?product_id=$product_id'>
                    <h5 class='uw-product-title'>$safe_title</h5>
                </a>
                <p class='uw-product-desc'>$safe_desc</p>
                <div class='uw-product-price'>₹" . number_format(floatval($products_price)) . "</div>
                $actions_wrap
            </div>
        </article>
    </div>";
}

function getproducts() {
    global $con;
    if (!isset($_GET['category']) && !isset($_GET['brand'])) {
        $select_query = "select * from `products` order by rand()";
        $result_query = mysqli_query($con, $select_query);
        if (!$result_query || mysqli_num_rows($result_query) === 0) {
            echo "<div class='col-12'><div class='uw-empty'><i class='fa-solid fa-shirt'></i><h4>No products available</h4><p>Please check back shortly for new arrivals.</p></div></div>";
            return;
        }
        while ($row = mysqli_fetch_assoc($result_query)) {
            render_product_card($row);
        }
    }
}

// Getting all products
function get_all_products() {
    global $con;
    if (!isset($_GET['category']) && !isset($_GET['brand'])) {
        $select_query = "select * from `products` order by rand()";
        $result_query = mysqli_query($con, $select_query);
        if (!$result_query || mysqli_num_rows($result_query) === 0) {
            echo "<div class='col-12'><div class='uw-empty'><i class='fa-solid fa-shirt'></i><h4>No products available</h4><p>Check back soon for new collections.</p></div></div>";
            return;
        }
        while ($row = mysqli_fetch_assoc($result_query)) {
            render_product_card($row);
        }
    }
}

function get_unique_categories() {
    global $con;
    if (isset($_GET['category'])) {
        $category_id = intval($_GET['category']);
        $select_query = "select * from `products` where category_id=$category_id";
        $result_query = mysqli_query($con, $select_query);
        $num_of_rows = $result_query ? mysqli_num_rows($result_query) : 0;
        if ($num_of_rows == 0) {
            echo "<div class='col-12'><div class='uw-empty'><i class='fa-regular fa-folder-open'></i><h4>No items in this category</h4><p>Try exploring another category or browse the full catalog.</p><a href='display_all.php' class='uw-btn uw-btn-primary'>View All Products</a></div></div>";
            return;
        }
        while ($row = mysqli_fetch_assoc($result_query)) {
            render_product_card($row);
        }
    }
}

// For brands
function get_unique_brands() {
    global $con;
    if (isset($_GET['brand'])) {
        $brands_id = intval($_GET['brand']);
        $select_query = "select * from `products` where brand_id=$brands_id";
        $result_query = mysqli_query($con, $select_query);
        $num_of_rows = $result_query ? mysqli_num_rows($result_query) : 0;
        if ($num_of_rows == 0) {
            echo "<div class='col-12'><div class='uw-empty'><i class='fa-regular fa-folder-open'></i><h4>No items for this brand</h4><p>Explore our other curated labels or view all products.</p><a href='display_all.php' class='uw-btn uw-btn-primary'>View All Products</a></div></div>";
            return;
        }
        while ($row = mysqli_fetch_assoc($result_query)) {
            render_product_card($row);
        }
    }
}

function getbrands() {
    global $con;
    $active_brand = isset($_GET['brand']) ? intval($_GET['brand']) : 0;
    $select_brands = "select * from `brands`";
    $result_brands = mysqli_query($con, $select_brands);
    while ($row_data = mysqli_fetch_assoc($result_brands)) {
        $brands_title = htmlspecialchars($row_data['brands_title']);
        $brands_id = intval($row_data['brands_id']);
        $active_class = ($active_brand === $brands_id) ? 'active' : '';
        echo "<li class='nav-item'>
            <a href='index.php?brand=$brands_id' class='uw-filter-link $active_class'>$brands_title</a>
        </li>";
    }
}

function getcategories() {
    global $con;
    $active_cat = isset($_GET['category']) ? intval($_GET['category']) : 0;
    $select_categories = "select * from `categories`";
    $result_categories = mysqli_query($con, $select_categories);
    while ($row_data = mysqli_fetch_assoc($result_categories)) {
        $category_title = htmlspecialchars($row_data['category_title']);
        $category_id = intval($row_data['category_id']);
        $active_class = ($active_cat === $category_id) ? 'active' : '';
        echo "<li class='nav-item'>
            <a href='index.php?category=$category_id' class='uw-filter-link $active_class'>$category_title</a>
        </li>";
    }
}

// Searching products
function search_product() {
    global $con;
    if (isset($_GET['search_data_product']) || isset($_GET['search_data'])) {
        $search_data_value = isset($_GET['search_data']) ? trim($_GET['search_data']) : '';
        $search_data_escaped = mysqli_real_escape_string($con, $search_data_value);

        $search_query = "
            SELECT p.* FROM `products` p
            LEFT JOIN `categories` c ON p.category_id = c.category_id
            WHERE p.products_keywords LIKE '%$search_data_escaped%'
               OR p.products_title LIKE '%$search_data_escaped%'
               OR c.category_title LIKE '%$search_data_escaped%'
        ";

        $result_query = mysqli_query($con, $search_query);
        $num_of_rows = $result_query ? mysqli_num_rows($result_query) : 0;
        if ($num_of_rows == 0) {
            $safe_q = htmlspecialchars($search_data_value);
            echo "<div class='col-12'><div class='uw-empty'><i class='fa-solid fa-magnifying-glass'></i><h4>No results for &ldquo;$safe_q&rdquo;</h4><p>Try a different keyword or browse our curated collections.</p><a href='display_all.php' class='uw-btn uw-btn-primary'>Browse All Products</a></div></div>";
            return;
        }
        while ($row = mysqli_fetch_assoc($result_query)) {
            render_product_card($row);
        }
    }
}

// Product detail view
function view_details() {
    global $con;
    if (isset($_GET['product_id']) && !isset($_GET['category']) && !isset($_GET['brand'])) {
        $product_id = intval($_GET['product_id']);
        $select_query = "select * from `products` where products_id=$product_id";
        $result_query = mysqli_query($con, $select_query);
        if (!$result_query || mysqli_num_rows($result_query) === 0) {
            echo "<div class='uw-empty'><i class='fa-regular fa-circle-question'></i><h4>Product not found</h4><a href='display_all.php' class='uw-btn uw-btn-primary'>Back to Shop</a></div>";
            return;
        }
        while ($row = mysqli_fetch_assoc($result_query)) {
            $product_id = $row['products_id'];
            $products_title = htmlspecialchars($row['products_title'], ENT_QUOTES);
            $products_description = htmlspecialchars($row['products_description']);
            $products_image1 = $row['products_image1'];
            $products_image2 = isset($row['products_image2']) ? $row['products_image2'] : '';
            $products_image3 = isset($row['products_image3']) ? $row['products_image3'] : '';
            $products_price = $row['products_price'];
            $product_quantity = isset($row['product_quantity']) ? intval($row['product_quantity']) : 10;

            $img1_src = (strpos($products_image1, "http") === 0) ? $products_image1 : "./admin area/product_images/" . $products_image1;

            if ($product_quantity <= 0) {
                $stock_html = "<div class='uw-detail-stock out-stock'><i class='fa-solid fa-circle-xmark'></i> Currently Out of Stock</div>";
                $btn_html = "<button disabled class='uw-btn uw-btn-secondary uw-btn-lg flex-fill'>Out of Stock</button>";
                if (isset($_SESSION['username'])) {
                    $btn_html .= "<a href='index.php?notify_product=$product_id' class='uw-btn uw-btn-accent uw-btn-lg flex-fill'>Notify When Available</a>";
                }
            } elseif ($product_quantity < 5) {
                $stock_html = "<div class='uw-detail-stock low-stock'><i class='fa-solid fa-clock'></i> Only $product_quantity remaining in stock</div>";
                $btn_html = "<a href='index.php?add_to_cart=$product_id' class='uw-btn uw-btn-primary uw-btn-lg flex-fill'><i class='fa-solid fa-bag-shopping'></i> Add to Bag</a>";
            } else {
                $stock_html = "<div class='uw-detail-stock in-stock'><i class='fa-solid fa-check'></i> In Stock &amp; Ready to Ship</div>";
                $btn_html = "<a href='index.php?add_to_cart=$product_id' class='uw-btn uw-btn-primary uw-btn-lg flex-fill'><i class='fa-solid fa-bag-shopping'></i> Add to Bag</a>";
            }

            $thumbs_html = "";
            if (!empty($products_image2) || !empty($products_image3)) {
                $thumbs_html .= "<div class='uw-detail-thumbs'>";
                if (!empty($products_image2)) {
                    $src2 = (strpos($products_image2, "http") === 0) ? $products_image2 : "./admin area/product_images/" . $products_image2;
                    $thumbs_html .= "<div class='uw-detail-thumb'><img src='$src2' alt='$products_title view 2'></div>";
                }
                if (!empty($products_image3)) {
                    $src3 = (strpos($products_image3, "http") === 0) ? $products_image3 : "./admin area/product_images/" . $products_image3;
                    $thumbs_html .= "<div class='uw-detail-thumb'><img src='$src3' alt='$products_title view 3'></div>";
                }
                $thumbs_html .= "</div>";
            }

            echo "
            <div class='uw-detail-grid'>
                <div class='uw-detail-gallery'>
                    <div class='uw-detail-main-img'>
                        <img src='$img1_src' alt='$products_title'>
                    </div>
                    $thumbs_html
                </div>

                <div class='uw-detail-info'>
                    <span class='uw-page-eyebrow'>Urban Wear Collection</span>
                    <h1 class='uw-detail-title'>$products_title</h1>
                    <div class='uw-detail-price'>₹" . number_format(floatval($products_price), 2) . "</div>
                    $stock_html

                    <div class='d-flex flex-column flex-sm-row' style='gap: 0.75rem;'>
                        $btn_html
                        <a href='display_all.php' class='uw-btn uw-btn-secondary uw-btn-lg'>Continue Shopping</a>
                    </div>

                    <div class='uw-detail-desc'>
                        <h6>Product Details</h6>
                        <p>$products_description</p>
                    </div>

                    <div class='uw-detail-perks'>
                        <div class='uw-perk'><i class='fa-solid fa-truck'></i><span>Complimentary shipping</span></div>
                        <div class='uw-perk'><i class='fa-solid fa-rotate-left'></i><span>Easy 14-day returns</span></div>
                        <div class='uw-perk'><i class='fa-solid fa-shield-halved'></i><span>Quality inspected</span></div>
                        <div class='uw-perk'><i class='fa-solid fa-receipt'></i><span>Instant digital invoice</span></div>
                    </div>
                </div>
            </div>";
        }
    }
}

// Getting client IP
function getIPAddress() {
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        $ip = $_SERVER['REMOTE_ADDR'];
    }
    return $ip;
}

// Cart handler
function cart() {
    if (isset($_GET['add_to_cart'])) {
        global $con;
        $get_ip_add = getIPAddress();
        $get_product_id = intval($_GET['add_to_cart']);
        $select_query = "Select * from `cart_detalis` where ip_address='$get_ip_add' and product_id=$get_product_id";
        $result_query = mysqli_query($con, $select_query);
        $num_of_rows = mysqli_num_rows($result_query);
        if ($num_of_rows > 0) {
            echo "<script>alert('This item is already in your shopping bag.')</script>";
            echo "<script>window.open('index.php','_self')</script>";
        } else {
            $check_qty_query = "SELECT product_quantity FROM `products` WHERE products_id = $get_product_id";
            $check_qty_result = mysqli_query($con, $check_qty_query);
            $qty_row = mysqli_fetch_array($check_qty_result);

            if ($qty_row && isset($qty_row['product_quantity']) && $qty_row['product_quantity'] <= 0) {
                echo "<script>alert('Sorry, this product is currently out of stock.')</script>";
                echo "<script>window.open('index.php','_self')</script>";
            } else {
                $insert_query = "insert into `cart_detalis` (product_id,ip_address,quantity) values($get_product_id,'$get_ip_add',1)";
                mysqli_query($con, $insert_query);
                echo "<script>alert('Added to your shopping bag.')</script>";
                echo "<script>window.open('index.php','_self')</script>";
            }
        }
    }
}

// Cart item counter
function cart_items() {
    global $con;
    $get_ip_add = getIPAddress();
    $select_query = "Select * from `cart_detalis` where ip_address='$get_ip_add'";
    $result_query = mysqli_query($con, $select_query);
    $count_cart_items = $result_query ? mysqli_num_rows($result_query) : 0;
    echo $count_cart_items;
}

// Total cart price
function total_cart_price() {
    global $con;
    $get_ip_add = getIPAddress();
    $total_price = 0;
    $cart_query = "select * from `cart_detalis` where ip_address='$get_ip_add'";
    $result = mysqli_query($con, $cart_query);
    if ($result) {
        while ($row = mysqli_fetch_array($result)) {
            $product_id = $row['product_id'];
            $quantity = $row['quantity'] == 0 ? 1 : $row['quantity'];
            $select_products = "select * from `products` where products_id='$product_id'";
            $result_products = mysqli_query($con, $select_products);
            while ($row_product_price = mysqli_fetch_array($result_products)) {
                $total_price += (floatval($row_product_price['products_price']) * $quantity);
            }
        }
    }
    echo $total_price;
}

// User order summary on profile dashboard
function get_user_order_details() {
    global $con;
    $username = $_SESSION['username'];
    $get_details = "select * from `user_table` where username='$username'";
    $result_query = mysqli_query($con, $get_details);
    while ($row_query = mysqli_fetch_array($result_query)) {
        $user_id = $row_query['user_id'];
        if (!isset($_GET['edit_account']) && !isset($_GET['my_orders']) && !isset($_GET['delete_account'])) {
            $get_orders = "select * from `user_orders` where user_id=$user_id and order_status='pending'";
            $result_orders_query = mysqli_query($con, $get_orders);
            $row_count = $result_orders_query ? mysqli_num_rows($result_orders_query) : 0;
            echo "<div class='uw-surface-card text-center py-5'>";
            if ($row_count > 0) {
                echo "<span class='uw-page-eyebrow'>Order Summary</span>
                    <h3 class='mb-2'>You have <strong>$row_count</strong> pending order" . ($row_count === 1 ? '' : 's') . "</h3>
                    <p class='text-muted mb-4'>Review your order status or complete payment from your order history.</p>
                    <a href='profile.php?my_orders' class='uw-btn uw-btn-primary'>View My Orders</a>";
            } else {
                echo "<span class='uw-page-eyebrow'>Order Summary</span>
                    <h3 class='mb-2'>No pending orders</h3>
                    <p class='text-muted mb-4'>Everything is up to date. Explore new arrivals whenever you're ready.</p>
                    <div class='d-flex justify-content-center flex-wrap' style='gap: 0.75rem;'>
                        <a href='profile.php?my_orders' class='uw-btn uw-btn-secondary'>Order History</a>
                        <a href='../display_all.php' class='uw-btn uw-btn-primary'>Continue Shopping</a>
                    </div>";
            }
            echo "</div>";
        }
    }
}

// Related products based on search history
function display_related_search_products() {
    global $con;
    $last_search = '';

    if (isset($_SESSION['username'])) {
        $username = $_SESSION['username'];
        $get_user = "select user_id from `user_table` where username='$username'";
        $res_user = mysqli_query($con, $get_user);
        if ($res_user && $row_user = mysqli_fetch_assoc($res_user)) {
            $user_id = $row_user['user_id'];
            $get_search = "SELECT search_query FROM `search_history` WHERE user_id = $user_id ORDER BY timestamp DESC LIMIT 1";
            $res_search = mysqli_query($con, $get_search);
            if ($res_search && $row_search = mysqli_fetch_assoc($res_search)) {
                $last_search = $row_search['search_query'];
            }
        }
    } elseif (isset($_COOKIE['guest_last_search'])) {
        $last_search = $_COOKIE['guest_last_search'];
    }

    if (!empty($last_search)) {
        $search_val = mysqli_real_escape_string($con, $last_search);
        $safe_term = htmlspecialchars($last_search);
        $search_query = "
            SELECT p.* FROM `products` p
            LEFT JOIN `categories` c ON p.category_id = c.category_id
            WHERE p.products_keywords LIKE '%$search_val%'
               OR p.products_title LIKE '%$search_val%'
               OR c.category_title LIKE '%$search_val%'
            ORDER BY rand() LIMIT 4
        ";

        $result = mysqli_query($con, $search_query);
        if ($result && mysqli_num_rows($result) > 0) {
            echo "<section class='uw-container pb-0'>
                <div class='uw-section-head'>
                    <div>
                        <span class='uw-page-eyebrow'>Curated For You</span>
                        <h2 class='uw-section-title'>Recommended from &ldquo;$safe_term&rdquo;</h2>
                    </div>
                    <a href='display_all.php' class='uw-btn uw-btn-secondary uw-btn-sm'>View All</a>
                </div>
                <div class='row'>";

            while ($row = mysqli_fetch_assoc($result)) {
                render_product_card($row, 'col-12 col-sm-6 col-lg-3 mb-4');
            }

            echo "</div></section>";
        }
    }
}

// Notification handler
function notify_product_handler() {
    global $con;
    if (isset($_GET['notify_product'])) {
        if (!isset($_SESSION['username'])) {
            echo "<script>alert('Please sign in to receive stock notifications.')</script>";
            echo "<script>window.open('users_area/user_login.php','_self')</script>";
            return;
        }
        $username = $_SESSION['username'];
        $product_id = intval($_GET['notify_product']);

        $get_user = "select user_id from `user_table` where username='$username'";
        $res = mysqli_query($con, $get_user);
        if ($res && $row = mysqli_fetch_assoc($res)) {
            $user_id = $row['user_id'];
            $check = "SELECT * FROM `stock_notifications` WHERE user_id=$user_id AND product_id=$product_id AND is_notified=0";
            $res_check = mysqli_query($con, $check);
            if ($res_check && mysqli_num_rows($res_check) > 0) {
                echo "<script>alert('You have already requested a restock alert for this item.')</script>";
            } else {
                $insert = "INSERT INTO `stock_notifications` (user_id, product_id, is_notified) VALUES ($user_id, $product_id, 0)";
                mysqli_query($con, $insert);
                echo "<script>alert('We will notify you when this piece is back in stock.')</script>";
            }
            echo "<script>window.open('index.php','_self')</script>";
        }
    }
}

// Check stock notifications for logged in user
function check_notifications() {
    global $con;
    if (isset($_SESSION['username'])) {
        $username = $_SESSION['username'];
        $get_user = "select user_id from `user_table` where username='$username'";
        $res = mysqli_query($con, $get_user);
        if ($res && $row = mysqli_fetch_assoc($res)) {
            $user_id = $row['user_id'];
            $check = "SELECT sn.id, sn.product_id, p.products_title, p.products_image1, p.products_price FROM `stock_notifications` sn JOIN `products` p ON sn.product_id = p.products_id WHERE sn.user_id=$user_id AND sn.is_notified=0 AND p.product_quantity > 0";
            $res_check = mysqli_query($con, $check);

            if ($res_check) {
                while ($notif = mysqli_fetch_assoc($res_check)) {
                    $product_name = htmlspecialchars(stripslashes($notif['products_title']), ENT_QUOTES);
                    $product_id = $notif['product_id'];
                    $product_image = $notif['products_image1'];
                    $product_price = $notif['products_price'];
                    $notif_id = $notif['id'];

                    $img_url = (strpos($product_image, "http") === 0) ? $product_image : "./admin area/product_images/" . $product_image;

                    echo "
                    <div class='modal fade' id='stockNotifModal_$notif_id' tabindex='-1' role='dialog' aria-hidden='true'>
                      <div class='modal-dialog modal-dialog-centered' role='document'>
                        <div class='modal-content' style='background: #FFFFFF; border: 1px solid #E5E5E5; border-radius: 8px; color: #171717;'>
                          <div class='modal-header' style='border-bottom: 1px solid #E5E5E5;'>
                            <h5 class='modal-title' style='font-family: Manrope, sans-serif; font-weight: 700;'>Back in Stock</h5>
                            <button type='button' class='close' data-dismiss='modal' aria-label='Close'>
                              <span aria-hidden='true'>&times;</span>
                            </button>
                          </div>
                          <div class='modal-body text-center p-4'>
                            <img src='$img_url' alt='$product_name' class='mb-3' style='width: 160px; height: 200px; object-fit: cover; border-radius: 6px; border: 1px solid #E5E5E5;'>
                            <h5 class='mb-1'>$product_name</h5>
                            <p class='font-weight-bold mb-2'>₹" . number_format(floatval($product_price)) . "</p>
                            <p class='text-muted small mb-0'>This item you requested is available again.</p>
                          </div>
                          <div class='modal-footer justify-content-center' style='border-top: 1px solid #E5E5E5;'>
                            <a href='product_details.php?product_id=$product_id' class='uw-btn uw-btn-secondary'>View Item</a>
                            <a href='index.php?add_to_cart=$product_id' class='uw-btn uw-btn-primary'>Add to Bag</a>
                          </div>
                        </div>
                      </div>
                    </div>
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            if (typeof $ !== 'undefined') {
                                $('#stockNotifModal_$notif_id').modal('show');
                            }
                        });
                    </script>";

                    mysqli_query($con, "UPDATE `stock_notifications` SET is_notified=1 WHERE id=$notif_id");
                }
            }
        }
    }
}
?>
