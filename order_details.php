<?php

include('layouts/header.php');

?>

<?php

//not paid
//shipped
//delivered
include('server/connection.php');


if(isset($_POST['order_details_btn']) && isset($_POST['order_id'])){

        $order_id = $_POST['order_id'];

        $order_status = $_POST['order_status'];

        $stmt=$conn->prepare("SELECT * FROM order_items WHERE order_id = ?");

        $stmt->bind_param('i', $order_id);

        $stmt->execute();

        $order_details=$stmt->get_result();

        $total_order=calculateTotalOrderPrice($order_details);

    }else{
        header('location: account.php');

    }

    function calculateTotalOrderPrice($order_details){
        $total = 0;

        foreach ($order_details as $row ){

          $product_price =  $row['product_price'];
          $product_quantite = $row['product_quantite'];
       
            $total += $product_price * $product_quantite;
        }

        
        return $total;

    }

?>



<!-- orders details-->
<section id="orders" class="orders container my-5 py-3">
    <div class="container mt-5">
        <h2 class="font-weight-bolde text-center">order details</h2>
        <hr class="mx-auto">
    </div>
    <table class="mt-5 pt-5 mx-auto">
        <tr>
            <th>product </th>
            <th>price</th>
            <th>quantite</th>
           
        </tr>

        <?php foreach($order_details as $row){?>
        
                <tr>
                    <td>
                       <div class="product-info">
                            <img src="assets/images/<?php echo $row['product_image'];?>"/>
                            <div>
                                <p class="mt-3"><?php echo $row['product_name'];?></p>
                            </div>
                        </div>
                        
                    </td>
                    
                      
                    <td>
                        <span><?php echo $row['product_price'];?>DT</span>
                    </td>
                    
                    <td>
                        <span><?php echo $row['product_quantite'];?></span>
                    </td>

                    
                    
                </tr>
        <?php }?>
               
    </table>


    <?php  if($order_status == "Not Paid"){?>
              
        <form style="float : right;" method="POST" action="payment.php">
        
        <input type="hidden" name="total_order" value="<?php echo $total_order;?>"/> 
        <input type="hidden" name="order_status" value="<?php echo $order_status;?>"/> 
        <input type="submit" name="order_pay_btn" class="btn btn-primary" value="Pay now"/>
        </form>

        <?php  }?>
    
    

        
 </section>


 <?php

    include('layouts/footer.php');

?>