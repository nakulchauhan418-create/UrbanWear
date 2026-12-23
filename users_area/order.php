<?php
include('../includes/connect.php');
include('../functions/common_function.php');
session_start();

// Use session username to identify the logged-in user (not IP address)
if(!isset($_SESSION['username'])){
    echo "<script>window.open('user_login.php','_self')</script>";
    exit();
}

$username = $_SESSION['username'];
$get_user = "select * from `user_table` where username='$username'";
$result = mysqli_query($con, $get_user);
$run_query = mysqli_fetch_array($result);
$user_id = $run_query['user_id'];

// Getting total item and price for all cart items
$get_ip_address = getIPAddress();
$total_price = 0;
$cart_query_price = "select * from `cart_detalis` where ip_address='$get_ip_address'";
$result_cart_price = mysqli_query($con, $cart_query_price);
$invoice_number = mt_rand();
$status = 'pending';
$count_products = mysqli_num_rows($result_cart_price);

// Store cart products for pending orders insertion later
$cart_products = array();

while($row_price = mysqli_fetch_array($result_cart_price)){
  $product_id = $row_price['product_id'];
  $quantity = $row_price['quantity'];
  if($quantity == 0){
    $quantity = 1;
  }
  $cart_products[] = array('product_id' => $product_id, 'quantity' => $quantity);
  
  $select_product = "select * from `products` where products_id=$product_id";
  $run_price = mysqli_query($con, $select_product);
  while($row_product_price = mysqli_fetch_array($run_price)){
    $product_price = $row_product_price['products_price'];
    $total_price += $product_price * $quantity;
  }
}

$subtotal = $total_price;

// Insert into user_orders
$insert_orders = "INSERT INTO `user_orders` (user_id, amount_due, invoice_number, total_products, order_date, order_status) VALUES ($user_id, $subtotal, $invoice_number, $count_products, NOW(), '$status')";
$result_query = mysqli_query($con, $insert_orders);

if($result_query){
  // Insert all cart items into orders_pending
  foreach($cart_products as $cart_item){
    $p_id = $cart_item['product_id'];
    $p_qty = $cart_item['quantity'];
    $insert_pending_orders = "INSERT INTO `orders_pending` (user_id, invoice_number, product_id, quantity, order_status) VALUES ($user_id, $invoice_number, $p_id, $p_qty, '$status')";
    mysqli_query($con, $insert_pending_orders);
    
    // Deduct stock quantity
    $update_qty = "UPDATE `products` SET product_quantity = GREATEST(0, CAST(product_quantity AS SIGNED) - $p_qty) WHERE products_id = $p_id";
    mysqli_query($con, $update_qty);
  }

  // Remove from cart after order
  $empty_cart = "DELETE FROM `cart_detalis` WHERE ip_address='$get_ip_address'";
  mysqli_query($con, $empty_cart);

  echo "<script>alert('Your order has been placed successfully!')</script>";
  echo "<script>window.open('profile.php?my_orders','_self')</script>";
}
else{
  echo "<script>alert('Error placing order. Please try again.')</script>";
  echo "<script>window.open('../cart.php','_self')</script>";
}

?>
