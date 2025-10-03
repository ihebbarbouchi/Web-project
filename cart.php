<?php

include('layouts/header.php');

?>

<?php

include('server/connection.php');


    if(isset($_POST['order_now'])){

        //if  user has already added a product to cart
        if(isset($_SESSION['cart'])){

            $product_array_ids =array_column($_SESSION['cart'],"product_id"); //[2,3,4,15,20]
            
            //if product has already been added to cart or not
            if( !in_array($_POST['product_id'],  $product_array_ids) ){
                
                $product_id = $_POST['product_id'];

                    $product_array =array(

                        'product_id'=> $_POST['product_id'],
                        'product_name'=> $_POST['product_name'],
                        'product_price'=> $_POST['product_price'],
                        'product_image'=> $_POST['product_image'],
                        'product_quantite'=> $_POST['product_quantite']

                    );
                    $_SESSION['cart'][$product_id] = $product_array;

             //product has been added   
            }else{
                echo'<script>alert("product was already added to cart");</script>';
                //echo'<script>window.location ="index.php";</script>';
            }


        //if this is the first product
        }else{
            $product_id = $_POST['product_id'];
            $product_name = $_POST['product_name'];
            $product_price = $_POST['product_price'];
            $product_image = $_POST['product_image'];
            $product_quantite= $_POST['product_quantite'];
           
            $product_array =array(
                'product_id'=> $product_id,
                'product_name'=> $product_name,
                'product_price'=> $product_price,
                'product_image'=> $product_image,
                'product_quantite'=> $product_quantite,


            );
            $_SESSION['cart'][$product_id] = $product_array;
            // [2=>[], 3=>[],4=>[]]
        }


        //calculate total of cart
        calculateTotalCart();


    //remove product from cart
    }else if(isset($_POST['remove_product'])){

        $product_id = $_POST['product_id'];
        unset($_SESSION['cart'][$product_id]);

        //calculate total of cart
        calculateTotalCart();
    

    }else if(isset($_POST['edit_quantite'])){

        //we get id and quantite form the form
        $product_id = $_POST['product_id'];
        $product_quantite = $_POST['product_quantite'];

        //get the product array from the session
        $product_array = $_SESSION['cart'][$product_id];

        //update product quantite
        $product_array['product_quantite'] =  $product_quantite;

        //return array back its place
        $_SESSION['cart'][$product_id] = $product_array;

        //calculate total of cart
        calculateTotalCart();
        
    } else{
        //header('location: index.php');
    }

    function calculateTotalCart(){
        $total_price = 0;
        $total_quantite = 0;

        foreach($_SESSION['cart'] as $key => $value){

           $product = $_SESSION['cart'][$key] ;

           $price = $product['product_price'];
           $quantite = $product['product_quantite'];
    
           $total_price += ($price * $quantite);
        }
        $_SESSION['total'] = $total_price;

    }
?>





    <!-- cart -->
     <section class="cart container my-5 py-5">
        <div class="container mt-5">
            <h2 class="font-weight-bolde">Your cart</h2>
            <hr >
        </div>

        <table class="mt-5 pt-5">
            <tr>
                <th>Product</th>
                <th>Quantite</th>
                <th>subtotal</th>
            </tr>

            <?php if(isset($_SESSION['cart'])){?>

                <?php foreach($_SESSION['cart'] as $key => $value) { ?>


            <tr>
                <td>
                    <div class="product-info">
                        <img src="assets/images/<?php echo $value['product_image']?>"/>
                        <div>
                            <p>  <?php echo $value['product_name'] ?></p>
                            <small><span><?php echo $value['product_price']?></span>DT</small>
                            <br>
                            <form method="POST" action="cart.php">
                                <input type="hidden" name="product_id"  value="<?php echo $value['product_id']; ?>"/>
                                <input type="submit" name="remove_product" class="remove-btn" value="Remove"/>
                            </form>
                        </div>
                    </div>
                </td>
                <td>
                    
                    <form method="POST" action="cart.php">
                        <input type="hidden" name="product_id" value="<?php echo $value['product_id']; ?>" />
                        <input type="number" name="product_quantite" min="1" value="<?php echo $value['product_quantite'] ; ?>" />
                        <input type="submit" class="edit-btn" value="edit" name="edit_quantite">

                    </form>

                    
                </td>
                
                <td>
                    <span class="product-price"><?php echo $value['product_quantite'] * $value['product_price'];?></span>
                    <span>DT</span>
                </td>
            </tr>

            <?php } ?>


            <?php }?>
        </table>
        
        
        <div class="cart-total">
            <table>
                    <tr>
                        <td>Total</td>
                        <?php if(isset($_SESSION['cart'])){?>
                        <td><?php echo $_SESSION['total']; ?> DT</td>
                        <?php }?>
                    </tr>
            </table>
        </div>
        

            <div class="checkout-container">
            <form method="POST" action="checkout.php">
                <input type="submit" class="btn checkout-btn" value="Checkout" name="checkout"/>
            </form>
            </div>

     </section>


     <?php

include('layouts/footer.php');

?>