<?php
include('connection.php');

$stmt = $conn->prepare("SELECT * FROM product LIMIT 4");

$stmt->execute();

$populaire_product = $stmt->get_result();

?>