<?php


session_start();


include('connection.php');


if (!isset($_SESSION['logged_in'])) {

    header('location: ../checkout.php?message=Please login/register to place an order');
    exit;
}else{ 

        if(isset($_POST["place_order"])){


            $name = $_POST['name'];
            $email = $_POST['email'];
            $phone = $_POST['phone'];
            $city = $_POST['city'];
            $address = $_POST['address'];
            $order_cost = $_SESSION['total'];
            $order_status = "Not Paid";
            $user_id = $_SESSION['user_id'];
            $order_date = Date("Y-m-d H:i:s");


            // pour enristrer les commande dans order a la base
            $stmt = $conn->prepare("INSERT INTO orders (order_cost,order_status,user_id,user_phone,user_city,user_address,order_date)
                                VALUES (?,?,?,?,?,?,?);");

            $stmt->bind_param('isiisss',$order_cost,$order_status,$user_id,$phone,$city,$address,$order_date);                 
            
            $stmt_status= $stmt->execute();

            if (!$stmt_status){
                    header('location: ../index.php');
                    exit;
            }
        

            //pour recuperer les id qui ont deja cree automatiquement
            $order_id = $stmt->insert_id;
            
        
            
            
            
            // pour enristrer les commande dans order items a la base 
            $_SESSION['cart'] ;
            foreach($_SESSION['cart'] as $key => $value){

                $product = $_SESSION['cart'][$key];
                $product_id = $product['product_id'];
                $product_name = $product['product_name'];
                $product_image = $product['product_image'];
                $product_price = $product['product_price'];
                $product_quantite = $product['product_quantite'];



            $stmt1 = $conn->prepare("INSERT INTO order_items (order_id,product_id,product_name,product_image,product_price,product_quantite,user_id,order_date)
                                VALUES(?,?,?,?,?,?,?,?)");
            
            $stmt1->bind_param('iissiiis',$order_id,$product_id,$product_name,$product_image,$product_price,$product_quantite,$user_id,$order_date );
            
            $stmt1->execute();
            

            }

            
            
            

        
            







            header('location: ../payment.php?order_status= order paced successfully');

        }


    }
?>