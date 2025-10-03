<?php
include('connection.php');

$stmt = $conn->prepare("SELECT * FROM product WHERE product_category='special_deal' LIMIT 4");

$stmt->execute();

$special_deal = $stmt->get_result();

?>