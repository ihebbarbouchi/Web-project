<?php

include('layouts/header.php');

?>

<?php



if(isset($_POST['order_pay_btn'])){
  $order_status = $_POST['order_status'];
  $total_order = $_POST['total_order'];

}

?>


  <!--payment-->
  <section class="my-5 py-5">
    <div class="container text-center mt-3 pt-5">
        <h2 class="form-weight-bold">Payment</h2>
        <hr class="mx-auto">
    </div>
    <div class="mx-autp container text-center">

    <?php if(isset($_SESSION['total']) && $_SESSION['total'] != 0){?>
        
        <p>Total Payment :<?php echo $_SESSION['total'];?>DT</p>
        <input class="btn btn-primary" type="submit" value="Pay Now"/>
        

        <?php } else if(isset($_POST['order_status']) && $_POST['order_status'] != "Not Paid"){?>
  
            <p> Total Paiement : <?php echo $_POST['total_order'];?>DT</p>
            <input class="btn btn-primary" type="submit" value="Pay Now"/>
        
        <?php } else{?>
          
          
          <p>You don't have an order</p>
          
          
          <?php  }?>






        

    </div>
  </section>




  <?php

include('layouts/footer.php');

?>