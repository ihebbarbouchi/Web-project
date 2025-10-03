<?php


include('../server/connection.php');

if(isset($_POST['create_product'])){

    $product_name = $_POST['name'];
    $product_price = $_POST['price'];
    $product_description = $_POST['description'];
    $product_category = $_POST['category'];

    //this is the file itself (image)
    $image1 = $_FILES['image']['tmp_name'];
    $image2 = $_FILES['image2']['tmp_name'];
    $image3 = $_FILES['image3']['tmp_name'];
    $image4 = $_FILES['image4']['tmp_name'];

    //image names
    $image_name1 = $product_name."1.jpg";
    $image_name2 = $product_name."2.jpg";
    $image_name3 = $product_name."3.jpg";
    $image_name4 = $product_name."4.jpg";

    //upload images
    move_uploaded_file($image1,"../assets/images/".$image_name1);
    move_uploaded_file($image2, "../assets/images/".$image_name2);
    move_uploaded_file($image3, "../assets/images/".$image_name3);
    move_uploaded_file($image4, "../assets/images/".$image_name4);



    //create a new product 

   $stmt = $conn->prepare ("INSERT INTO product(product_name, product_category, product_description,product_image,
                                    product_image2, product_image3, product_image4, product_price ) 
                                    VALUES(?,?,?,?,?,?,?,?)");

    $stmt->bind_param('sssssssi', $product_name,$product_category, $product_description, 
                                                $image_name1,$image_name2, $image_name3, $image_name4,$product_price);    

    if($stmt->execute()){
        header('location: products.php?product_created=Product has been created successfully');
    }else{
        header('location: products.php?product_failed=Error occured, try again');
    }

}





















?>