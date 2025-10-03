<?php

session_start();

include('../server/connection.php');

if(isset($_GET['product_id'])){

    $product_id = $_GET['product_id'];

    $stmt = $conn->prepare("DELETE FROM product WHERE product_id=?");
    $stmt->bind_param('i',$product_id);
   if ($stmt->execute()){
    header('location: products.php?deleted_successfully=Product has been deleted with success');
   }else{
    header('location: products.php?deleted_failure=Could not delet product');
    }
}
?>