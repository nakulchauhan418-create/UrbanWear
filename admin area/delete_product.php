<?php

if(isset($_GET['delete_product'])){
    $delete_id=$_GET['delete_product'];
    $delete_product="delete from `products` where products_id=$delete_id";
    $result_product=mysqli_query($con,$delete_product);
    if($result_product){
        echo "<script>alert('product has been deleted')</script>";
        echo "<script>window.open('./index.php','_self')</script>";
    }
}
?>